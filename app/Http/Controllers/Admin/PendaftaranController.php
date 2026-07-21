<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranOnline;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal']);

        // ── Search: no pendaftaran, nama pasien, nama dokter ──
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_antrian', 'like', "%$s%")
                    ->orWhereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%$s%"))
                    ->orWhereHas('pasien.user', fn($u) => $u->where('name', 'like', "%$s%"))
                    ->orWhereHas('dokter', fn($d) => $d->where('nama_lengkap', 'like', "%$s%"));
            });
        }

        // ── Filter status ──
        if ($request->filled('status') && $request->status !== 'semua') {
            if ($request->status === 'dikonfirmasi') {
                $query->whereIn('status_pendaftaran', ['diperiksa', 'selesai']);
            } else {
                $query->where('status_pendaftaran', $request->status);
            }
        }

        // ── Filter rentang tanggal ──
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_daftar', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }

        $pendaftarans = $query->orderByDesc('tanggal_daftar')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // ── Stat cards ──
        $totalPendaftaran = PendaftaranOnline::count();
        $menungguKonfirmasi = PendaftaranOnline::where('status_pendaftaran', 'menunggu')->count();
        $dikonfirmasi = PendaftaranOnline::whereIn('status_pendaftaran', ['diperiksa', 'selesai'])->count();
        $dibatalkan = PendaftaranOnline::where('status_pendaftaran', 'dibatalkan')->count();

        // ── Detail panel (jika ?detail=ID di URL) ──
        $selected = null;
        if ($request->filled('detail')) {
            $selected = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal'])
                ->find($request->detail);
        }

        return view('admin.pendaftaran.index', compact(
            'pendaftarans',
            'totalPendaftaran',
            'menungguKonfirmasi',
            'dikonfirmasi',
            'dibatalkan',
            'selected'
        ));
    }

    public function show($id)
    {
        return redirect()->route('admin.pendaftaran.index', ['detail' => $id]);
    }

    /**
     * Ubah status pendaftaran (Konfirmasi / Batalkan / dsb)
     * Dipakai oleh tombol "Ubah Status" dan "Batalkan Pendaftaran"
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pendaftaran' => 'required|in:menunggu,diperiksa,selesai,dibatalkan',
            'catatan_admin'      => 'nullable|string',
        ]);

        $pendaftaran = PendaftaranOnline::with('rekamMedis')->findOrFail($id);

        // Kalau pemeriksaan sudah "selesai" dan rekam medisnya sudah ada,
        // jangan biarkan status dimundurkan lewat sini — supaya tetap
        // konsisten dengan data rekam medis yang sudah tersimpan dokter.
        // Untuk membuka kembali kasus ini, rekam medisnya harus dihapus
        // dulu lewat menu Rekam Medis (yang otomatis mengembalikan
        // status ke "diperiksa").
        if ($pendaftaran->status_pendaftaran === 'selesai'
            && $pendaftaran->rekamMedis
            && $request->status_pendaftaran !== 'selesai') {
            return redirect()->back()
                ->with('error', 'Pendaftaran ini sudah punya rekam medis. Hapus rekam medisnya dulu lewat menu Rekam Medis sebelum mengubah status ke tahap sebelumnya.');
        }

        $data = [
            'status_pendaftaran' => $request->status_pendaftaran,
            'catatan_admin'      => $request->catatan_admin ?? $pendaftaran->catatan_admin,
        ];

        // Kalau admin menandai "diperiksa"/"selesai" secara manual padahal
        // status_pembayaran belum "lunas" (mis. pasien bayar tunai langsung
        // ke admin tanpa lewat alur upload bukti), ikut set status_pembayaran
        // jadi "lunas" supaya nomor antrian tetap terbit (lihat event model
        // PendaftaranOnline::boot()) dan laporan tidak menampilkan data
        // "sudah diperiksa tapi belum bayar".
        if (in_array($request->status_pendaftaran, ['diperiksa', 'selesai'])
            && $pendaftaran->status_pembayaran !== 'lunas') {
            $data['status_pembayaran'] = 'lunas';
        }

        $pendaftaran->update($data);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    /**
     * Reschedule: pindahkan pasien ke jadwal lain dokter yang sama
     */
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'jadwal_id'      => 'required|exists:jadwals,id',
            'tanggal_daftar' => 'required|date',
        ]);

        $pendaftaran = PendaftaranOnline::findOrFail($id);

        // Jadwal tujuan harus benar-benar milik dokter yang sama dengan
        // pendaftaran ini — mencegah data ganjil (pendaftaran tercatat ke
        // dokter A tapi jadwal_id menunjuk ke jadwal dokter B, sehingga
        // dokter B tidak akan pernah melihat pasien ini di antriannya).
        $jadwal = Jadwal::where('id', $request->jadwal_id)
            ->where('dokter_id', $pendaftaran->dokter_id)
            ->first();

        if (! $jadwal) {
            return redirect()->back()
                ->with('error', 'Jadwal yang dipilih bukan milik dokter yang sama dengan pendaftaran ini.');
        }

        $tanggalDaftar = Carbon::parse($request->tanggal_daftar)->startOfDay();

        // Hari pada jadwal harus cocok dengan tanggal baru yang dipilih.
        if ($jadwal->hari !== $this->namaHariIndonesia($tanggalDaftar)) {
            return redirect()->back()
                ->with('error', 'Tanggal baru tidak sesuai dengan hari praktik pada jadwal yang dipilih.');
        }

        // Kuota jadwal tujuan tidak boleh sudah penuh (pendaftaran ini
        // sendiri dikecualikan dari hitungan karena akan dipindah ke sana).
        $total = PendaftaranOnline::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal_daftar', $tanggalDaftar)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->where('id', '!=', $pendaftaran->id)
            ->count();

        if ($total >= $jadwal->kuota) {
            return redirect()->back()
                ->with('error', 'Kuota jadwal tujuan sudah penuh. Pilih jadwal lain.');
        }

        $pendaftaran->update([
            'jadwal_id'          => $jadwal->id,
            'tanggal_daftar'     => $tanggalDaftar,
            'status_pendaftaran' => 'menunggu', // perlu konfirmasi ulang
        ]);

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Jadwal pendaftaran berhasil diubah (reschedule). Menunggu konfirmasi ulang.');
    }

    public function destroy($id)
    {
        $pendaftaran = PendaftaranOnline::with('rekamMedis')->findOrFail($id);

        // Tabel rekam_medis punya onDelete('cascade') ke pendaftaran_online —
        // kalau pendaftaran ini dihapus dan sudah punya rekam medis, rekam
        // medis pasien akan IKUT TERHAPUS PERMANEN. Cegah ini; arahkan admin
        // untuk menghapus rekam medisnya dulu secara sadar lewat menu Rekam
        // Medis kalau memang itu yang diinginkan.
        if ($pendaftaran->rekamMedis) {
            return redirect()->route('admin.pendaftaran.index')
                ->with('error', 'Pendaftaran ini sudah memiliki rekam medis dan tidak bisa dihapus dari sini (rekam medis pasien akan ikut terhapus permanen). Hapus rekam medisnya terlebih dahulu lewat menu Rekam Medis jika memang diperlukan.');
        }

        $pendaftaran->delete();

        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran dihapus.');
    }

    private function namaHariIndonesia(Carbon $date): string
    {
        return [
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
            'Sunday'    => 'Minggu',
        ][$date->englishDayOfWeek];
    }
}
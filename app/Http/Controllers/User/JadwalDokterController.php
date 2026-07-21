<?php
// ============================================================
// app/Http/Controllers/User/JadwalDokterController.php
// ============================================================
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PendaftaranOnline;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalDokterController extends Controller
{
    // Asumsi: jam istirahat, slot ini otomatis di-skip dari generate jadwal tersedia.
    // Hapus/ubah array ini kalau klinik Anda tidak punya jam istirahat tetap.
    private array $jamIstirahat = ['12:00'];

    public function index(Request $request)
    {
        $tanggal = $request->filled('tanggal')
            ? Carbon::parse($request->tanggal)
            : Carbon::today();

        $hariIni = $this->namaHari($tanggal);

        $query = Dokter::with(['jadwals' => function ($q) {
            $q->where('status', 'aktif')->orderBy('jam_mulai');
        }, 'poli', 'user'])
            ->whereHas('poli', fn($q) => $q->where('is_active', true));

        // ── Filter: cari nama dokter / poli (spesialisasi) ──
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                    ->orWhereHas('poli', fn($p) => $p->where('nama_poli', 'like', "%{$s}%"));
            });
        }

        // ── Filter: pilih poli (spesialisasi) ──
        if ($request->filled('poli') && $request->poli !== 'semua') {
            $query->where('poli_id', $request->poli);
        }

        // ── Filter: pilih hari ──
        if ($request->filled('hari') && $request->hari !== 'semua') {
            $query->whereHas('jadwals', function ($q) use ($request) {
                $q->where('hari', $request->hari)->where('status', 'aktif');
            });
        }

        $dokters = $query->orderBy('nama_lengkap')->get();

        // ── Bentuk data siap-pakai untuk view: jadwal + slot tersedia pada $tanggal ──
        $dokters = $dokters->map(function ($dokter) use ($tanggal, $hariIni) {
            $jadwalHariTerpilih = $dokter->jadwals->firstWhere('hari', $hariIni);

            $dokter->slot_tersedia = $jadwalHariTerpilih
                ? $this->generateSlot($jadwalHariTerpilih, $tanggal)
                : collect();

            $dokter->jadwal_hari_terpilih = $jadwalHariTerpilih;
            return $dokter;
        });

        // Daftar poli aktif untuk dropdown filter
        $daftarPoli = \App\Models\Poli::aktif()->orderBy('nama_poli')->get(['id', 'nama_poli']);

        return view('user.jadwal-dokter.index', compact(
            'dokters',
            'daftarPoli',
            'tanggal',
            'hariIni'
        ));
    }

    /**
     * Generate slot jam per 1 jam dari jam_mulai s/d jam_selesai,
     * dikurangi jam istirahat, dan ditandai penuh jika kuota jadwal sudah habis.
     */
    private function generateSlot($jadwal, Carbon $tanggal)
    {
        $mulai  = Carbon::parse($jadwal->jam_mulai);
        $selesai = Carbon::parse($jadwal->jam_selesai);

        $terpakai = PendaftaranOnline::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal_daftar', $tanggal)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->count();

        $penuh = $terpakai >= $jadwal->kuota;

        $slots = collect();
        $cursor = $mulai->copy();
        while ($cursor->lt($selesai)) {
            $label = $cursor->format('H:i');
            if (! in_array($label, $this->jamIstirahat)) {
                $slots->push(['label' => $label, 'penuh' => $penuh]);
            }
            $cursor->addHour();
        }

        return $slots;
    }

    private function namaHari(Carbon $tanggal): string
    {
        $map = [0 => 'Minggu', 1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu'];
        return $map[$tanggal->dayOfWeek];
    }
}
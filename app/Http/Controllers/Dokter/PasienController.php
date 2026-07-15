<?php
// ============================================================
// app/Http/Controllers/Dokter/PasienController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PendaftaranOnline;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $dokter = Dokter::where('user_id', Auth::id())->firstOrFail();

        // ── Query dasar: hanya pasien yang SUDAH diverifikasi admin ──
        // Syarat tampil di halaman dokter:
        //  1) dokter_id  = dokter yang login
        //  2) status_pembayaran = 'lunas' (sudah dikonfirmasi admin)
        //  3) status_pendaftaran != 'dibatalkan'
        $base = PendaftaranOnline::with(['pasien.user', 'jadwal'])
            ->where('dokter_id', $dokter->id)
            ->where('status_pembayaran', 'lunas')
            ->where('status_pendaftaran', '!=', 'dibatalkan');

        // ── Search: nama pasien / no HP ──
        if ($request->filled('search')) {
            $s = $request->search;
            $base->whereHas('pasien', function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%{$s}%")
                    ->orWhere('no_hp', 'like', "%{$s}%");
            });
        }

        // ── Filter status pendaftaran ──
        if ($request->filled('status') && $request->status !== 'semua') {
            $base->where('status_pendaftaran', $request->status);
        }

        // ── Filter jenis kelamin ──
        if ($request->filled('jenis_kelamin') && $request->jenis_kelamin !== 'semua') {
            $base->whereHas('pasien', fn($q) => $q->where('jenis_kelamin', $request->jenis_kelamin));
        }

        $pasiens = $base->orderByDesc('tanggal_daftar')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // ── Stat cards (dihitung dari kondisi dasar yang sama, tanpa search/filter) ──
        $statBase = fn() => PendaftaranOnline::where('dokter_id', $dokter->id)
            ->where('status_pembayaran', 'lunas')
            ->where('status_pendaftaran', '!=', 'dibatalkan');

        $totalPasien  = $statBase()->distinct('pasien_id')->count('pasien_id');
        $menunggu     = $statBase()->where('status_pendaftaran', 'menunggu')->count();
        $selesai      = $statBase()->where('status_pendaftaran', 'selesai')->count();
        $baruBulanIni = $statBase()->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('dokter.pasien.index', compact(
            'pasiens',
            'dokter',
            'totalPasien',
            'menunggu',
            'selesai',
            'baruBulanIni'
        ));
    }

    public function show($id)
    {
        $dokter = Dokter::where('user_id', Auth::id())->firstOrFail();

        $pendaftaran = PendaftaranOnline::with(['pasien.user', 'jadwal', 'rekamMedis'])
            ->where('dokter_id', $dokter->id) // proteksi: dokter lain tidak bisa lihat pasien dokter ini
            ->findOrFail($id);

        return view('dokter.pasien.show', compact('pendaftaran', 'dokter'));
    }

    /**
     * Update data kontak pasien (no. HP & alamat) dari halaman detail pasien.
     *
     * $id di sini adalah ID PendaftaranOnline (sesuai pola show() di atas),
     * bukan ID langsung dari tabel pasiens — supaya dokter hanya bisa
     * mengubah data pasien yang memang pernah/sedang ditangani olehnya.
     * Field identitas (NIK, nama, tanggal lahir) sengaja TIDAK bisa diubah
     * dari sini karena itu wewenang admin, bukan dokter.
     */
    public function update(Request $request, $id)
    {
        $dokter = Dokter::where('user_id', Auth::id())->firstOrFail();

        $pendaftaran = PendaftaranOnline::where('dokter_id', $dokter->id)
            ->findOrFail($id);

        $validated = $request->validate([
            'no_hp'  => 'required|string|max:20',
            'alamat' => 'required|string|max:1000',
        ]);

        $pendaftaran->pasien->update($validated);

        return back()->with('success', 'Data kontak pasien berhasil diperbarui.');
    }
}

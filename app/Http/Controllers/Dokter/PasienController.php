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

        // ── Status antrian real-time per baris (khusus yang statusnya 'diperiksa') ──
        // 'diperiksa' cuma berarti "sudah lunas & terverifikasi admin" — itu bisa
        // kena ke banyak pasien sekaligus. Yang benar-benar SEDANG diperiksa
        // sekarang cuma satu: pasien dengan nomor_antrian terkecil (dokter+tanggal
        // sama) yang belum punya rekam medis. Sisanya berarti masih menunggu
        // giliran walau statusnya juga 'diperiksa'. Di-cache per tanggal supaya
        // tidak query berulang untuk baris dengan tanggal_daftar yang sama.
        $cacheSedangDilayani = [];
        foreach ($pasiens as $item) {
            if ($item->status_pendaftaran !== 'diperiksa') {
                continue;
            }
            $key = (string) $item->tanggal_daftar;
            if (!array_key_exists($key, $cacheSedangDilayani)) {
                $cacheSedangDilayani[$key] = PendaftaranOnline::sedangDilayani($dokter->id, $item->tanggal_daftar)->first()?->id;
            }
            $item->sedang_dilayani_sekarang = $cacheSedangDilayani[$key] === $item->id;
        }

        // ── Stat cards (dihitung dari kondisi dasar yang sama, tanpa search/filter) ──
        $statBase = fn() => PendaftaranOnline::where('dokter_id', $dokter->id)
            ->where('status_pembayaran', 'lunas')
            ->where('status_pendaftaran', '!=', 'dibatalkan');

        $totalPasien  = $statBase()->distinct('pasien_id')->count('pasien_id');
        $selesai      = $statBase()->where('status_pendaftaran', 'selesai')->count();
        $baruBulanIni = $statBase()->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Pecah status 'diperiksa' jadi 2 angka nyata: yang benar-benar sedang
        // dilayani sekarang, vs yang masih menunggu giliran (dihitung lintas
        // semua data, bukan cuma halaman yang sedang ditampilkan).
        $sedangDiperiksa = 0;
        $menungguGiliran = 0;
        $cacheStat = [];
        foreach ($statBase()->where('status_pendaftaran', 'diperiksa')->get(['id', 'tanggal_daftar']) as $row) {
            $key = (string) $row->tanggal_daftar;
            if (!array_key_exists($key, $cacheStat)) {
                $cacheStat[$key] = PendaftaranOnline::sedangDilayani($dokter->id, $row->tanggal_daftar)->first()?->id;
            }
            if ($cacheStat[$key] === $row->id) {
                $sedangDiperiksa++;
            } else {
                $menungguGiliran++;
            }
        }

        return view('dokter.pasien.index', compact(
            'pasiens',
            'dokter',
            'totalPasien',
            'sedangDiperiksa',
            'menungguGiliran',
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

        // Sama seperti di halaman daftar: status 'diperiksa' belum tentu berarti
        // "sedang di ruang periksa sekarang" — cek posisi antriannya dulu.
        $sedangDilayaniSekarang = false;
        if ($pendaftaran->status_pendaftaran === 'diperiksa') {
            $idSedangDilayani = PendaftaranOnline::sedangDilayani($dokter->id, $pendaftaran->tanggal_daftar)->first()?->id;
            $sedangDilayaniSekarang = $idSedangDilayani === $pendaftaran->id;
        }

        return view('dokter.pasien.show', compact('pendaftaran', 'dokter', 'sedangDilayaniSekarang'));
    }
    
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
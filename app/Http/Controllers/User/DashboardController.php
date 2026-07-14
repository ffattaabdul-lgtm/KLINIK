<?php
// ============================================================
// app/Http/Controllers/User/DashboardController.php
// ============================================================
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\PendaftaranOnline;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $pasien = Pasien::where('user_id', Auth::id())->first();

        // ===== Stat cards =====
        $pendaftaranAktifCount = $pasien
            ? PendaftaranOnline::where('pasien_id', $pasien->id)
                ->whereIn('status_pendaftaran', ['menunggu', 'diperiksa'])
                ->count()
            : 0;

        $totalRekamMedis = $pasien
            ? RekamMedis::where('pasien_id', $pasien->id)->count()
            : 0;

        // Pendaftaran aktif (sudah lunas, masih berjalan) -> dipakai untuk
        // card "Nomor Antrian Hari Ini" dan section "Nomor Antrian" + "Jadwal Mendatang"
        $antrianAktif = $pasien
            ? PendaftaranOnline::with(['dokter', 'jadwal'])
                ->where('pasien_id', $pasien->id)
                ->where('status_pembayaran', 'lunas')
                ->whereIn('status_pendaftaran', ['menunggu', 'diperiksa'])
                ->latest()
                ->first()
            : null;

        // ===== Status pembayaran terakhir (untuk stat card + card detail) =====
        $pembayaranTerakhir = $pasien
            ? PendaftaranOnline::where('pasien_id', $pasien->id)
                ->whereNotNull('status_pembayaran')
                ->latest()
                ->first()
            : null;

        // ===== Riwayat pendaftaran terbaru (3 item) =====
        $pendaftaranTerbaru = $pasien
            ? PendaftaranOnline::with(['dokter', 'jadwal'])
                ->where('pasien_id', $pasien->id)
                ->latest()
                ->take(3)
                ->get()
            : collect();

        // ===== Rekam medis terbaru (3 item) =====
        $rekamMedisTerbaru = $pasien
            ? RekamMedis::with('dokter')
                ->where('pasien_id', $pasien->id)
                ->latest('tanggal_periksa')
                ->take(3)
                ->get()
            : collect();

        return view('user.dashboard', compact(
            'pasien',
            'pendaftaranAktifCount',
            'totalRekamMedis',
            'antrianAktif',
            'pembayaranTerakhir',
            'pendaftaranTerbaru',
            'rekamMedisTerbaru'
        ));
    }
}
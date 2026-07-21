<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Jadwal;
use App\Models\PendaftaranOnline;
use App\Models\RekamMedis;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin.
     * Mengambil semua data statistik sesuai ERD & Use Case.
     */
    public function index()
    {
        // ── 1. STAT CARDS ──────────────────────────────────────────────
        $now       = Carbon::now();
        $bulanIni  = $now->month;
        $tahunIni  = $now->year;
        $bulanLalu = $now->copy()->subMonth()->month;
        $tahunLalu = $now->copy()->subMonth()->year;

        // Total keseluruhan
        $totalPasien      = Pasien::count();
        $totalDokter      = Dokter::count();
        $totalRekamMedis  = RekamMedis::count();
        $totalPendaftaran = PendaftaranOnline::count();
        $totalPembayaran  = PendaftaranOnline::where('status_pembayaran', 'lunas')->count();

        // Delta bulan lalu
        $deltaPasien = Pasien::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)->count();

        $deltaDokter = Dokter::whereMonth('created_at', $bulanIni)
            ->whereYear('created_at', $tahunIni)->count();

        $deltaRekamMedis = RekamMedis::whereMonth('tanggal_periksa', $bulanIni)
            ->whereYear('tanggal_periksa', $tahunIni)->count();

        $deltaPendaftaran = PendaftaranOnline::whereMonth('tanggal_daftar', $bulanIni)
            ->whereYear('tanggal_daftar', $tahunIni)->count();

        $deltaPembayaran = PendaftaranOnline::where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_daftar', $bulanIni)
            ->whereYear('tanggal_daftar', $tahunIni)->count();

        // ── 2. TABEL PENDAFTARAN MENUNGGU VERIFIKASI ──────────────────
        // Sesuai use case: Admin – Verifikasi Pendaftaran Online
        // status_pendaftaran = 'menunggu' ATAU status_pembayaran = 'menunggu'
        $pendaftaranMenunggu = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal'])
            ->where(function ($q) {
                $q->where('status_pendaftaran', 'menunggu')
                    ->orWhere('status_pembayaran', 'menunggu');
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // ── 3. CHART STATISTIK 6 BULAN ────────────────────────────────
        $chartLabels      = [];
        $chartPendaftaran = [];
        $chartDiterima    = [];

        for ($i = 5; $i >= 0; $i--) {
            $bln = $now->copy()->subMonths($i);
            $chartLabels[] = $bln->locale('id')->isoFormat('MMM');

            $chartPendaftaran[] = PendaftaranOnline::whereMonth('tanggal_daftar', $bln->month)
                ->whereYear('tanggal_daftar', $bln->year)->count();

            // "Diterima" = status_pendaftaran diperiksa/selesai
            $chartDiterima[] = PendaftaranOnline::whereMonth('tanggal_daftar', $bln->month)
                ->whereYear('tanggal_daftar', $bln->year)
                ->whereIn('status_pendaftaran', ['diperiksa', 'selesai'])->count();
        }

        // ── 4. PENDAPATAN BULAN INI ────────────────────────────────────
        // Dihitung dari total kolom `biaya` pada pendaftaran yang
        // pembayarannya sudah 'lunas' (bukan lagi angka placeholder).
        $pendapatanBulanIni = PendaftaranOnline::where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_daftar', $bulanIni)
            ->whereYear('tanggal_daftar', $tahunIni)
            ->sum('biaya');

        $pendapatanBulanLalu = PendaftaranOnline::where('status_pembayaran', 'lunas')
            ->whereMonth('tanggal_daftar', $bulanLalu)
            ->whereYear('tanggal_daftar', $tahunLalu)
            ->sum('biaya');

        $deltaPendapatan = $pendapatanBulanLalu > 0
            ? round((($pendapatanBulanIni - $pendapatanBulanLalu) / $pendapatanBulanLalu) * 100, 1)
            : 0;

        // ── 5. METODE PEMBAYARAN ──────────────────────────────────────
        // Sesuai ERD: metode_pembayaran ENUM('transfer','tunai') + QRIS (jika ditambah)
        $metodePembayaran = [
            'tunai'    => PendaftaranOnline::where('metode_pembayaran', 'tunai')
                ->where('status_pembayaran', 'lunas')->count(),
            'transfer' => PendaftaranOnline::where('metode_pembayaran', 'transfer')
                ->where('status_pembayaran', 'lunas')->count(),
            'qris'     => PendaftaranOnline::where('metode_pembayaran', 'qris')
                ->where('status_pembayaran', 'lunas')->count(),
        ];

        // ── 6. NOTIFIKASI SISTEM ──────────────────────────────────────
        $notifData = [
            'pendaftaran_hari_ini' => PendaftaranOnline::whereDate('tanggal_daftar', today())->count(),
            'pembayaran_menunggu'  => PendaftaranOnline::where('status_pembayaran', 'menunggu')->count(),
            'rekam_medis_baru'     => RekamMedis::whereDate('tanggal_periksa', today())->count(),
            'jadwal_baru'          => Jadwal::with('dokter')
                ->whereDate('created_at', today())
                ->first()?->dokter?->nama_lengkap,
        ];

        // Badge notifikasi topbar
        $notifCount = $notifData['pembayaran_menunggu'] + PendaftaranOnline::where('status_pendaftaran', 'menunggu')->count();

        // ── 7. INFORMASI KLINIK ───────────────────────────────────────
        $pengaturan = Pengaturan::first();

        return view('admin.dashboard', compact(
            // Stat cards
            'totalPasien',
            'totalDokter',
            'totalRekamMedis',
            'totalPendaftaran',
            'totalPembayaran',
            'deltaPasien',
            'deltaDokter',
            'deltaRekamMedis',
            'deltaPendaftaran',
            'deltaPembayaran',
            // Tabel menunggu
            'pendaftaranMenunggu',
            // Chart
            'chartLabels',
            'chartPendaftaran',
            'chartDiterima',
            // Pendapatan
            'pendapatanBulanIni',
            'deltaPendapatan',
            // Metode
            'metodePembayaran',
            // Notifikasi
            'notifData',
            'notifCount',
            // Klinik
            'pengaturan'
        ));
    }

    /**
     * Verifikasi pendaftaran (PATCH) — sesuai use case Admin: Verifikasi Pendaftaran Online
     *
     * Dipakai oleh widget "Pendaftaran Menunggu Verifikasi" di dashboard.
     * Ini jalur ke-3 (selain PembayaranController::verifikasi() dan
     * PendaftaranController::updateStatus()) yang bisa mengubah
     * status_pendaftaran, jadi harus punya proteksi yang sama supaya
     * konsisten:
     *  1) Jangan timpa status "selesai" yang sudah punya rekam medis.
     *  2) Kalau di-set "diperiksa", ikut samakan status_pembayaran jadi
     *     "lunas" — dokter hanya melihat pasien dengan status_pembayaran
     *     'lunas' (lihat Dokter\PasienController::index()), jadi tanpa ini
     *     pasien yang "diverifikasi" lewat widget dashboard tidak akan
     *     pernah muncul di daftar pasien dokter.
     */
    public function verifikasiPendaftaran(Request $request, $id)
    {
        $pendaftaran = PendaftaranOnline::with('rekamMedis')->findOrFail($id);

        $request->validate([
            'aksi' => 'required|in:diperiksa,dibatalkan',
        ]);

        if ($pendaftaran->status_pendaftaran === 'selesai' && $pendaftaran->rekamMedis) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Pendaftaran ini sudah punya rekam medis dan tidak bisa diubah statusnya dari sini.');
        }

        $data = [
            'status_pendaftaran' => $request->aksi,
            'catatan_admin'      => $request->catatan_admin,
        ];

        if ($request->aksi === 'diperiksa' && $pendaftaran->status_pembayaran !== 'lunas') {
            $data['status_pembayaran'] = 'lunas';
        }

        $pendaftaran->update($data);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Pendaftaran berhasil diverifikasi.');
    }
}
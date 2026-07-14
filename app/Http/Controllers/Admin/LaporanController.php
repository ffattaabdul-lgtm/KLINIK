<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\PendaftaranOnline;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Helper bersama: bangun query pendaftaran sesuai filter yang dipakai
     * baik oleh halaman index maupun export PDF (biar datanya selalu sinkron).
     */
    private function pendaftaranQuery(Request $request)
    {
        $mulai  = $request->filled('tanggal_mulai') ? $request->tanggal_mulai : now()->startOfMonth()->format('Y-m-d');
        $akhir  = $request->filled('tanggal_akhir')  ? $request->tanggal_akhir  : now()->endOfMonth()->format('Y-m-d');

        $query = PendaftaranOnline::with(['pasien', 'dokter', 'jadwal'])
            ->whereBetween('tanggal_daftar', [$mulai, $akhir]);

        if ($request->filled('dokter_id')) {
            $query->where('dokter_id', $request->dokter_id);
        }

        if ($request->filled('layanan')) {
            $query->whereHas('dokter.poli', function ($q) use ($request) {
                $q->where('nama_poli', $request->layanan);
            });
        }

        if ($request->filled('status')) {
            match ($request->status) {
                'selesai'    => $query->where('status_pendaftaran', 'selesai'),
                'proses'     => $query->whereIn('status_pendaftaran', ['menunggu', 'diperiksa']),
                'dibatalkan' => $query->where('status_pendaftaran', 'dibatalkan'),
                default      => null,
            };
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_antrian', 'like', "%{$s}%")
                  ->orWhereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%{$s}%"))
                  ->orWhereHas('dokter', fn($d) => $d->where('nama_lengkap', 'like', "%{$s}%"));
            });
        }

        return [$query, $mulai, $akhir];
    }

    public function pendaftaran(Request $request)
    {
        [$query, $mulai, $akhir] = $this->pendaftaranQuery($request);

        // ── KARTU STATISTIK ──
        $totalPendaftaran = (clone $query)->count();
        $selesai          = (clone $query)->where('status_pendaftaran', 'selesai')->count();
        $dalamProses      = (clone $query)->whereIn('status_pendaftaran', ['menunggu', 'diperiksa'])->count();
        $dibatalkan       = (clone $query)->where('status_pendaftaran', 'dibatalkan')->count();

        $jumlahHari  = max(1, Carbon::parse($mulai)->diffInDays(Carbon::parse($akhir)) + 1);
        $rataRataHari = round($totalPendaftaran / $jumlahHari);

        $pctSelesai    = $totalPendaftaran > 0 ? round($selesai / $totalPendaftaran * 100, 1)    : 0;
        $pctProses     = $totalPendaftaran > 0 ? round($dalamProses / $totalPendaftaran * 100, 1) : 0;
        $pctDibatalkan = $totalPendaftaran > 0 ? round($dibatalkan / $totalPendaftaran * 100, 1)  : 0;

        // ── CHART: TREN PENDAFTARAN HARIAN ──
        $tren = (clone $query)
            ->selectRaw('tanggal_daftar,
                COUNT(*) as total,
                SUM(CASE WHEN status_pendaftaran = "selesai" THEN 1 ELSE 0 END) as selesai,
                SUM(CASE WHEN status_pendaftaran IN ("menunggu","diperiksa") THEN 1 ELSE 0 END) as proses,
                SUM(CASE WHEN status_pendaftaran = "dibatalkan" THEN 1 ELSE 0 END) as batal')
            ->groupBy('tanggal_daftar')
            ->orderBy('tanggal_daftar')
            ->get()
            ->keyBy(fn($t) => Carbon::parse($t->tanggal_daftar)->format('Y-m-d'));

        // Isi semua tanggal dalam rentang filter, termasuk yang tidak ada pendaftaran (diisi 0),
        // supaya grafik tidak "melompat" dan garisnya tidak menyesatkan.
        $periode = collect();
        $cursor  = Carbon::parse($mulai);
        $batasAkhir = Carbon::parse($akhir);
        while ($cursor->lte($batasAkhir)) {
            $periode->push($cursor->format('Y-m-d'));
            $cursor->addDay();
        }

        $chartLabels  = $periode->map(fn($tgl) => Carbon::parse($tgl)->locale('id')->isoFormat('D MMM'))->values();
        $chartTotal   = $periode->map(fn($tgl) => (int) ($tren[$tgl]->total   ?? 0))->values();
        $chartSelesai = $periode->map(fn($tgl) => (int) ($tren[$tgl]->selesai ?? 0))->values();
        $chartProses  = $periode->map(fn($tgl) => (int) ($tren[$tgl]->proses  ?? 0))->values();
        $chartBatal   = $periode->map(fn($tgl) => (int) ($tren[$tgl]->batal   ?? 0))->values();

        // ── FILTER DROPDOWN OPTIONS ──
        $dokterList  = Dokter::with('poli')->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'poli_id']);
        $layananList = \App\Models\Poli::orderBy('nama_poli')->pluck('nama_poli');

        // ── TABEL (PAGINATED) ──
        $pendaftarans = $query->orderByDesc('tanggal_daftar')->orderByDesc('id')->paginate(10)->withQueryString();

        return view('admin.laporan.pendaftaran', compact(
            'pendaftarans', 'mulai', 'akhir',
            'totalPendaftaran', 'selesai', 'dalamProses', 'dibatalkan', 'rataRataHari',
            'pctSelesai', 'pctProses', 'pctDibatalkan',
            'chartLabels', 'chartTotal', 'chartSelesai', 'chartProses', 'chartBatal',
            'dokterList', 'layananList'
        ));
    }

    public function pendaftaranExportPdf(Request $request)
    {
        [$query, $mulai, $akhir] = $this->pendaftaranQuery($request);
        $pendaftarans = $query->orderBy('tanggal_daftar')->orderBy('id')->get();

        $totalPendaftaran = $pendaftarans->count();
        $selesai          = $pendaftarans->where('status_pendaftaran', 'selesai')->count();
        $dalamProses      = $pendaftarans->whereIn('status_pendaftaran', ['menunggu', 'diperiksa'])->count();
        $dibatalkan       = $pendaftarans->where('status_pendaftaran', 'dibatalkan')->count();

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.laporan.pendaftaran-pdf', compact(
            'pendaftarans', 'mulai', 'akhir', 'totalPendaftaran', 'selesai', 'dalamProses', 'dibatalkan'
        ))->setPaper('a4', 'landscape');

        $namaFile = 'Laporan-Pendaftaran-' . $mulai . '_' . $akhir . '.pdf';
        return $pdf->stream($namaFile);
    }

    public function pasien(Request $request)
    {

        // 1. Ambil filter bulan & tahun (Default: bulan & tahun sekarang)
        $bulan = $request->bulan ?? now()->month;
        $tahun = $request->tahun ?? now()->year;

        // ==========================================
        // KEY METRICS (UNTUK CARDS DI ATAS)
        // ==========================================
        $totalPasien = Pasien::count();
        
        $pasienBaru = Pasien::whereMonth('created_at', $bulan)
            ->whereYear('created_at', $tahun)
            ->count();

        $pasienLama = Pasien::where(function($query) use ($bulan, $tahun) {
                $query->whereYear('created_at', '<', $tahun)
                      ->orWhere(function($q) use ($bulan, $tahun) {
                          $q->whereYear('created_at', $tahun)
                            ->whereMonth('created_at', '<', $bulan);
                      });
            })->count();

        $totalKunjungan = PendaftaranOnline::whereMonth('tanggal_daftar', $bulan)
            ->whereYear('tanggal_daftar', $tahun)
            ->count();

        $totalPasienAktifBulanIni = PendaftaranOnline::whereMonth('tanggal_daftar', $bulan)
            ->whereYear('tanggal_daftar', $tahun)
            ->distinct('pasien_id')
            ->count();

        $rataKunjungan = $totalPasienAktifBulanIni > 0 
            ? round($totalKunjungan / $totalPasienAktifBulanIni, 2) 
            : 0;

        // Nilai persentase tren (bisa kamu kembangkan dinamis nanti)
        $trenPasienBaru = "12.5%";
        $trenPasienLama = "8.3%";
        $trenKunjunganPersen = "15.2%";

        // ==========================================
        // DATA GENDER DISTRIBUTION (DONUT CHART)
        // ==========================================
        $jumlahLaki = Pasien::where('jenis_kelamin', 'L')->count();
        $jumlahPerempuan = Pasien::where('jenis_kelamin', 'P')->count();
        $totalGender = $jumlahLaki + $jumlahPerempuan;

        $pctLaki = $totalGender > 0 ? round(($jumlahLaki / $totalGender) * 100) : 0;
        $pctPerempuan = $totalGender > 0 ? round(($jumlahPerempuan / $totalGender) * 100) : 0;

        // ==========================================
        // DATA TREND KUNJUNGAN (LINE CHART)
        // ==========================================
        $rawTren = PendaftaranOnline::whereMonth('tanggal_daftar', $bulan)
            ->whereYear('tanggal_daftar', $tahun)
            ->selectRaw('DAY(tanggal_daftar) as hari, count(*) as total')
            ->groupBy('hari')
            ->orderBy('hari', 'asc')
            ->get();

        $chartLabels = [];
        $chartDataKunjungan = [];
        $chartDataPasienBaru = [];

        foreach ($rawTren as $item) {
            $chartLabels[] = $item->hari . ' ' . Carbon::create()->month($bulan)->translatedFormat('M');
            $chartDataKunjungan[] = $item->total;
            $chartDataPasienBaru[] = round($item->total * 0.2); // Contoh visualisasi pasien baru
        }

        if (empty($chartLabels)) {
            $chartLabels = ['01 Jun', '05 Jun', '10 Jun', '15 Jun', '20 Jun', '25 Jun', '30 Jun'];
            $chartDataKunjungan = [0, 0, 0, 0, 0, 0, 0];
            $chartDataPasienBaru = [0, 0, 0, 0, 0, 0, 0];
        }

        // ==========================================
        // DATA PASIEN (TABLE WITH PAGINATION)
        // ==========================================
        $pasienList = Pasien::with('user')
            ->whereHas('pendaftaranOnline', function($query) use ($bulan, $tahun) {
                $query->whereMonth('tanggal_daftar', $bulan)
                        ->whereYear('tanggal_daftar', $tahun);
            })
            ->withCount(['pendaftaranOnline as kunjungan_count'])
            ->paginate(20);

        return view('admin.laporan1.index', compact(
            'bulan', 'tahun',
            'totalPasien', 'pasienBaru', 'pasienLama', 'totalKunjungan', 'rataKunjungan',
            'trenPasienBaru', 'trenPasienLama', 'trenKunjunganPersen',
            'jumlahLaki', 'jumlahPerempuan', 'pctLaki', 'pctPerempuan',
            'chartLabels', 'chartDataKunjungan', 'chartDataPasienBaru',
            'pasienList'
        ));
    }

    public function pembayaran(Request $request)
    {
        $mulai = $request->filled('tanggal_mulai') ? $request->tanggal_mulai : now()->startOfMonth()->format('Y-m-d');
        $akhir = $request->filled('tanggal_akhir')  ? $request->tanggal_akhir  : now()->endOfMonth()->format('Y-m-d');
    
        $query = PendaftaranOnline::with(['pasien', 'dokter'])
            ->whereBetween('tanggal_daftar', [$mulai, $akhir]);
    
        if ($request->filled('dokter_id')) {
            $query->where('dokter_id', $request->dokter_id);
        }
    
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pembayaran', $request->status);
        }
    
        if ($request->filled('metode') && $request->metode !== 'semua') {
            $query->where('metode_pembayaran', $request->metode);
        }
    
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%{$s}%"))
                ->orWhereHas('dokter', fn($d) => $d->where('nama_lengkap', 'like', "%{$s}%"))
                ->orWhere('id', 'like', "%{$s}%");
            });
        }
    
        // ── KARTU STATISTIK ──
        $baseStat = PendaftaranOnline::whereBetween('tanggal_daftar', [$mulai, $akhir]);
    
        $pembayaranLunas    = (clone $baseStat)->where('status_pembayaran', 'lunas')->sum('biaya');
        $pembayaranTertunda = (clone $baseStat)->where('status_pembayaran', 'menunggu')->sum('biaya');
        $pembayaranGagal    = (clone $baseStat)->where('status_pembayaran', 'ditolak')->sum('biaya');
        $totalPendapatan    = $pembayaranLunas;
        $totalTransaksi     = (clone $baseStat)->count();
    
        $totalSemua     = max($pembayaranLunas + $pembayaranTertunda + $pembayaranGagal, 1);
        $persenLunas    = round(($pembayaranLunas / $totalSemua) * 100, 1);
        $persenTertunda = round(($pembayaranTertunda / $totalSemua) * 100, 1);
        $persenGagal    = round(($pembayaranGagal / $totalSemua) * 100, 1);
    
        // ── CHART: TREN PENDAPATAN HARIAN ──
        $tren = (clone $baseStat)
            ->where('status_pembayaran', 'lunas')
            ->selectRaw('tanggal_daftar, SUM(biaya) as total')
            ->groupBy('tanggal_daftar')
            ->orderBy('tanggal_daftar')
            ->get()
            ->keyBy(fn($t) => Carbon::parse($t->tanggal_daftar)->format('Y-m-d'));
    
        // Isi semua tanggal dalam rentang, termasuk yang tidak ada transaksi (diisi 0)
        $periode = collect();
        $cursor  = Carbon::parse($mulai);
        $batasAkhir = Carbon::parse($akhir);
        while ($cursor->lte($batasAkhir)) {
            $periode->push($cursor->format('Y-m-d'));
            $cursor->addDay();
        }
    
        $chartLabels = $periode->map(fn($tgl) => Carbon::parse($tgl)->locale('id')->isoFormat('D MMM'))->values();
        $chartValues = $periode->map(fn($tgl) => (float) ($tren[$tgl]->total ?? 0))->values();
    
        // ── DISTRIBUSI BERDASARKAN METODE PEMBAYARAN (DONUT) ──
        $distribusiMetode = (clone $baseStat)
            ->where('status_pembayaran', 'lunas')
            ->selectRaw('metode_pembayaran, SUM(biaya) as total')
            ->groupBy('metode_pembayaran')
            ->orderByDesc('total')
            ->get();
    
        // ── FILTER DROPDOWN ──
        $dokterList = Dokter::with('poli')->orderBy('nama_lengkap')->get(['id', 'nama_lengkap', 'poli_id']);
    
        // ── TABEL (PAGINATED) ──
        $pembayarans = $query->orderByDesc('updated_at')->paginate(10)->withQueryString();
    
        return view('admin.laporan3.pembayaran', compact(
            'pembayarans', 'mulai', 'akhir',
            'totalPendapatan', 'pembayaranLunas', 'pembayaranTertunda', 'pembayaranGagal',
            'totalTransaksi', 'persenLunas', 'persenTertunda', 'persenGagal',
            'chartLabels', 'chartValues', 'distribusiMetode', 'dokterList'
        ));
    }
}
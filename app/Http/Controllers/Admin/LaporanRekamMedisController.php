<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis; // Sesuaikan dengan nama Model Rekam Medis kamu
use App\Models\Dokter;     // Sesuaikan dengan nama Model Dokter kamu
use Carbon\Carbon;
use DB;

class LaporanRekamMedisController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil Filter Data
        $periode = $request->get('periode', Carbon::now()->startOfMonth()->format('d/m/Y') . ' - ' . Carbon::now()->endOfMonth()->format('d/m/Y'));
        $dokterId = $request->get('dokter_id');
        $layanan = $request->get('layanan');
        $diagnosa = $request->get('diagnosa');

        // Pecah Periode Tanggal
        $dates = explode(' - ', $periode);
        $startDate = Carbon::createFromFormat('d/m/Y', $dates[0])->startOfDay();
        $endDate = Carbon::createFromFormat('d/m/Y', $dates[1])->endOfDay();

        // 2. Query Utama dengan Relasi Eager Loading
        $query = RekamMedis::with(['pasien', 'dokter'])
            ->whereBetween('tanggal_periksa', [$startDate, $endDate]);

        if ($dokterId) {
            $query->where('dokter_id', $dokterId);
        }
        if ($diagnosa) {
            $query->where('diagnosa', 'LIKE', '%' . $diagnosa . '%');
        }
        
        // Filter jenis layanan via poli dokter
        if ($layanan) {
            $query->whereHas('dokter.poli', function($q) use ($layanan) {
                $q->where('nama_poli', $layanan);
            });
        }

        // 3. Ambil Data untuk Statistik Ringkas
        $totalRekamMedis = (clone $query)->count();
        
        // Hitung rekam medis baru/lama berdasarkan riwayat kunjungan pertama pasien
        $pasienBaru = (clone $query)->whereHas('pasien', function ($q) use ($startDate) {
            $q->where('created_at', '>=', $startDate);
        })->count();
        $pasienLama = $totalRekamMedis - $pasienBaru;

        // Total tindakan medis (Menghitung record yang kolom tindakannya diisi/tidak null)
        $totalTindakan = (clone $query)->whereNotNull('tindakan')->count();

        // Rata-rata pemeriksaan / hari dalam range periode terpilih
        $selisihHari = $startDate->diffInDays($endDate) ?: 1;
        $rataPemeriksaan = $totalRekamMedis / $selisihHari;

        // 4. Data untuk Donut Chart (Distribusi Layanan berdasarkan Poli Dokter)
        $distribusiLayanan = (clone $query)
            ->join('dokters', 'rekam_medis.dokter_id', '=', 'dokters.id')
            ->join('polis', 'dokters.poli_id', '=', 'polis.id')
            ->select('polis.nama_poli as nama_layanan', DB::raw('count(*) as jumlah'))
            ->groupBy('polis.nama_poli')
            ->get();

        // Olah data donut menjadi array matang agar VS Code anti-garis merah
        $donutLabels = $distribusiLayanan->pluck('nama_layanan')->toArray();
        $donutData = $distribusiLayanan->pluck('jumlah')->toArray();

        // 5. Data Grafik Trend (Group Harian)
        $trendData = (clone $query)
            ->select(DB::raw('DATE(tanggal_periksa) as tanggal'), DB::raw('count(*) as jumlah'))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get();

        $chartLabels = [];
        $chartDataKunjungan = [];
        foreach ($trendData as $data) {
            $chartLabels[] = Carbon::parse($data->tanggal)->translatedFormat('d M');
            $chartDataKunjungan[] = $data->jumlah;
        }

        // 6. Data Tabel Pasien (Pagination 10 data)
        $rekamMedisList = $query->latest('tanggal_periksa')->paginate(10);

        // Master Dokter untuk Filter Dropdown
        $dokterList = Dokter::with('poli')->get();

        // Mengirim data bersih ke view
        return view('admin.laporan2.index', compact(
            'rekamMedisList', 'dokterList', 'totalRekamMedis', 'pasienBaru', 
            'pasienLama', 'totalTindakan', 'rataPemeriksaan', 'chartLabels', 
            'chartDataKunjungan', 'distribusiLayanan', 'periode',
            'donutLabels', 'donutData'
        ));
    }
}
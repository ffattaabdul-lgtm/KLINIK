<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\RekamMedis;
use App\Models\Dokter;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class LaporanRekamMedisController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', Carbon::now()->startOfMonth()->format('d/m/Y') . ' - ' . Carbon::now()->endOfMonth()->format('d/m/Y'));
        $dokterId = $request->get('dokter_id');
        $layanan = $request->get('layanan');
        $diagnosa = $request->get('diagnosa');

        $dates = explode(' - ', $periode);
        try {
            $startDate = Carbon::createFromFormat('d/m/Y', $dates[0] ?? now()->startOfMonth()->format('d/m/Y'))->startOfDay();
            $endDate = Carbon::createFromFormat('d/m/Y', $dates[1] ?? now()->endOfMonth()->format('d/m/Y'))->endOfDay();
        } catch (\Throwable $e) {
            $startDate = Carbon::now()->startOfMonth()->startOfDay();
            $endDate = Carbon::now()->endOfMonth()->endOfDay();
            $periode = $startDate->format('d/m/Y') . ' - ' . $endDate->format('d/m/Y');
        }

        $query = RekamMedis::with(['pasien', 'dokter.poli'])
            ->whereBetween('tanggal_periksa', [$startDate, $endDate]);

        if ($dokterId) {
            $query->where('dokter_id', $dokterId);
        }

        if ($diagnosa) {
            $query->where('diagnosa', 'LIKE', '%' . $diagnosa . '%');
        }

        if ($layanan) {
            $query->whereHas('dokter.poli', function ($q) use ($layanan) {
                $q->where('nama_poli', $layanan);
            });
        }

        $totalRekamMedis = (clone $query)->count();

        $rekamMedisBaru = (clone $query)
            ->whereDoesntHave('pasien.rekamMedis', function ($q) use ($startDate) {
                $q->where('tanggal_periksa', '<', $startDate);
            })
            ->count();

        $rekamMedisLama = max(0, $totalRekamMedis - $rekamMedisBaru);
        $pasienBaru = $rekamMedisBaru;
        $pasienLama = $rekamMedisLama;

        $totalTindakan = (clone $query)
            ->whereNotNull('tindakan')
            ->where('tindakan', '!=', '')
            ->count();

        $jumlahHari = max(1, $startDate->copy()->startOfDay()->diffInDays($endDate->copy()->startOfDay()) + 1);
        $rataPemeriksaan = $totalRekamMedis / $jumlahHari;

        $distribusiLayanan = (clone $query)
            ->join('dokters', 'rekam_medis.dokter_id', '=', 'dokters.id')
            ->join('polis', 'dokters.poli_id', '=', 'polis.id')
            ->select('polis.nama_poli as nama_layanan', DB::raw('COUNT(*) as jumlah'))
            ->groupBy('polis.nama_poli')
            ->orderByDesc('jumlah')
            ->get();

        $donutLabels = $distribusiLayanan->pluck('nama_layanan')->toArray();
        $donutData = $distribusiLayanan->pluck('jumlah')->toArray();

        $trendData = (clone $query)
            ->select(DB::raw('DATE(tanggal_periksa) as tanggal'), DB::raw('COUNT(*) as jumlah'))
            ->groupBy('tanggal')
            ->orderBy('tanggal', 'ASC')
            ->get()
            ->keyBy(fn($row) => Carbon::parse($row->tanggal)->format('Y-m-d'));

        $chartLabels = [];
        $chartDataKunjungan = [];
        $cursor = $startDate->copy()->startOfDay();
        while ($cursor->lte($endDate)) {
            $key = $cursor->format('Y-m-d');
            $chartLabels[] = $cursor->locale('id')->isoFormat('D MMM');
            $chartDataKunjungan[] = (int) ($trendData[$key]->jumlah ?? 0);
            $cursor->addDay();
        }

        $rekamMedisList = $query->latest('tanggal_periksa')->paginate(10)->withQueryString();
        $dokterList = Dokter::with('poli')->orderBy('nama_lengkap')->get();

        return view('admin.laporan2.index', compact(
            'rekamMedisList',
            'dokterList',
            'totalRekamMedis',
            'pasienBaru',
            'pasienLama',
            'totalTindakan',
            'rataPemeriksaan',
            'chartLabels',
            'chartDataKunjungan',
            'distribusiLayanan',
            'periode',
            'donutLabels',
            'donutData'
        ));
    }
}

<?php
// ============================================================
// app/Http/Controllers/dokter/RiwayatPemeriksaanController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RiwayatPemeriksaanController extends Controller
{
    private function getDokter(): Dokter
    {
        return Dokter::where('user_id', Auth::id())->firstOrFail();
    }

    private function applyFilters(Request $request, $query)
    {
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('diagnosa', 'like', "%{$search}%")
                    ->orWhere('keluhan', 'like', "%{$search}%")
                    ->orWhereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('tanggal')) {
            match ($request->tanggal) {
                'hari_ini'   => $query->whereDate('tanggal_periksa', now()->toDateString()),
                'minggu_ini' => $query->whereBetween('tanggal_periksa', [now()->startOfWeek(), now()->endOfWeek()]),
                'bulan_ini'  => $query->whereMonth('tanggal_periksa', now()->month)->whereYear('tanggal_periksa', now()->year),
                default      => null,
            };
        }

        if ($request->filled('pasien_id')) {
            $query->where('pasien_id', $request->pasien_id);
        }

        if ($request->filled('diagnosa')) {
            $query->where('diagnosa', $request->diagnosa);
        }

        return $query;
    }

    public function index(Request $request)
    {
        $dokter  = $this->getDokter();
        $baseOwn = RekamMedis::where('dokter_id', $dokter->id);

        $query = $this->applyFilters($request, RekamMedis::with('pasien')->where('dokter_id', $dokter->id));

        $urutan = $request->get('urutan', 'terbaru');
        $query->orderBy('tanggal_periksa', $urutan === 'terlama' ? 'asc' : 'desc');

        $perPage = (int) $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50]) ? $perPage : 10;

        $riwayat = $query->paginate($perPage)->withQueryString();

        // ── Ringkasan Riwayat ──
        $totalPemeriksaan = (clone $baseOwn)->count();
        $diagnosisBerbeda = (clone $baseOwn)->distinct('diagnosa')->count('diagnosa');
        $tindakanDilakukan = (clone $baseOwn)->whereNotNull('tindakan')->where('tindakan', '!=', '')->count();

        // Dihitung di sisi PHP (bukan DATE_FORMAT() raw SQL) supaya tetap jalan
        // di driver database manapun (MySQL, SQLite, Postgres) — DATE_FORMAT()
        // adalah fungsi khusus MySQL dan akan error di SQLite (misalnya saat testing).
        $bulanBerbeda = (clone $baseOwn)
            ->pluck('tanggal_periksa')
            ->map(fn($tanggal) => \Carbon\Carbon::parse($tanggal)->format('Y-m'))
            ->unique()
            ->count();
        $rataRataPerBulan = $bulanBerbeda > 0 ? (int) round($totalPemeriksaan / $bulanBerbeda) : $totalPemeriksaan;

        // ── 5 Diagnosis terbanyak (sepanjang riwayat) ──
        $diagnosaTerbanyak = (clone $baseOwn)
            ->selectRaw('diagnosa, COUNT(*) as jumlah')
            ->groupBy('diagnosa')
            ->orderByDesc('jumlah')
            ->take(20)
            ->get();

        // ── Data untuk dropdown filter ──
        $daftarPasien = (clone $baseOwn)->with('pasien')->get()
            ->pluck('pasien')->filter()->unique('id')->sortBy('nama_lengkap')->values();

        $daftarDiagnosa = (clone $baseOwn)->distinct()->orderBy('diagnosa')->pluck('diagnosa');

        return view('dokter.riwayat-pemeriksaan.index', [
            'dokter'            => $dokter,
            'riwayat'           => $riwayat,
            'totalPemeriksaan'  => $totalPemeriksaan,
            'diagnosisBerbeda'  => $diagnosisBerbeda,
            'tindakanDilakukan' => $tindakanDilakukan,
            'rataRataPerBulan'  => $rataRataPerBulan,
            'diagnosaTerbanyak' => $diagnosaTerbanyak,
            'daftarPasien'      => $daftarPasien,
            'daftarDiagnosa'    => $daftarDiagnosa,
        ]);
    }

    public function export(Request $request)
    {
        $dokter = $this->getDokter();
        $query  = $this->applyFilters($request, RekamMedis::with('pasien')->where('dokter_id', $dokter->id));
        $rows   = $query->orderByDesc('tanggal_periksa')->get();

        $filename = 'riwayat-pemeriksaan-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Pasien', 'Tanggal Periksa', 'Keluhan', 'Diagnosa', 'Tindakan', 'Resep Obat', 'Catatan Dokter']);

            foreach ($rows as $i => $rm) {
                fputcsv($handle, [
                    $i + 1,
                    $rm->pasien->nama_lengkap ?? '-',
                    $rm->tanggal_periksa->format('d-m-Y H:i'),
                    $rm->keluhan,
                    $rm->diagnosa,
                    $rm->tindakan,
                    $rm->resep_obat,
                    $rm->catatan_dokter,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}
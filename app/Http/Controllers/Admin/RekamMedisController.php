<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RekamMedis;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;

class RekamMedisController extends Controller
{
    /**
     * Halaman utama Rekam Medis.
     * Kiri: daftar pasien (dengan kunjungan terakhir)
     * Kanan: detail rekam medis pasien yang dipilih + riwayat kunjungan
     */
    public function index(Request $request)
    {
        // ── Daftar pasien (panel kiri) ─────────────────────────
        $pasienQuery = Pasien::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $pasienQuery->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                ->orWhere('nik', 'like', "%$search%");
            });
        }

        // Urutkan berdasarkan kunjungan terakhir (subquery ke rekam_medis)
        $pasienQuery->withMax('rekamMedis as kunjungan_terakhir', 'tanggal_periksa')
                    ->orderByDesc('kunjungan_terakhir');

        $pasiens = $pasienQuery->paginate(10)->withQueryString();

        // ── Pasien yang dipilih (panel kanan) ──────────────────
        $pasienId = $request->get('pasien_id', optional($pasiens->first())->id);
        $pasienAktif = $pasienId ? Pasien::find($pasienId) : null;

        // ── Riwayat kunjungan (rekam medis) pasien terpilih ────
        $riwayat = collect();
        $ringkasan = [
            'total_kunjungan' => 0,
            'total_resep'     => 0,
            'total_tindakan'  => 0,
            'total_lab'       => 0,
        ];

        if ($pasienAktif) {
            $riwayatQuery = RekamMedis::with('dokter')
                ->where('pasien_id', $pasienAktif->id);

            // Filter dokter
            if ($request->filled('dokter_id')) {
                $riwayatQuery->where('dokter_id', $request->dokter_id);
            }

            // Filter rentang tanggal
            if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
                $riwayatQuery->whereBetween('tanggal_periksa', [
                    $request->tanggal_mulai . ' 00:00:00',
                    $request->tanggal_akhir . ' 23:59:59',
                ]);
            }

            // Filter diagnosa
            if ($request->filled('diagnosa')) {
                $riwayatQuery->where('diagnosa', 'like', '%' . $request->diagnosa . '%');
            }

            $riwayat = $riwayatQuery->orderByDesc('tanggal_periksa')->get();

            // ── Ringkasan rekam medis ───────────────────────────
            $ringkasan['total_kunjungan'] = $riwayat->count();

            // Total resep: hitung jumlah obat dari field resep_obat
            // (resep_obat disimpan sebagai teks, dipisah koma/baris baru)
            $ringkasan['total_resep'] = $riwayat->sum(function ($r) {
                if (!$r->resep_obat) return 0;
                return count(array_filter(preg_split('/[,\n]/', $r->resep_obat)));
            });

            // Total tindakan: hitung baris yang punya isi tindakan
            $ringkasan['total_tindakan'] = $riwayat->whereNotNull('tindakan')
                ->where('tindakan', '!=', '')
                ->count();

            // Total pemeriksaan lab: hitung dari tindakan yang mengandung kata "lab"
            $ringkasan['total_lab'] = $riwayat->filter(function ($r) {
                return $r->tindakan && stripos($r->tindakan, 'lab') !== false;
            })->count();
        }

        // Dropdown dokter untuk filter
        $dokterList = Dokter::orderBy('nama_lengkap')->get();

        // Dropdown diagnosa unik untuk filter
        $diagnosaList = RekamMedis::distinct()->pluck('diagnosa')->filter()->sort()->values();

        return view('admin.rekam-medis.index', compact(
            'pasiens',
            'pasienAktif',
            'riwayat',
            'ringkasan',
            'dokterList',
            'diagnosaList'
        ));
    }

    /**
     * Detail satu rekam medis (untuk tombol "Lihat Detail" per baris kunjungan).
     */
    public function show($id)
    {
        $rekam = RekamMedis::with(['pasien', 'dokter', 'pendaftaran'])->findOrFail($id);
        return view('admin.rekam-medis.show', compact('rekam'));
    }

    public function downloadPdf($id)
    {
        // 1. Ambil data rekam medis beserta relasinya
        $rekam = \App\Models\RekamMedis::with(['pasien', 'dokter'])->findOrFail($id);

        // 2. Load view khusus cetak PDF dan lempar datanya
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.rekam-medis.pdf', compact('rekam'));
        
        // 3. Set ukuran kertas A4 potrait
        $pdf->setPaper('a4', 'portrait');

        // 4. Langsung download filenya
        return $pdf->download('Rekam_Medis_' . ($rekam->pasien->nama ?? 'Pasien') . '.pdf');
    }

}
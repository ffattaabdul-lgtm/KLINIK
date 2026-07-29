<?php
// ============================================================
// app/Http/Controllers/User/RekamMedisController.php
// ============================================================
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    /**
     * Halaman gabungan: daftar kunjungan (kiri) + detail rekam medis (kanan)
     * Pilih kunjungan lewat ?kunjungan=ID, default: kunjungan terbaru
     */
    public function index(Request $request)
    {
        $pasien = Pasien::with('user')
        ->where('user_id', Auth::id())
        ->firstOrFail();

        $rekamMedisList = RekamMedis::with(['dokter', 'pendaftaran'])
            ->where('pasien_id', $pasien->id)
            ->orderByDesc('tanggal_periksa')
            ->get();

        // ── Tentukan kunjungan yang sedang dipilih ──
        $selected = null;
        if ($request->filled('kunjungan')) {
            $selected = $rekamMedisList->firstWhere('id', (int) $request->kunjungan);
        }
        if (! $selected) {
            $selected = $rekamMedisList->first();
        }

        // ── Statistik header ──
        $totalKunjungan    = $rekamMedisList->count();
        $riwayatPenyakit   = $rekamMedisList->pluck('diagnosa')->filter()->unique()->count();
        $terakhirKunjungan = $rekamMedisList->first();

        return view('user.rekam-medis.index', compact(
            'rekamMedisList',
            'pasien',
            'selected',
            'totalKunjungan',
            'riwayatPenyakit',
            'terakhirKunjungan'
        ));
    }

    public function show(RekamMedis $rekamMedis)
    {
        $pasien = Pasien::with('user')
        ->where('user_id', Auth::id())
        ->firstOrFail();
        abort_if($rekamMedis->pasien_id !== $pasien->id, 403);

        $rekamMedis->load(['dokter', 'pendaftaran', 'pasien']);
        return view('user.rekam-medis.show', compact('rekamMedis'));
    }

    /**
     * Unduh / tampilkan rekam medis sebagai PDF.
     * Dibuka di tab baru (stream), bukan langsung didownload paksa,
     * supaya pasien bisa lihat dulu isinya sebelum menyimpan.
     */
    public function downloadPdf(RekamMedis $rekamMedis)
    {
        $pasien = Pasien::with('user')
        ->where('user_id', Auth::id())
        ->firstOrFail();
        abort_if($rekamMedis->pasien_id !== $pasien->id, 403);

        $rekamMedis->load(['dokter', 'pendaftaran', 'pasien']);

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('user.rekam-medis.pdf', compact('rekamMedis'))
            ->setPaper('a4', 'portrait');

        $namaFile = 'Rekam-Medis-' . \Illuminate\Support\Str::slug($rekamMedis->pasien->nama_lengkap) . '-' .
            \Carbon\Carbon::parse($rekamMedis->tanggal_periksa)->format('Y-m-d') . '.pdf';

        return $pdf->stream($namaFile);
    }
}

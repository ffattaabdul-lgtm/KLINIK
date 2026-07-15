<?php
// ============================================================
// app/Http/Controllers/dokter/DashboardController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PendaftaranOnline;
use App\Models\RekamMedis;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dokter = Dokter::where('user_id', Auth::id())->firstOrFail();

        $jadwalHariIni = $dokter->jadwals()
            ->where('hari', now()->locale('id')->isoFormat('dddd'))
            ->get();

        $pasienHariIni = PendaftaranOnline::where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', today())
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->with('pasien')
            ->get();

        $totalPasien   = PendaftaranOnline::where('dokter_id', $dokter->id)->count();
        $totalRekamMedis = RekamMedis::where('dokter_id', $dokter->id)->count();

        return view('dokter.dashboard', compact(
            'dokter',
            'jadwalHariIni',
            'pasienHariIni',
            'totalPasien',
            'totalRekamMedis'
        ));
    }
}

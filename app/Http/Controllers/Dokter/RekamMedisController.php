<?php
// ============================================================
// app/Http/Controllers/dokter/RekamMedisController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\PendaftaranOnline;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RekamMedisController extends Controller
{
    private function getDokter(): Dokter
    {
        return Dokter::where('user_id', Auth::id())->firstOrFail();
    }

    public function index(Request $request)
    {
        $dokter = $this->getDokter();

        $query = RekamMedis::with('pasien')->where('dokter_id', $dokter->id);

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

        $urutan = $request->get('urutan', 'terbaru');
        $query->orderBy('tanggal_periksa', $urutan === 'terlama' ? 'asc' : 'desc');

        $perPage = (int) $request->get('per_page', 10);
        $perPage = in_array($perPage, [10, 25, 50]) ? $perPage : 10;

        $rekamMedis = $query->paginate($perPage)->withQueryString();

        // ── Ringkasan (scoped ke dokter ini) ──
        $baseOwn = RekamMedis::where('dokter_id', $dokter->id);

        $totalRekamMedis = (clone $baseOwn)->count();
        $bulanIni        = (clone $baseOwn)->whereMonth('tanggal_periksa', now()->month)->whereYear('tanggal_periksa', now()->year)->count();
        $pasienUnik      = (clone $baseOwn)->distinct('pasien_id')->count('pasien_id');
        $hariIni         = (clone $baseOwn)->whereDate('tanggal_periksa', now()->toDateString())->count();

        // ── Diagnosa terbanyak ──
        $diagnosaTerbanyak = (clone $baseOwn)
            ->selectRaw('diagnosa, COUNT(*) as jumlah')
            ->groupBy('diagnosa')
            ->orderByDesc('jumlah')
            ->take(20)
            ->get();

        // ── Antrian hari ini yang belum punya rekam medis (untuk modal "Tambah") ──
        $antrianHariIni = PendaftaranOnline::with('pasien')
            ->where('dokter_id', $dokter->id)
            ->whereDate('tanggal_daftar', now()->toDateString())
            ->whereDoesntHave('rekamMedis')
            ->whereNotIn('status_pendaftaran', ['dibatalkan'])
            ->orderBy('nomor_antrian')
            ->get();

        return view('dokter.rekam-medis.index', [
            'dokter'            => $dokter,
            'rekamMedis'        => $rekamMedis,
            'totalRekamMedis'   => $totalRekamMedis,
            'bulanIni'          => $bulanIni,
            'pasienUnik'        => $pasienUnik,
            'hariIni'           => $hariIni,
            'diagnosaTerbanyak' => $diagnosaTerbanyak,
            'antrianHariIni'    => $antrianHariIni,
        ]);
    }

    public function create($pendaftaranId)
    {
        $dokter      = $this->getDokter();
        $pendaftaran = PendaftaranOnline::with('pasien')->findOrFail($pendaftaranId);

        // Pastikan pendaftaran ini benar milik dokter yang login
        abort_if($pendaftaran->dokter_id !== $dokter->id, 403);

        // Kalau pendaftaran ini sudah punya rekam medis, arahkan ke edit
        if ($pendaftaran->rekamMedis) {
            return redirect()->route('dokter.rekam-medis.index', ['edit' => $pendaftaran->rekamMedis->id]);
        }

        return view('dokter.rekam-medis.create', compact('pendaftaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran_online,id',
            'keluhan'        => 'required|string',
            'diagnosa'       => 'required|string',
            'tindakan'       => 'nullable|string',
            'resep_obat'     => 'nullable|string',
            'catatan_dokter' => 'nullable|string',
        ]);

        $dokter      = $this->getDokter();
        $pendaftaran = PendaftaranOnline::findOrFail($request->pendaftaran_id);

        // Pastikan pendaftaran ini benar milik dokter yang login
        abort_if($pendaftaran->dokter_id !== $dokter->id, 403);

        RekamMedis::create([
            'pasien_id'       => $pendaftaran->pasien_id,
            'dokter_id'       => $dokter->id,
            'pendaftaran_id'  => $pendaftaran->id,
            'tanggal_periksa' => now(),
            'keluhan'         => $request->keluhan,
            'diagnosa'        => $request->diagnosa,
            'tindakan'        => $request->tindakan,
            'resep_obat'      => $request->resep_obat,
            'catatan_dokter'  => $request->catatan_dokter,
        ]);

        $pendaftaran->update(['status_pendaftaran' => 'selesai']);

        return redirect()->route('dokter.rekam-medis.index')->with('success', 'Rekam medis berhasil disimpan.');
    }

    public function edit(RekamMedis $rekamMedis)
    {
        abort_if($rekamMedis->dokter_id !== $this->getDokter()->id, 403);

        // Tidak ada halaman edit terpisah — arahkan ke index dan
        // buka modal edit otomatis lewat parameter ?edit=ID
        return redirect()->route('dokter.rekam-medis.index', ['edit' => $rekamMedis->id]);
    }

    public function update(Request $request, RekamMedis $rekamMedis)
    {
        abort_if($rekamMedis->dokter_id !== $this->getDokter()->id, 403);

        $request->validate([
            'keluhan'        => 'required|string',
            'diagnosa'       => 'required|string',
            'tindakan'       => 'nullable|string',
            'resep_obat'     => 'nullable|string',
            'catatan_dokter' => 'nullable|string',
        ]);

        $rekamMedis->update($request->only(['keluhan', 'diagnosa', 'tindakan', 'resep_obat', 'catatan_dokter']));

        return redirect()->route('dokter.rekam-medis.index')->with('success', 'Rekam medis diperbarui.');
    }

    public function destroy(RekamMedis $rekamMedis)
    {
        abort_if($rekamMedis->dokter_id !== $this->getDokter()->id, 403);

        // Kembalikan status pendaftaran supaya bisa diperiksa ulang jika perlu
        $rekamMedis->pendaftaran?->update(['status_pendaftaran' => 'diperiksa']);
        $rekamMedis->delete();

        return redirect()->route('dokter.rekam-medis.index')->with('success', 'Rekam medis berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use App\Models\Dokter;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PoliController extends Controller
{
    /**
     * Deskripsi singkat per nama poli untuk tampilan kartu.
     * Kalau nama poli tidak ada di daftar ini, dipakai teks generik.
     */
    private const DESKRIPSI = [
        'Poli Umum'                 => 'Pemeriksaan dan pengobatan penyakit umum.',
        'Poli Gigi'                 => 'Pemeriksaan, perawatan, dan konsultasi kesehatan gigi dan mulut.',
        'Poli Anak'                 => 'Layanan kesehatan khusus bayi, anak, dan remaja.',
        'Poli Penyakit Dalam'       => 'Menangani penyakit pada organ dalam orang dewasa.',
        'Poli Saraf'                => 'Menangani gangguan pada sistem saraf pusat dan tepi.',
        'Poli Jantung'              => 'Pemeriksaan, konsultasi, dan pengobatan penyakit jantung.',
        'Poli Paru'                 => 'Menangani penyakit pada sistem pernapasan dan paru-paru.',
        'Poli Kandungan'            => 'Layanan kesehatan ibu hamil, persalinan, dan reproduksi wanita.',
        'Poli Bedah'                => 'Konsultasi dan tindakan pembedahan sesuai indikasi medis.',
        'Poli Mata'                 => 'Pemeriksaan dan pengobatan gangguan kesehatan mata.',
        'Poli THT'                  => 'Menangani penyakit telinga, hidung, dan tenggorokan.',
        'Poli Kulit dan Kelamin'    => 'Pemeriksaan dan pengobatan penyakit kulit serta kelamin.',
        'Poli Ortopedi'             => 'Menangani gangguan tulang, sendi, dan otot.',
        'Poli Urologi'              => 'Pemeriksaan dan pengobatan gangguan saluran kemih dan reproduksi pria.',
        'Poli Psikiatri'            => 'Layanan konsultasi kesehatan jiwa dan gangguan mental.',
        'Poli Gizi'                 => 'Konsultasi pola makan dan terapi gizi sesuai kondisi pasien.',
        'Poli Rehabilitasi Medik'   => 'Pemulihan fungsi tubuh melalui terapi medis.',
        'Poli Anestesi'             => 'Pelayanan anestesi dan manajemen nyeri pasien.',
        'Poli Laboratorium'         => 'Pemeriksaan laboratorium sebagai penunjang diagnosis.',
        'Poli Radiologi'            => 'Pemeriksaan pencitraan seperti rontgen, USG, CT Scan, dan MRI.',
        'Poli Fisioterapi'          => 'Terapi fisik untuk memulihkan fungsi gerak tubuh.',
        'Poli Hemodialisa'          => 'Pelayanan cuci darah bagi pasien dengan gangguan ginjal.',
        'Poli Vaksinasi'            => 'Pelayanan imunisasi dan vaksinasi bagi masyarakat.',
        'Poli MCU'                  => 'Pemeriksaan kesehatan menyeluruh untuk evaluasi kondisi tubuh.',
        'Poli Telemedicine'         => 'Layanan konsultasi kesehatan secara daring dengan dokter.',
    ];

    private function deskripsiPoli(string $namaPoli): string
    {
        return self::DESKRIPSI[$namaPoli] ?? "Pemeriksaan dan pelayanan kesehatan di {$namaPoli}.";
    }

    private function hariIndonesia(Carbon $date): string
    {
        $map = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        return $map[$date->format('l')];
    }

    public function index(Request $request)
    {
        $query = Poli::withCount('dokters');

        if ($request->filled('search')) {
            $query->where('nama_poli', 'like', "%{$request->search}%");
        }

        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('is_active', $request->status === 'aktif');
        }

        $polis = $query->orderBy('nama_poli')->get()->map(function ($poli) {
            $poli->deskripsi = $this->deskripsiPoli($poli->nama_poli);
            return $poli;
        });

        // ── Stat ringkas untuk hero banner ──
        $totalPoli     = Poli::count();
        $dokterAktif   = Dokter::count();
        $jadwalHariIni = Jadwal::where('hari', $this->hariIndonesia(now()))
            ->where('status', 'aktif')
            ->count();

        return view('admin.poli.index', compact('polis', 'totalPoli', 'dokterAktif', 'jadwalHariIni'));
    }

    public function show($id)
    {
        $poli = Poli::withCount('dokters')->findOrFail($id);
        $poli->deskripsi = $this->deskripsiPoli($poli->nama_poli);

        $dokters = Dokter::with(['jadwals', 'user'])->where('poli_id', $poli->id)->orderBy('nama_lengkap')->get();

        return view('admin.poli.show', compact('poli', 'dokters'));
    }

    public function create()
    {
        return view('admin.poli.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_poli'        => 'required|string|max:100|unique:polis,nama_poli',
            'tarif_konsultasi' => 'required|numeric|min:0',
            'is_active'        => 'required|in:0,1',
        ]);

        $validated['is_active'] = $validated['is_active'] === '1';

        Poli::create($validated);

        return redirect()->route('admin.poli.index')
            ->with('success', 'Poli berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $poli = Poli::withCount('dokters')->findOrFail($id);
        $poli->deskripsi = $this->deskripsiPoli($poli->nama_poli);
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(Request $request, $id)
    {
        $poli = Poli::findOrFail($id);

        $validated = $request->validate([
            'nama_poli'        => ['required', 'string', 'max:100', Rule::unique('polis', 'nama_poli')->ignore($poli->id)],
            'tarif_konsultasi' => 'required|numeric|min:0',
            'is_active'        => 'required|in:0,1',
        ]);

        $validated['is_active'] = $validated['is_active'] === '1';

        $poli->update($validated);

        return redirect()->route('admin.poli.index')
            ->with('success', 'Data poli diperbarui.');
    }

    public function destroy($id)
    {
        $poli = Poli::findOrFail($id);

        if ($poli->dokters()->exists()) {
            return redirect()->route('admin.poli.index')
                ->with('error', 'Poli tidak bisa dihapus karena masih punya dokter terdaftar. Pindahkan dokter ke poli lain dulu.');
        }

        $poli->delete();

        return redirect()->route('admin.poli.index')->with('success', 'Poli dihapus.');
    }
}
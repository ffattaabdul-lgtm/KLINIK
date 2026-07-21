<?php
// ============================================================
// app/Http/Controllers/admin/JadwalController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\Dokter;
use Carbon\Carbon;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /**
     * Daftar hari dalam urutan Senin-Minggu, dipakai dropdown filter & form.
     */
    private const HARI_LIST = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    public function index(Request $request)
    {
        $jadwals = Jadwal::with('dokter')
            ->filterDokter($request->dokter_id)
            ->filterHari($request->hari)
            ->filterSearch($request->search)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        $dokters = Dokter::orderBy('nama_lengkap')->get();

        // -------- Stat cards --------
        $stats = [
            'total_jadwal'      => Jadwal::count(),
            'dokter_aktif'      => Dokter::count(),
            'jadwal_hari_ini'   => Jadwal::where('hari', $this->hariIndonesia(now()))->count(),
            'jadwal_minggu_ini' => Jadwal::count(), // jadwal bersifat recurring mingguan
        ];

        // -------- Kalender: tanggal yang dipilih (default hari ini) --------
        $tanggalDipilih = $request->tanggal
            ? Carbon::parse($request->tanggal)
            : now();

        $hariDipilih = $this->hariIndonesia($tanggalDipilih);

        $jadwalHariIni = Jadwal::with('dokter')
            ->where('hari', $hariDipilih)
            ->where('status', 'aktif')
            ->orderBy('jam_mulai')
            ->get();

        // -------- Kalender: bulan yang sedang ditampilkan --------
        $bulanKalender = $request->bulan_kalender
            ? Carbon::parse($request->bulan_kalender . '-01')
            : $tanggalDipilih->copy()->startOfMonth();

        $tanggalBertanda = $this->tanggalDenganJadwal($bulanKalender);

        return view('admin.jadwal.index', compact(
            'jadwals',
            'dokters',
            'stats',
            'jadwalHariIni',
            'tanggalDipilih',
            'bulanKalender',
            'tanggalBertanda'
        ) + ['hariList' => self::HARI_LIST]);
    }

    public function create()
    {
        $dokters = Dokter::orderBy('nama_lengkap')->get();
        $hariList = self::HARI_LIST;
        return view('admin.jadwal.create', compact('dokters', 'hariList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'dokter_id'   => 'required|exists:dokters,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota'       => 'required|integer|min:1',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        Jadwal::create($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal ditambahkan.');
    }

    public function show($id)
    {
        $jadwal = Jadwal::with('dokter')->findOrFail($id);
        return view('admin.jadwal.show', compact('jadwal'));
    }

    public function edit($id)
    {
        $jadwal   = Jadwal::findOrFail($id);
        $dokters  = Dokter::orderBy('nama_lengkap')->get();
        $hariList = self::HARI_LIST;
        return view('admin.jadwal.edit', compact('jadwal', 'dokters', 'hariList'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'dokter_id'   => 'required|exists:dokters,id',
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota'       => 'required|integer|min:1',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        Jadwal::findOrFail($id)->update($validated);
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal diperbarui.');
    }

    public function destroy($id)
    {
        $jadwal = Jadwal::findOrFail($id);

        // Sama seperti di Dokter\JadwalController::destroy() — jadwal_id di
        // pendaftaran_online pakai onDelete('cascade'), dan rekam_medis
        // cascade ke pendaftaran_online juga. Menghapus jadwal yang sudah
        // pernah dipakai untuk pendaftaran akan ikut menghapus riwayat
        // pendaftaran dan rekam medis pasien secara permanen.
        if ($jadwal->pendaftaranOnline()->exists()) {
            return redirect()->route('admin.jadwal.index')
                ->with('error', 'Jadwal ini sudah pernah dipakai untuk pendaftaran pasien, sehingga tidak bisa dihapus (menghapusnya akan ikut menghapus riwayat pendaftaran dan rekam medis pasien secara permanen). Ubah status jadwal ini jadi "Nonaktif" saja kalau sudah tidak dipakai lagi.');
        }

        $jadwal->delete();
        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dihapus.');
    }

    // ---------------------------------------------------------------
    // Helper khusus kalender (jadwal bersifat recurring per-hari,
    // bukan per-tanggal, jadi perlu konversi tanggal -> nama hari)
    // ---------------------------------------------------------------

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

    /**
     * Daftar tanggal (Y-m-d) dalam satu bulan yang punya jadwal aktif,
     * dipakai untuk menandai titik pada kalender.
     */
    private function tanggalDenganJadwal(Carbon $bulan): array
    {
        $hariAktif = Jadwal::where('status', 'aktif')->distinct()->pluck('hari');

        $start = $bulan->copy()->startOfMonth();
        $end   = $bulan->copy()->endOfMonth();

        $marked = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            if ($hariAktif->contains($this->hariIndonesia($d))) {
                $marked[] = $d->format('Y-m-d');
            }
        }

        return $marked;
    }
}
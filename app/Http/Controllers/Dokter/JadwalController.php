<?php
// ============================================================
// app/Http/Controllers/dokter/JadwalController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Jadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    /**
     * Urutan hari Senin-Minggu, dipakai untuk sorting & kalender.
     */
    private const HARI_LIST = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];

    private function getDokter(): Dokter
    {
        return Dokter::where('user_id', Auth::id())->firstOrFail();
    }

    public function index(Request $request)
    {
        $dokter = $this->getDokter();

        // Semua jadwal milik dokter ini (untuk stats & kalender)
        $semuaJadwal = $dokter->jadwals()->get();

        // Query untuk tabel (dengan filter)
        $query = $dokter->jadwals();

        if ($request->filled('hari')) {
            $query->where('hari', $request->hari);
        }

        if ($request->filled('status') && in_array($request->status, ['aktif', 'nonaktif'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('hari', 'like', "%{$search}%")
                    ->orWhere('jam_mulai', 'like', "%{$search}%");
            });
        }

        $hasilFilter = $query->get();

        $urutanHari = array_flip(self::HARI_LIST);
        $sortedJadwal = $hasilFilter
            ->sortBy(fn($j) => [$urutanHari[$j->hari] ?? 99, $j->jam_mulai])
            ->values();

        // Hanya tampilkan baris "Libur" (hari tanpa jadwal sama sekali)
        // kalau tidak sedang memfilter berdasarkan hari/status/pencarian.
        $sedangFilter = $request->filled('hari') || $request->filled('status') || $request->filled('search');

        $rows = collect();
        if (! $sedangFilter) {
            $jadwalPerHari = $semuaJadwal->groupBy('hari');
            foreach (self::HARI_LIST as $hari) {
                if ($jadwalPerHari->has($hari)) {
                    foreach ($jadwalPerHari[$hari]->sortBy('jam_mulai') as $j) {
                        $rows->push($j);
                    }
                } else {
                    $rows->push((object) [
                        'id' => null,
                        'dokter_id' => $dokter->id,
                        'hari' => $hari,
                        'jam_mulai' => null,
                        'jam_selesai' => null,
                        'kuota' => 0,
                        'status' => 'libur',
                    ]);
                }
            }
        } else {
            $rows = $sortedJadwal;
        }

        // Pagination manual (karena datanya campuran koleksi)
        $perPage = 10;
        $page    = (int) $request->get('page', 1);
        $total   = $rows->count();
        $items   = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        $jadwals = new LengthAwarePaginator($items, $total, $perPage, $page, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        // Ringkasan Jadwal (panel kanan)
        $totalAktif     = $semuaJadwal->where('status', 'aktif')->count();
        $totalNonAktif  = $semuaJadwal->where('status', 'nonaktif')->count();
        $hariTerpakai   = $semuaJadwal->pluck('hari')->unique();
        $hariLibur      = collect(self::HARI_LIST)->diff($hariTerpakai)->count();
        $totalKuotaHari = $semuaJadwal->where('status', 'aktif')->sum('kuota');

        // Kalender bulan berjalan (tanda titik di hari yang punya jadwal aktif)
        $bulanKalender = $request->filled('bulan_kalender')
            ? Carbon::parse($request->bulan_kalender . '-01')
            : now()->startOfMonth();

        $hariAktifSet = $semuaJadwal->where('status', 'aktif')->pluck('hari')->unique();
        $tanggalBertanda = $this->tanggalDenganJadwal($bulanKalender, $hariAktifSet);

        return view('dokter.jadwal.index', [
            'dokter'          => $dokter,
            'jadwals'         => $jadwals,
            'hariList'        => self::HARI_LIST,
            'totalAktif'      => $totalAktif,
            'totalNonAktif'   => $totalNonAktif,
            'hariLibur'       => $hariLibur,
            'totalKuotaHari'  => $totalKuotaHari,
            'bulanKalender'   => $bulanKalender,
            'tanggalBertanda' => $tanggalBertanda,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota'       => 'required|integer|min:1|max:50',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $dokter = $this->getDokter();
        Jadwal::create(array_merge($validated, ['dokter_id' => $dokter->id]));

        return redirect()->route('dokter.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        abort_if($jadwal->dokter_id !== $this->getDokter()->id, 403);

        $request->validate([
            'hari'        => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu,Minggu',
            'jam_mulai'   => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota'       => 'required|integer|min:1|max:50',
            'status'      => 'required|in:aktif,nonaktif',
        ]);

        $jadwal->update($request->only(['hari', 'jam_mulai', 'jam_selesai', 'kuota', 'status']));

        return redirect()->route('dokter.jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(Jadwal $jadwal)
    {
        abort_if($jadwal->dokter_id !== $this->getDokter()->id, 403);

        // Migrasi pendaftaran_online.jadwal_id pakai onDelete('cascade'), dan
        // rekam_medis juga cascade ke pendaftaran_online. Artinya menghapus
        // jadwal yang sudah pernah dipakai untuk pendaftaran akan IKUT
        // MENGHAPUS SECARA PERMANEN semua pendaftaran (dan rekam medis
        // pasien yang terkait) yang memakai jadwal ini — termasuk riwayat
        // lama, bukan cuma yang masih aktif. Untuk jadwal yang sudah pernah
        // dipakai, arahkan dokter untuk menonaktifkan saja supaya riwayat
        // pendaftaran & rekam medis pasien tetap aman.
        if ($jadwal->pendaftaranOnline()->exists()) {
            return redirect()->route('dokter.jadwal.index')
                ->with('error', 'Jadwal ini sudah pernah dipakai untuk pendaftaran pasien, sehingga tidak bisa dihapus (menghapusnya akan ikut menghapus riwayat pendaftaran dan rekam medis pasien secara permanen). Ubah status jadwal ini jadi "Nonaktif" saja kalau sudah tidak dipakai lagi.');
        }

        $jadwal->delete();

        return redirect()->route('dokter.jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    /**
     * Daftar tanggal (Y-m-d) dalam satu bulan yang punya jadwal aktif.
     */
    private function tanggalDenganJadwal(Carbon $bulan, $hariAktifSet): array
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

        $start = $bulan->copy()->startOfMonth();
        $end   = $bulan->copy()->endOfMonth();

        $marked = [];
        for ($d = $start->copy(); $d->lte($end); $d->addDay()) {
            $namaHari = $map[$d->format('l')];
            if ($hariAktifSet->contains($namaHari)) {
                $marked[] = $d->format('Y-m-d');
            }
        }

        return $marked;
    }
}
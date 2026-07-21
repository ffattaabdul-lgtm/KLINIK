<?php
// ============================================================
// app/Http/Controllers/user/PendaftaranController.php (updated)
// ============================================================
namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Jadwal;
use App\Models\PendaftaranOnline;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PendaftaranController extends Controller
{
    private function getPasien()
    {
        return Pasien::where('user_id', Auth::id())->first();
    }

    private function missingPasienRedirect()
    {
        return redirect()->route('user.pendaftaran.profil-pasien')
            ->with('error', 'Lengkapi data pasien terlebih dahulu sebelum melakukan pendaftaran online.');
    }

    public function completeProfile()
    {
        $pasien = $this->getPasien();

        if ($pasien) {
            return redirect()->route('user.pendaftaran.create');
        }

        return view('user.pendaftaran.profil-pasien', [
            'user' => Auth::user(),
        ]);
    }

    public function storeProfile(Request $request)
    {
        if ($this->getPasien()) {
            return redirect()->route('user.pendaftaran.create');
        }

        $validated = $request->validate([
            'nik'           => 'required|numeric|digits:16|unique:pasiens,nik',
            'nama_lengkap'  => 'required|string|max:255',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp'         => 'required|regex:/^[0-9]{10,15}$/',
            'alamat'        => 'required|string|max:1000',
        ]);

        $validated['user_id'] = Auth::id();

        Pasien::create($validated);

        return redirect()->route('user.pendaftaran.create')
            ->with('success', 'Data pasien berhasil dilengkapi. Silakan lanjutkan pendaftaran online.');
    }

    public function index()
    {
        $pasien = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $pendaftarans = PendaftaranOnline::with(['dokter.user', 'jadwal'])
            ->where('pasien_id', $pasien->id)
            ->orderByDesc('tanggal_daftar')
            ->paginate(10);

        return view('user.pendaftaran.index', compact('pendaftarans'));
    }

    /**
     * Tampilkan form wizard pendaftaran
     */
    public function create()
    {
        $pasien = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        return view('user.pendaftaran.create', compact('pasien'));
    }

    /**
     * API: Get daftar Poli aktif (dari tabel polis, sudah termasuk tarif)
     */
    public function getPoli()
    {
        $polis = \App\Models\Poli::aktif()
            ->orderBy('nama_poli')
            ->get(['id', 'nama_poli', 'tarif_konsultasi']);

        return response()->json($polis);
    }

    /**
     * API: Get Dokter by Poli (poli_id)
     */
    public function getDokterByPoli(Request $request)
    {
        $poliId = $request->query('poli_id') ?? $request->query('poli');

        if (!$poliId) {
            return response()->json([], 400);
        }

        $dokters = Dokter::with('poli')
            ->where('poli_id', $poliId)
            ->whereHas('poli', fn($q) => $q->where('is_active', true))
            ->select('id', 'nama_lengkap', 'poli_id')
            ->orderBy('nama_lengkap')
            ->get()
            ->map(fn($d) => [
                'id'               => $d->id,
                'nama_lengkap'     => $d->nama_lengkap,
                'spesialisasi'     => $d->spesialisasi,
                'tarif_konsultasi' => $d->tarif_konsultasi,
            ]);

        return response()->json($dokters);
    }

    /**
     * API: Get Jadwal by Dokter
     */
    public function getJadwalByDokter(Request $request)
    {
        $dokter_id = $request->query('dokter_id');

        if (!$dokter_id) {
            return response()->json([], 400);
        }

        $tanggalDaftar = $request->query('tanggal_daftar')
            ? Carbon::parse($request->query('tanggal_daftar'))->startOfDay()
            : null;
        $now = Carbon::now();
        $hariIni = $this->namaHariIndonesia($now);
        $hariTanggal = $tanggalDaftar ? $this->namaHariIndonesia($tanggalDaftar) : null;

        $jadwals = Jadwal::where('dokter_id', $dokter_id)
            ->select('id', 'hari', 'jam_mulai', 'jam_selesai', 'kuota')
            ->orderBy('hari')
            ->get()
            ->filter(function ($jadwal) use ($tanggalDaftar, $hariTanggal, $hariIni, $now) {
                if ($tanggalDaftar && $jadwal->hari !== $hariTanggal) {
                    return false;
                }

                $tanggalCekHariIni = $tanggalDaftar
                    ? $tanggalDaftar->isSameDay($now)
                    : $jadwal->hari === $hariIni;

                if (! $tanggalCekHariIni) {
                    return true;
                }

                return Carbon::parse($jadwal->jam_selesai)->greaterThan($now);
            })
            ->map(function ($jadwal) use ($tanggalDaftar) {
                $tanggalKuota = $tanggalDaftar ?: $this->tanggalPraktikBerikutnya($jadwal->hari);
                $terisi = PendaftaranOnline::where('jadwal_id', $jadwal->id)
                    ->whereDate('tanggal_daftar', $tanggalKuota)
                    ->where('status_pendaftaran', '!=', 'dibatalkan')
                    ->count();

                return [
                    'id' => $jadwal->id,
                    'hari' => $jadwal->hari,
                    'jam_mulai' => Carbon::parse($jadwal->jam_mulai)->format('H:i'),
                    'jam_selesai' => Carbon::parse($jadwal->jam_selesai)->format('H:i'),
                    'kuota' => (int) $jadwal->kuota,
                    'terisi' => $terisi,
                    'status' => $terisi >= $jadwal->kuota ? 'penuh' : 'tersedia',
                ];
            })
            ->values();

        return response()->json($jadwals);
    }

    /**
     * Simpan pendaftaran dari wizard
     */
    public function store(Request $request)
    {
        $request->validate([
            'dokter_id'         => 'required|exists:dokters,id',
            'jadwal_id'         => 'required|exists:jadwals,id',
            'tanggal_daftar'    => 'required|date|after_or_equal:today',
            'keluhan_awal'      => 'required|string|max:1000',
            'metode_pembayaran' => 'required|in:transfer,tunai,qris',
            'bukti_pembayaran'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pasien = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $cek = PendaftaranOnline::where('pasien_id', $pasien->id)
            ->where('dokter_id', $request->dokter_id)
            ->where('jadwal_id', $request->jadwal_id)
            ->whereDate('tanggal_daftar', $request->tanggal_daftar)
            ->exists();

        if ($cek) {
            return back()
                ->withInput()
                ->with('error', 'Anda sudah melakukan pendaftaran pada jadwal tersebut.');
        }

        // Ambil tarif dari data dokter (relasi ke poli) — TIDAK dari input
        // form/client, supaya biaya tidak bisa dimanipulasi lewat request.
        $dokter = Dokter::with('poli')->findOrFail($request->dokter_id);

        // Poli dokter ini harus aktif — mencegah pendaftaran ke poli yang
        // sudah dinonaktifkan admin (jaga-jaga kalau ada yang manipulasi
        // request API langsung, bukan lewat wizard di halaman).
        if (! $dokter->poli || ! $dokter->poli->is_active) {
            return back()->withInput()
                ->with('error', 'Poli untuk dokter ini sedang tidak aktif. Silakan pilih dokter/poli lain.');
        }

        // Pastikan jadwal yang dipilih memang milik dokter yang dipilih
        // (mencegah kombinasi dokter_id + jadwal_id yang tidak nyambung
        // kalau request API dimanipulasi dari luar wizard).
        $jadwalValid = Jadwal::where('id', $request->jadwal_id)
            ->where('dokter_id', $request->dokter_id)
            ->exists();

        if (! $jadwalValid) {
            return back()->withInput()
                ->with('error', 'Jadwal yang dipilih tidak sesuai dengan dokter. Silakan ulangi pendaftaran.');
        }

        $jadwal = Jadwal::findOrFail($request->jadwal_id);
        $tanggalDaftar = Carbon::parse($request->tanggal_daftar)->startOfDay();

        if ($jadwal->hari !== $this->namaHariIndonesia($tanggalDaftar)) {
            return back()->withInput()
                ->with('error', 'Tanggal kunjungan tidak sesuai dengan hari praktik dokter.');
        }

        if ($tanggalDaftar->isToday() && Carbon::parse($jadwal->jam_selesai)->lessThanOrEqualTo(now())) {
            return back()->withInput()
                ->with('error', 'Jam praktik untuk jadwal ini sudah berakhir hari ini.');
        }

        $total = PendaftaranOnline::where('jadwal_id', $jadwal->id)
            ->whereDate('tanggal_daftar', $request->tanggal_daftar)
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->count();

        if ($total >= $jadwal->kuota) {
            return back()
                ->withInput()
                ->with('error', 'Kuota jadwal sudah penuh.');
        }

        // Siapkan data
        $data = [
            'pasien_id'         => $pasien->id,
            'dokter_id'         => $request->dokter_id,
            'jadwal_id'         => $request->jadwal_id,
            'tanggal_daftar'    => $request->tanggal_daftar,
            'keluhan_awal'      => $request->keluhan_awal,
            'metode_pembayaran' => $request->metode_pembayaran,
            'biaya'             => $dokter->tarif_konsultasi,
            'status_pembayaran' => 'menunggu',
            'status_pendaftaran' => 'menunggu',
        ];

        // Upload bukti pembayaran jika ada
        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
            $data['bukti_pembayaran'] = $path;
        }

        $pendaftaran = PendaftaranOnline::create($data);

        return redirect()->route('user.pendaftaran.show', $pendaftaran->id)
            ->with('success', 'Pendaftaran berhasil. Menunggu verifikasi admin.');
    }

    public function show($id)
    {
        $pasien      = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $pendaftaran = PendaftaranOnline::with(['pasien', 'dokter', 'jadwal', 'rekamMedis'])
            ->where('pasien_id', $pasien->id)
            ->findOrFail($id);
        return view('user.pendaftaran.show', compact('pendaftaran'));
    }

    /**
     * Upload bukti pembayaran (terpisah, untuk jika user belum upload di wizard)
     */
    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $pasien      = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $pendaftaran = PendaftaranOnline::where('pasien_id', $pasien->id)->findOrFail($id);

        if ($pendaftaran->bukti_pembayaran) {
            Storage::disk('public')->delete($pendaftaran->bukti_pembayaran);
        }

        $path = $request->file('bukti_pembayaran')->store('bukti-pembayaran', 'public');
        $pendaftaran->update(['bukti_pembayaran' => $path]);

        return redirect()->route('user.pendaftaran.show', $id)
            ->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
    }

    public function status()
    {
        $pasien       = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $pendaftarans = PendaftaranOnline::with(['dokter.user', 'jadwal'])
            ->where('pasien_id', $pasien->id)
            ->latest()->get();
        return view('user.pendaftaran.status', compact('pendaftarans'));
    }

    public function pembayaran()
    {
        $pasien = $this->getPasien();
        if (!$pasien) {
            return $this->missingPasienRedirect();
        }

        $pendaftarans = PendaftaranOnline::with(['dokter.user', 'jadwal'])
            ->where('pasien_id', $pasien->id)
            ->orderByDesc('tanggal_daftar')
            ->paginate(10);

        return view('user.pendaftaran.pembayaran', compact('pendaftarans'));
    }

    private function namaHariIndonesia(Carbon $date): string
    {
        return [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ][$date->englishDayOfWeek];
    }

    private function tanggalPraktikBerikutnya(string $hari): Carbon
    {
        $hariMap = [
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu',
            'Sunday' => 'Minggu',
        ];

        if ($hari === $this->namaHariIndonesia(now())) {
            return now()->startOfDay();
        }

        return now()->next(array_search($hari, $hariMap, true))->startOfDay();
    }
}
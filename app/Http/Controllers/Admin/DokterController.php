<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class DokterController extends Controller
{
    public function index(Request $request)
    {
        $query = Dokter::with(['user', 'jadwals', 'poli']);

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_lengkap', 'like', "%$search%")
                    ->orWhere('no_hp', 'like', "%$search%")
                    ->orWhere('sip', 'like', "%$search%")
                    ->orWhereHas('poli', fn($p) => $p->where('nama_poli', 'like', "%$search%"))
                    ->orWhereHas('user', fn($u) => $u->where('email', 'like', "%$search%"));
            });
        }

        // Filter poli (dulu: filter spesialisasi)
        if ($request->filled('spesialisasi')) {
            $query->where('poli_id', $request->spesialisasi);
        }

        $dokters = $query->orderBy('nama_lengkap')->paginate(10)->withQueryString();

        // Stat cards — tanpa is_active karena kolom tidak ada
        $totalDokter       = Dokter::count();
        $dokterAktif       = $totalDokter; // semua dianggap aktif
        $dokterNonAktif    = 0;
        $totalSpesialisasi = Dokter::distinct('poli_id')->count('poli_id');

        // Dropdown poli untuk filter
        $spesialisasiList = \App\Models\Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.index', compact(
            'dokters',
            'totalDokter',
            'dokterAktif',
            'dokterNonAktif',
            'totalSpesialisasi',
            'spesialisasiList'
        ));
    }

    public function create()
    {
        $polis = \App\Models\Poli::aktif()->orderBy('nama_poli')->get();
        return view('admin.dokter.create', compact('polis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'sip'          => 'required|string|unique:dokters',
            'poli_id'      => 'required|exists:polis,id',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:8',
            'no_hp'        => 'required|string',
        ]);

        $user = User::create([
            'name'              => $request->nama_lengkap,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => 'dokter',
            'email_verified_at' => now(),
        ]);

        Dokter::create([
            'user_id'      => $user->id,
            'sip'          => $request->sip,
            'nama_lengkap' => $request->nama_lengkap,
            'poli_id'      => $request->poli_id,
            'no_hp'        => $request->no_hp,
            'alamat'       => $request->alamat,
        ]);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Dokter berhasil ditambahkan.');
    }

    public function show($id)
    {
        $dokter = Dokter::with(['user', 'jadwals', 'rekamMedis', 'poli'])->findOrFail($id);
        return view('admin.dokter.show', compact('dokter'));
    }

    public function edit($id)
    {
        $dokter = Dokter::with('user')->findOrFail($id);
        $polis  = \App\Models\Poli::aktif()->orderBy('nama_poli')->get();
        return view('admin.dokter.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'sip'          => 'required|string|unique:dokters,sip,' . $id,
            'poli_id'      => 'required|exists:polis,id',
            'no_hp'        => 'required|string',
        ]);

        $dokter = Dokter::findOrFail($id);
        $dokter->update($request->only(['nama_lengkap', 'sip', 'poli_id', 'no_hp', 'alamat']));
        $dokter->user->update(['name' => $request->nama_lengkap]);

        return redirect()->route('admin.dokter.index')
            ->with('success', 'Data dokter diperbarui.');
    }

    public function destroy($id)
    {
        $dokter = Dokter::findOrFail($id);

        // Menghapus User dokter ini akan cascade menghapus baris `dokters`,
        // yang cascade lagi ke `jadwals` -> `pendaftaran_online` -> `rekam_medis`.
        // Kalau dokter ini sudah pernah menangani pasien, hard-delete akan
        // menghapus SELURUH rekam medis semua pasien yang pernah ditangani
        // dokter ini secara permanen. Untuk kasus itu, arahkan admin
        // menonaktifkan akun dokter (bukan menghapus) lewat menu Kelola User,
        // supaya riwayat medis pasien tetap tersimpan.
        $punyaRiwayat = $dokter->pendaftaranOnline()->exists() || $dokter->rekamMedis()->exists();

        if ($punyaRiwayat) {
            return redirect()->route('admin.dokter.index')
                ->with('error', 'Dokter ini sudah punya riwayat pendaftaran/rekam medis pasien, sehingga tidak bisa dihapus (akan ikut menghapus seluruh rekam medis pasien terkait secara permanen). Nonaktifkan saja akunnya lewat menu Kelola User.');
        }

        $dokter->user->delete(); // cascade hapus dokter juga (aman, belum ada riwayat)
        return redirect()->route('admin.dokter.index')
            ->with('success', 'Dokter dihapus.');
    }
}
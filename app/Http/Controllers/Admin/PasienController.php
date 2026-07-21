<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $query = Pasien::with(['user', 'pendaftaranOnline']);

        // Search
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nama_lengkap', 'like', "%$s%")
                    ->orWhere('nik', 'like', "%$s%")
                    ->orWhere('no_hp', 'like', "%$s%");
            });
        }

        // Filter jenis kelamin
        if ($request->filled('jenis_kelamin')) {
            $query->where('jenis_kelamin', $request->jenis_kelamin);
        }

        // Filter status aktif/non-aktif
        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->whereHas(
                    'pendaftaranOnline',
                    fn($q) =>
                    $q->whereIn('status_pendaftaran', ['menunggu', 'diperiksa', 'selesai'])
                );
            } else {
                $query->whereDoesntHave(
                    'pendaftaranOnline',
                    fn($q) =>
                    $q->whereIn('status_pendaftaran', ['menunggu', 'diperiksa', 'selesai'])
                );
            }
        }

        // Sorting
        $sort = $request->get('sort', 'created_at');
        $dir  = $request->get('dir', 'desc');
        $allowed = ['nama_lengkap', 'nik', 'tanggal_lahir', 'jenis_kelamin', 'alamat', 'created_at'];
        if (in_array($sort, $allowed)) {
            $query->orderBy($sort, $dir === 'asc' ? 'asc' : 'desc');
        }

        $pasiens = $query->paginate(10)->withQueryString();

        return view('admin.pasien.index', compact('pasiens'));
    }

    public function create()
    {
        return view('admin.pasien.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nik'           => 'required|string|size:16|unique:pasiens',
            'tempat_lahir'  => 'nullable|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|min:8',
        ]);

        $user = User::create([
            'name'              => $request->nama_lengkap,
            'email'             => $request->email,
            'password'          => Hash::make($request->password),
            'role'              => 'pasien',
            'email_verified_at' => now(),
        ]);

        Pasien::create([
            'user_id'       => $user->id,
            'nik'           => $request->nik,
            'nama_lengkap'  => $request->nama_lengkap,
            'tempat_lahir'  => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
        ]);

        return redirect()->route('admin.pasien.index')
            ->with('success', 'Pasien berhasil ditambahkan.');
    }

    public function show($id)
    {
        $pasien = Pasien::with(['user', 'pendaftaranOnline.dokter', 'rekamMedis.dokter'])
            ->findOrFail($id);
        return view('admin.pasien.show', compact('pasien'));
    }

    public function edit($id)
    {
        $pasien = Pasien::with('user')->findOrFail($id);
        return view('admin.pasien.edit', compact('pasien'));
    }

    public function update(Request $request, $id)
    {
        $pasien = Pasien::findOrFail($id);

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nik'           => 'required|string|size:16|unique:pasiens,nik,' . $pasien->id,
            'tempat_lahir'  => 'nullable|string',
            'tanggal_lahir' => 'required|date',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
        ]);

        $pasien->update($request->only([
            'nik',
            'nama_lengkap',
            'tempat_lahir',
            'tanggal_lahir',
            'jenis_kelamin',
            'no_hp',
            'alamat',
        ]));

        $pasien->user->update(['name' => $request->nama_lengkap]);

        return redirect()->route('admin.pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);

        // Sama seperti pada Dokter — menghapus User pasien ini cascade
        // menghapus baris `pasiens`, yang cascade lagi ke `pendaftaran_online`
        // dan `rekam_medis`. Kalau pasien ini sudah punya riwayat pendaftaran/
        // rekam medis, hard-delete akan menghapusnya secara permanen.
        // Arahkan admin menonaktifkan akun (lewat menu Kelola User) kalau
        // tujuannya cuma supaya pasien tidak bisa login lagi, bukan benar-
        // benar menghapus riwayat medisnya.
        $punyaRiwayat = $pasien->pendaftaranOnline()->exists() || $pasien->rekamMedis()->exists();

        if ($punyaRiwayat) {
            return redirect()->route('admin.pasien.index')
                ->with('error', 'Pasien ini sudah punya riwayat pendaftaran/rekam medis, sehingga tidak bisa dihapus (akan ikut menghapus riwayat rekam medisnya secara permanen). Nonaktifkan saja akunnya lewat menu Kelola User.');
        }

        $pasien->user->delete(); // cascade hapus pasien juga (aman, belum ada riwayat)
        return redirect()->route('admin.pasien.index')
            ->with('success', 'Pasien berhasil dihapus.');
    }
}
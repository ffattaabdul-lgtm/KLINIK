<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{

    public function index()
    {
        $user   = Auth::user();
        $pasien = Pasien::where('user_id', $user->id)->first();

        return view('user.profil.index', compact('user', 'pasien'));
    }

    public function update(Request $request)
    {
        $user   = Auth::user();
        $pasien = Pasien::where('user_id', $user->id)->first();

        $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp'         => 'required|string|max:20',
            'jenis_kelamin' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat'        => 'required|string',
            'nik'           => 'nullable|string|max:20',
            'tempat_lahir'  => 'nullable|string|max:100',
        ]);

        $user->update([
            'name'          => $request->name,
            'email'         => $request->email,
            'no_hp'         => $request->no_hp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
            'alamat'        => $request->alamat,
        ]);

        if ($pasien) {
            // Kolom `pasiens.jenis_kelamin` adalah enum('L','P'), berbeda dari
            // `users.jenis_kelamin` yang enum('Laki-laki','Perempuan'). Perlu
            // dikonversi dulu supaya tidak kena "Data truncated for column".
            $jenisKelaminPasien = match ($request->jenis_kelamin) {
                'Laki-laki' => 'L',
                'Perempuan' => 'P',
                default     => $pasien->jenis_kelamin,
            };

            $pasien->update([
                'nama_lengkap'  => $request->name,
                'no_hp'         => $request->no_hp,
                'jenis_kelamin' => $jenisKelaminPasien,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat'        => $request->alamat,
                'nik'           => $request->nik,
                'tempat_lahir'  => $request->tempat_lahir,
            ]);
        }

        return redirect()->route('user.profil.index')->with('success', 'Profil berhasil diperbarui.');
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'max:2048'],
        ]);

        $user = Auth::user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete('profil/' . $user->foto_profil);
        }

        $path = $request->file('foto')->store('profil', 'public');
        $user->update(['foto_profil' => basename($path)]);

        return redirect()->route('user.profil.index')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
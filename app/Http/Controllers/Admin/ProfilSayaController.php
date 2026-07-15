<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilSayaController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $aktivitas = $user->activityLogs()->take(4)->get();

        return view('admin.profil.index', compact('user', 'aktivitas'));
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            // 'role' sengaja TIDAK divalidasi/diupdate di sini.
            // Form ini untuk edit profil diri sendiri, bukan untuk ubah hak akses.
            // Perubahan role hanya boleh lewat Admin\UserController (kelola user lain).
            'no_hp' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
        ]);

        $user->update($validated);

        ActivityLog::create([
            'user_id' => $user->id,
            'aktivitas' => 'Memperbarui data profil',
            'deskripsi' => 'Data profil berhasil diperbarui',
            'icon' => 'fa-user-pen',
            'warna' => 'blue',
        ]);

        return back()->with('status', 'profil-updated');
    }

    public function updateFoto(Request $request)
    {
        $request->validate([
            'foto' => ['required', 'image', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete('profil/' . $user->foto_profil);
        }

        $path = $request->file('foto')->store('profil', 'public');
        $user->update(['foto_profil' => basename($path)]);

        ActivityLog::create([
            'user_id' => $user->id,
            'aktivitas' => 'Mengubah foto profil',
            'deskripsi' => 'Foto profil berhasil diperbarui',
            'icon' => 'fa-image',
            'warna' => 'green',
        ]);

        return back()->with('status', 'foto-updated');
    }

    public function updatePreferensi(Request $request)
    {
        $validated = $request->validate([
            'tema' => ['required', 'in:Terang,Gelap'],
            'notif_email' => ['required', 'boolean'],
        ]);

        $request->user()->update($validated);

        return back()->with('status', 'preferensi-updated');
    }
}

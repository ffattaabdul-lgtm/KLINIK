<?php
// ============================================================
// app/Http/Controllers/dokter/ProfilController.php
// ============================================================
namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    private function getDokter(): Dokter
    {
        return Dokter::where('user_id', Auth::id())->firstOrFail();
    }

    public function index()
    {
        $dokter = $this->getDokter();

        $jadwal = $dokter->jadwals()
            ->orderByRaw("FIELD(hari, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu')")
            ->orderBy('jam_mulai')
            ->get();

        return view('dokter.profil.index', compact('dokter', 'jadwal'));
    }

    public function update(Request $request)
    {
        $dokter = $this->getDokter();
        $user   = Auth::user();

        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_hp'        => 'required|string|max:20',
            'alamat'       => 'required|string',
            'email'        => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
        ]);

        $dokter->update($request->only(['nama_lengkap', 'no_hp', 'alamat']));
        $user->update(['email' => $request->email, 'name' => $request->nama_lengkap]);

        return redirect()->route('dokter.profil.index')->with('success', 'Profil berhasil diperbarui.');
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

        return redirect()->route('dokter.profil.index')->with('success', 'Foto profil berhasil diperbarui.');
    }
}
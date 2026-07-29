<?php
// ============================================================
// app/Http/Controllers/Dokter/ProfilController.php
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
            'nama_lengkap'         => 'required|string|max:255',
            'no_hp'                => 'required|string|max:20',
            'alamat'               => 'required|string',
            'email'                => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'jenis_kelamin'        => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'tanggal_lahir'        => ['nullable', 'date'],

            'tempat_lahir'         => 'nullable|string|max:100',
            'agama'                => 'nullable|string|max:30',
            'str'                  => 'nullable|string|max:50',
            'tanggal_str_berlaku'  => 'nullable|date',
            'tanggal_str_berakhir' => 'nullable|date|after_or_equal:tanggal_str_berlaku',
            'pengalaman_kerja'     => 'nullable|integer|min:0|max:80',
            'status_kepegawaian'   => ['nullable', Rule::in(['Tetap', 'Kontrak', 'Paruh Waktu', 'Magang'])],
            'tentang_saya'         => 'nullable|string|max:1000',
        ]);

        $dokter->update($request->only([
            'nama_lengkap',
            'no_hp',
            'alamat',
            'tempat_lahir',
            'agama',
            'str',
            'tanggal_str_berlaku',
            'tanggal_str_berakhir',
            'pengalaman_kerja',
            'status_kepegawaian',
            'tentang_saya',
        ]));

        $user->update([
            'email'         => $request->email,
            'name'          => $request->nama_lengkap,
            'jenis_kelamin' => $request->jenis_kelamin,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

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

    /**
     * Upload/ganti dokumen legalitas (STR, SIP, KTP, Ijazah).
     * File disimpan di storage/app/public/dokumen-dokter dan nama filenya
     * disimpan di kolom {jenis}_file pada tabel dokters.
     */
    public function updateDokumen(Request $request)
    {
        $request->validate([
            'jenis' => ['required', Rule::in(['str', 'sip', 'ktp', 'ijazah'])],
            'file'  => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $dokter = $this->getDokter();
        $jenis  = $request->jenis;
        $kolom  = $jenis . '_file';

        if ($dokter->{$kolom}) {
            Storage::disk('public')->delete('dokumen-dokter/' . $dokter->{$kolom});
        }

        $path = $request->file('file')->store('dokumen-dokter', 'public');
        $dokter->update([$kolom => basename($path)]);

        return redirect()->route('dokter.profil.index')->with('success', ucfirst($jenis) . ' berhasil diunggah.');
    }
}
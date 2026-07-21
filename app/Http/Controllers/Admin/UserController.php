<?php
// ============================================================
// app/Http/Controllers/admin/UserController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Kelola User — daftar semua akun (admin, dokter, pasien).
     */
    public function index(Request $request)
    {
        $query = User::query()
            ->filterSearch($request->search)
            ->filterRole($request->role)
            ->filterStatus($request->status)
            ->filterVerifikasi($request->verifikasi);

        // Sorting kolom (opsional, dipakai header tabel)
        $sort = $request->get('sort', 'created_at');
        $dir  = $request->get('dir', 'desc') === 'asc' ? 'asc' : 'desc';
        if (in_array($sort, ['name', 'email', 'role', 'created_at', 'last_login_at'])) {
            $query->orderBy($sort, $dir);
        } else {
            $query->latest();
        }

        $users = $query->paginate(10)->withQueryString();

        // ── Statistik kartu ringkasan ──
        $totalUser    = User::count();
        $userAktif    = User::where('is_active', true)->count();
        $userNonAktif = User::where('is_active', false)->count();
        $totalAdmin   = User::where('role', 'admin')->count();
        $totalPasien  = User::where('role', 'pasien')->count();

        return view('admin.user.index', compact(
            'users',
            'totalUser',
            'userAktif',
            'userNonAktif',
            'totalAdmin',
            'totalPasien'
        ));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|max:255',
            'email'     => 'required|email|max:255|unique:users,email',
            'password'  => 'required|string|min:8|confirmed',
            'role'      => 'required|in:admin,dokter,pasien',
            'no_hp'     => 'nullable|string|max:20',
            'is_active' => 'nullable|boolean',
        ]);

        User::create([
            'name'              => $validated['name'],
            'email'             => $validated['email'],
            'password'          => Hash::make($validated['password']),
            'role'              => $validated['role'],
            'no_hp'             => $validated['no_hp'] ?? null,
            'is_active'         => $request->boolean('is_active', true),
            'email_verified_at' => now(),
        ]);

        return redirect()->route('admin.user.index')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|string|min:8|confirmed',
            'role'     => 'required|in:admin,dokter,pasien',
            'no_hp'    => 'nullable|string|max:20',
        ]);

        $user->fill([
            'name'      => $validated['name'],
            'email'     => $validated['email'],
            'role'      => $validated['role'],
            'no_hp'     => $validated['no_hp'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('admin.user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    /**
     * Aktifkan / non-aktifkan akun secara cepat lewat toggle di tabel.
     */
    public function toggleStatus($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun sendiri.');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('success', 'Status user berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        // Ini jalur "Kelola User" yang generik — bisa menghapus user dengan
        // role apa pun langsung, termasuk dokter/pasien, dan akan memicu
        // cascade yang sama seperti di DokterController/PasienController
        // (User -> Dokter/Pasien -> Jadwal/PendaftaranOnline -> RekamMedis).
        // Pasang proteksi yang sama di sini supaya tidak ada jalan pintas
        // yang melewati pengecekan riwayat rekam medis.
        if ($user->role === 'dokter') {
            $dokter = \App\Models\Dokter::where('user_id', $user->id)->first();
            if ($dokter && ($dokter->pendaftaranOnline()->exists() || $dokter->rekamMedis()->exists())) {
                return back()->with('error', 'User ini (dokter) sudah punya riwayat pendaftaran/rekam medis pasien, sehingga tidak bisa dihapus (akan ikut menghapus rekam medis pasien secara permanen). Nonaktifkan saja akunnya lewat toggle status.');
            }
        }

        if ($user->role === 'pasien') {
            $pasien = \App\Models\Pasien::where('user_id', $user->id)->first();
            if ($pasien && ($pasien->pendaftaranOnline()->exists() || $pasien->rekamMedis()->exists())) {
                return back()->with('error', 'User ini (pasien) sudah punya riwayat pendaftaran/rekam medis, sehingga tidak bisa dihapus (akan ikut menghapus riwayat rekam medisnya secara permanen). Nonaktifkan saja akunnya lewat toggle status.');
            }
        }

        $user->delete();

        return redirect()->route('admin.user.index')->with('success', 'User berhasil dihapus.');
    }
}
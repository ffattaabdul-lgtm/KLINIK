<?php
// ============================================================
// app/Http/Controllers/admin/RoleController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\User;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $users = User::select('id', 'name', 'email', 'role')->get();
        return view('admin.role.index', compact('users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,dokter,pasien']);

        $user = User::findOrFail($id);

        // Jangan biarkan admin mengubah role akun sendiri lewat sini —
        // bisa membuat admin kehilangan akses ke panel admin sendiri
        // (konsisten dengan proteksi yang sama di UserController).
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        // Role 'dokter' butuh data wajib (SIP, poli, no HP) yang tidak
        // dikumpulkan form ini. Kalau dipaksa ganti ke 'dokter' di sini
        // tanpa baris `dokters` yang sesuai, user akan mendapat error 500
        // (ModelNotFoundException) begitu masuk ke area dashboard dokter.
        // Arahkan admin ke menu "Tambah Dokter" yang memang membuat
        // User + Dokter sekaligus dengan data lengkap.
        if ($request->role === 'dokter' && ! Dokter::where('user_id', $user->id)->exists()) {
            return back()->with(
                'error',
                'User ini belum punya data dokter (SIP, poli, dsb). Gunakan menu "Tambah Dokter" untuk membuat akun dokter baru, bukan mengubah role di sini.'
            );
        }

        $user->update(['role' => $request->role]);

        return redirect()->route('admin.role.index')->with('success', 'Role user diperbarui.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak dapat mengubah role akun sendiri.');
        }

        // Tidak hapus user, hanya reset ke pasien
        $user->update(['role' => 'pasien']);
        return redirect()->route('admin.role.index')->with('success', 'Role direset ke pasien.');
    }
}
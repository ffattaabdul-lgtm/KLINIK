<?php
// ============================================================
// app/Http/Controllers/admin/RoleController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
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
        User::findOrFail($id)->update(['role' => $request->role]);
        return redirect()->route('admin.role.index')->with('success', 'Role user diperbarui.');
    }

    public function destroy($id)
    {
        // Tidak hapus user, hanya reset ke pasien
        User::findOrFail($id)->update(['role' => 'pasien']);
        return redirect()->route('admin.role.index')->with('success', 'Role direset ke pasien.');
    }
}

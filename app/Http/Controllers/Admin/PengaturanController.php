<?php
// ============================================================
// app/Http/Controllers/admin/PengaturanController.php
// ============================================================
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PengaturanController extends Controller
{
    public function index()
    {
        $pengaturan = Pengaturan::first() ?? new Pengaturan();
        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama_klinik'    => 'required|string|max:255',
            'alamat'         => 'required|string',
            'no_telepon'     => 'required|string|max:20',
            'email'          => 'required|email',
            'jam_operasional' => 'nullable|string',
        ]);

        $data = $request->only(['nama_klinik', 'alamat', 'no_telepon', 'email']);

        // Konversi jam_operasional ke JSON jika diisi
        if ($request->filled('jam_operasional')) {
            $data['jam_operasional'] = json_encode([
                'Senin - Sabtu' => $request->jam_senin_sabtu ?? '08:00 - 20:00',
                'Minggu'        => $request->jam_minggu ?? '09:00 - 14:00',
            ]);
        }

        Pengaturan::updateOrCreate(['id' => 1], $data);

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Pengaturan klinik diperbarui.');
    }

    public function uploadLogo(Request $request)
    {
        $request->validate(['logo' => 'required|image|mimes:jpg,jpeg,png|max:2048']);

        $pengaturan = Pengaturan::firstOrCreate(['id' => 1]);

        // Hapus logo lama
        if ($pengaturan->logo) {
            Storage::disk('public')->delete($pengaturan->logo);
        }

        $path = $request->file('logo')->store('logo', 'public');
        $pengaturan->update(['logo' => $path]);

        return redirect()->route('admin.pengaturan.index')
            ->with('success', 'Logo klinik berhasil diperbarui.');
    }
}

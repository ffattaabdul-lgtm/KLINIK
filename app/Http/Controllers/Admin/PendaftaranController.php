<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranOnline;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $query = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal']);

        // ── Search: no pendaftaran, nama pasien, nama dokter ──
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('nomor_antrian', 'like', "%$s%")
                    ->orWhereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%$s%"))
                    ->orWhereHas('pasien.user', fn($u) => $u->where('name', 'like', "%$s%"))
                    ->orWhereHas('dokter', fn($d) => $d->where('nama_lengkap', 'like', "%$s%"));
            });
        }

        // ── Filter status ──
        if ($request->filled('status') && $request->status !== 'semua') {
            if ($request->status === 'dikonfirmasi') {
                $query->whereIn('status_pendaftaran', ['diperiksa', 'selesai']);
            } else {
                $query->where('status_pendaftaran', $request->status);
            }
        }

        // ── Filter rentang tanggal ──
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_daftar', [$request->tanggal_mulai, $request->tanggal_akhir]);
        }

        $pendaftarans = $query->orderByDesc('tanggal_daftar')
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        // ── Stat cards ──
        $totalPendaftaran = PendaftaranOnline::count();
        $menungguKonfirmasi = PendaftaranOnline::where('status_pendaftaran', 'menunggu')->count();
        $dikonfirmasi = PendaftaranOnline::whereIn('status_pendaftaran', ['diperiksa', 'selesai'])->count();
        $dibatalkan = PendaftaranOnline::where('status_pendaftaran', 'dibatalkan')->count();

        // ── Detail panel (jika ?detail=ID di URL) ──
        $selected = null;
        if ($request->filled('detail')) {
            $selected = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal'])
                ->find($request->detail);
        }

        return view('admin.pendaftaran.index', compact(
            'pendaftarans',
            'totalPendaftaran',
            'menungguKonfirmasi',
            'dikonfirmasi',
            'dibatalkan',
            'selected'
        ));
    }

    public function show($id)
    {
        return redirect()->route('admin.pendaftaran.index', ['detail' => $id]);
    }

    /**
     * Ubah status pendaftaran (Konfirmasi / Batalkan / dsb)
     * Dipakai oleh tombol "Ubah Status" dan "Batalkan Pendaftaran"
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status_pendaftaran' => 'required|in:menunggu,diperiksa,selesai,dibatalkan',
            'catatan_admin'      => 'nullable|string',
        ]);

        $pendaftaran = PendaftaranOnline::findOrFail($id);
        $pendaftaran->update([
            'status_pendaftaran' => $request->status_pendaftaran,
            'catatan_admin'      => $request->catatan_admin ?? $pendaftaran->catatan_admin,
        ]);

        return redirect()->back()->with('success', 'Status pendaftaran berhasil diperbarui.');
    }

    /**
     * Reschedule: pindahkan pasien ke jadwal lain dokter yang sama
     */
    public function reschedule(Request $request, $id)
    {
        $request->validate([
            'jadwal_id'      => 'required|exists:jadwals,id',
            'tanggal_daftar' => 'required|date',
        ]);

        $pendaftaran = PendaftaranOnline::findOrFail($id);
        $pendaftaran->update([
            'jadwal_id'      => $request->jadwal_id,
            'tanggal_daftar' => $request->tanggal_daftar,
            'status_pendaftaran' => 'menunggu', // perlu konfirmasi ulang
        ]);

        return redirect()->route('admin.pendaftaran.index')
            ->with('success', 'Jadwal pendaftaran berhasil diubah (reschedule). Menunggu konfirmasi ulang.');
    }

    public function destroy($id)
    {
        PendaftaranOnline::findOrFail($id)->delete();
        return redirect()->route('admin.pendaftaran.index')->with('success', 'Pendaftaran dihapus.');
    }
}

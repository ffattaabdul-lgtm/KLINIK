<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranOnline;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $query = PendaftaranOnline::with(['pasien', 'dokter', 'jadwal'])
            ->whereNotNull('bukti_pembayaran');

        // Search: nama pasien, nomor invoice
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->whereHas('pasien', fn($p) => $p->where('nama_lengkap', 'like', "%$s%"));

                // Cocokkan ID hanya kalau pencarian berupa angka murni, dan
                // pakai exact match (bukan LIKE) — LIKE pada kolom integer
                // bisa memberi hasil tak terduga, mis. cari "1" ikut
                // menampilkan id 10, 21, 100, dst.
                if (ctype_digit($s)) {
                    $q->orWhere('id', (int) $s);
                }
            });
        }

        // Filter status pembayaran
        if ($request->filled('status') && $request->status !== 'semua') {
            $query->where('status_pembayaran', $request->status);
        }

        // Filter metode pembayaran
        if ($request->filled('metode') && $request->metode !== 'semua') {
            $query->where('metode_pembayaran', $request->metode);
        }

        // Filter rentang tanggal
        if ($request->filled('tanggal_mulai') && $request->filled('tanggal_akhir')) {
            $query->whereBetween('tanggal_daftar', [
                $request->tanggal_mulai,
                $request->tanggal_akhir,
            ]);
        }

        $pembayarans = $query->orderByDesc('updated_at')
            ->paginate(10)->withQueryString();

        // Stat cards
        $totalPembayaran   = PendaftaranOnline::whereNotNull('bukti_pembayaran')->count();
        $menungguVerifikasi = PendaftaranOnline::whereNotNull('bukti_pembayaran')
            ->where('status_pembayaran', 'menunggu')->count();
        $terverifikasi     = PendaftaranOnline::where('status_pembayaran', 'lunas')->count();
        $ditolak           = PendaftaranOnline::where('status_pembayaran', 'ditolak')->count();

        // Detail panel
        $selected = null;
        if ($request->filled('detail')) {
            $selected = PendaftaranOnline::with(['pasien.user', 'dokter', 'jadwal'])
                ->find($request->detail);
        }

        return view('admin.pembayaran.index', compact(
            'pembayarans',
            'totalPembayaran',
            'menungguVerifikasi',
            'terverifikasi',
            'ditolak',
            'selected'
        ));
    }

    public function show($id)
    {
        $pembayaran = PendaftaranOnline::with(['pasien', 'dokter', 'jadwal'])
            ->findOrFail($id);
        return view('admin.pembayaran.show', compact('pembayaran'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status_pembayaran' => 'required|in:lunas,ditolak',
            'catatan_admin'     => 'nullable|string',
        ]);

        $pendaftaran = PendaftaranOnline::findOrFail($id);

        $data = [
            'status_pembayaran' => $request->status_pembayaran,
            'catatan_admin'     => $request->catatan_admin,
        ];

        // Nomor antrian otomatis di-generate oleh model event PendaftaranOnline::boot()
        // saat status_pembayaran di-set 'lunas' — tidak perlu ditulis manual di sini lagi.

        // Jangan timpa status_pendaftaran kalau pemeriksaan sudah "selesai"
        // (rekam medis sudah dibuat dokter). Tanpa pengecekan ini, verifikasi
        // ulang yang tidak sengaja (klik ganda / refresh / tombol back
        // browser) bisa memundurkan status pasien yang sudah selesai
        // diperiksa kembali ke "diperiksa" atau bahkan "menunggu".
        if ($pendaftaran->status_pendaftaran !== 'selesai') {
            // Jika pembayaran diverifikasi lunas, otomatis set status pendaftaran ke diperiksa
            if ($request->status_pembayaran === 'lunas') {
                $data['status_pendaftaran'] = 'diperiksa';
            }

            // Jika ditolak, kembalikan status pendaftaran ke menunggu
            if ($request->status_pembayaran === 'ditolak') {
                $data['status_pendaftaran'] = 'menunggu';
            }
        }

        $pendaftaran->update($data);

        return redirect()->back()
            ->with('success', 'Status pembayaran berhasil diperbarui menjadi ' . $request->status_pembayaran . '.');
    }
}
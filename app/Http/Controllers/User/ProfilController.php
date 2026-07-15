<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pasien;
use Illuminate\Support\Facades\Auth;

class ProfilController extends Controller
{
    /**
     * Tampilkan halaman "Profil Saya" milik pasien yang login.
     *
     * Catatan: sebagian data (golongan darah, tinggi/berat badan,
     * alergi, penyakit diderita, obat dikonsumsi, kontak darurat)
     * belum tersedia di tabel `pasiens`. Selama kolomnya belum
     * ditambahkan, field-field tsb ditampilkan sebagai placeholder
     * ("-" / "Tidak ada") di view.
     */
    public function index()
    {
        $user   = Auth::user();
        $pasien = Pasien::where('user_id', $user->id)->first();

        return view('user.profil.index', compact('user', 'pasien'));
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokter extends Model
{
    protected $table = 'dokters';

    protected $fillable = [
        'user_id',
        'poli_id',
        'sip',
        'nama_lengkap',
        'no_hp',
        'alamat',
    ];

    // Relasi ke users (1–1)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke poli (many-1) — sumber kebenaran spesialisasi & tarif
    public function poli()
    {
        return $this->belongsTo(Poli::class, 'poli_id');
    }

    /**
     * Kompatibilitas: dulu 'spesialisasi' adalah kolom string bebas di tabel
     * dokters. Sekarang datanya diambil dari relasi poli, supaya kode/view
     * lama yang masih memanggil $dokter->spesialisasi tidak langsung rusak.
     */
    public function getSpesialisasiAttribute()
    {
        return $this->poli?->nama_poli;
    }

    public function getTarifKonsultasiAttribute()
    {
        return $this->poli?->tarif_konsultasi ?? 0;
    }

    /**
     * Foto profil dokter sebenarnya disimpan di tabel users (kolom
     * foto_profil), karena Dokter hasOne relasi ke User. Accessor ini
     * cuma jembatan supaya view bisa langsung pakai $dokter->foto_profil_url
     * tanpa perlu selalu load relasi user secara eksplisit di view.
     */
    public function getFotoProfilUrlAttribute()
    {
        return $this->user?->foto_profil_url;
    }

    public function getPunyaFotoAttribute(): bool
    {
        return (bool) $this->user?->foto_profil;
    }

    // Relasi ke jadwals (1–banyak)
    public function jadwals()
    {
        return $this->hasMany(Jadwal::class, 'dokter_id');
    }

    // Relasi ke rekam_medis (1–banyak)
    public function rekamMedis()
    {
        return $this->hasMany(RekamMedis::class, 'dokter_id');
    }

    // Relasi ke pendaftaran_online (1–banyak)
    public function pendaftaranOnline()
    {
        return $this->hasMany(PendaftaranOnline::class, 'dokter_id');
    }
}
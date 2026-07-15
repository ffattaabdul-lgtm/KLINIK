<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RekamMedis extends Model
{
    protected $table = 'rekam_medis';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'pendaftaran_id',
        'tanggal_periksa',
        'keluhan',
        'diagnosa',
        'tindakan',
        'resep_obat',
        'catatan_dokter',
    ];

    protected $casts = [
        'tanggal_periksa' => 'datetime',
    ];

    // ── Relasi ──────────────────────────────────────────
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function pendaftaran()
    {
        return $this->belongsTo(PendaftaranOnline::class, 'pendaftaran_id');
    }
}

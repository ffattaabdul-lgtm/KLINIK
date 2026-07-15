<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poli extends Model
{
    protected $table = 'polis';

    protected $fillable = [
        'nama_poli',
        'tarif_konsultasi',
        'is_active',
    ];

    protected $casts = [
        'tarif_konsultasi' => 'decimal:2',
        'is_active'        => 'boolean',
    ];

    // Relasi ke dokters (1-banyak)
    public function dokters()
    {
        return $this->hasMany(Dokter::class, 'poli_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }
}

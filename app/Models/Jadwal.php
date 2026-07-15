<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwals';

    protected $fillable = [
        'dokter_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'status',
    ];

    // Relasi ke dokter (many-1)
    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    // Relasi ke pendaftaran_online (1-banyak)
    public function pendaftaranOnline()
    {
        return $this->hasMany(PendaftaranOnline::class, 'jadwal_id');
    }

    /**
     * Jumlah pasien yang sudah terdaftar pada jadwal ini.
     */
    public function getTerisiAttribute(): int
    {
        return $this->pendaftaranOnline()
            ->where('status_pendaftaran', '!=', 'dibatalkan')
            ->count();
    }

    // ---------- Query Scopes untuk Filter (dipakai di index controller) ----------

    public function scopeFilterDokter(Builder $query, ?string $dokterId): Builder
    {
        return $dokterId ? $query->where('dokter_id', $dokterId) : $query;
    }

    public function scopeFilterHari(Builder $query, ?string $hari): Builder
    {
        return $hari ? $query->where('hari', $hari) : $query;
    }

    public function scopeFilterSearch(Builder $query, ?string $search): Builder
    {
        if (! $search) {
            return $query;
        }

        return $query->whereHas('dokter', function (Builder $q) use ($search) {
            $q->where('nama_lengkap', 'like', "%{$search}%");
        });
    }
}

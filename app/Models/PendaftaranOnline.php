<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PendaftaranOnline extends Model
{
    protected $table = 'pendaftaran_online';

    protected $fillable = [
        'pasien_id',
        'dokter_id',
        'jadwal_id',
        'tanggal_daftar',
        'keluhan_awal',
        'metode_pembayaran',
        'biaya',
        'bukti_pembayaran',
        'status_pembayaran',
        'status_pendaftaran',
        'catatan_admin',
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function (PendaftaranOnline $item) {
            if ($item->status_pembayaran === 'lunas' && empty($item->nomor_antrian)) {
                DB::transaction(function () use ($item) {
                    $last = static::where('dokter_id', $item->dokter_id)
                    ->whereDate('tanggal_daftar', $item->tanggal_daftar)
                    ->whereNotNull('nomor_antrian')
                    ->when($item->exists, fn($q) => $q->where('id', '!=', $item->id))
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();

                    $angka = $last ? ((int) substr($last->nomor_antrian, 2)) + 1 : 1;
                    $item->nomor_antrian = 'A-' . str_pad($angka, 3, '0', STR_PAD_LEFT);
                });
            }
        });
    }

    // ── Relasi ──────────────────────────────────────────
    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'pasien_id');
    }

    public function dokter()
    {
        return $this->belongsTo(Dokter::class, 'dokter_id');
    }

    public function jadwal()
    {
        return $this->belongsTo(Jadwal::class, 'jadwal_id');
    }

    public function rekamMedis()
    {
        return $this->hasOne(RekamMedis::class, 'pendaftaran_id');
    }

    // ── Scopes ──────────────────────────────────────────
    public function scopeMenungguPembayaran($query)
    {
        return $query->where('status_pembayaran', 'menunggu');
    }

    public function scopeMenungguPendaftaran($query)
    {
        return $query->where('status_pendaftaran', 'menunggu');
    }

    // Pasien dengan nomor_antrian terkecil, milik dokter+tanggal yang sama,
    // sudah dikonfirmasi ('diperiksa') tapi rekam medisnya belum dibuat.
    // Itulah pasien yang secara fisik sedang berada di ruang periksa
    // saat ini — dipakai untuk menghitung antrian berjalan yang akurat,
    // bukan sekadar status verifikasi pembayaran.
    public function scopeSedangDilayani($query, $dokterId, $tanggal)
    {
        return $query->where('dokter_id', $dokterId)
            ->whereDate('tanggal_daftar', $tanggal)
            ->where('status_pendaftaran', 'diperiksa')
            ->whereDoesntHave('rekamMedis')
            ->orderBy('nomor_antrian');
    }

    // ── Accessors ─────────────────────────────────────────
    // Nomor Invoice untuk tampilan pembayaran: INV-YYMMDD-XXXX
    public function getNoInvoiceAttribute()
    {
        $tgl = $this->tanggal_daftar
            ? \Carbon\Carbon::parse($this->tanggal_daftar)->format('ymd')
            : now()->format('ymd');
        return 'INV-' . $tgl . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    // Fallback nomor antrian untuk data lama yang masih null
    public function getNoPendaftaranAttribute()
    {
        if ($this->nomor_antrian) {
            return $this->nomor_antrian;
        }
        $tgl = $this->tanggal_daftar
            ? \Carbon\Carbon::parse($this->tanggal_daftar)->format('ymd')
            : now()->format('ymd');
        return 'REG-' . $tgl . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    // Label status_pendaftaran sesuai tampilan admin (3 status visual)
    public function getStatusLabelAttribute()
    {
        return match ($this->status_pendaftaran) {
            'menunggu'   => 'Menunggu Konfirmasi',
            'diperiksa', 'selesai' => 'Dikonfirmasi',
            'dibatalkan' => 'Dibatalkan',
            default      => ucfirst($this->status_pendaftaran),
        };
    }

    // Class CSS badge sesuai status_pendaftaran
    public function getStatusBadgeClassAttribute()
    {
        return match ($this->status_pendaftaran) {
            'menunggu'   => 'menunggu',
            'diperiksa', 'selesai' => 'dikonfirmasi',
            'dibatalkan' => 'dibatalkan',
            default      => 'menunggu',
        };
    }
}
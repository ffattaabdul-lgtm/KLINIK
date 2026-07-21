<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'no_hp',
        'is_active',
        'jenis_kelamin',
        'tanggal_lahir',
        'alamat',
        'foto_profil',
        'tema',
        'notif_email',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'tanggal_lahir' => 'date',
        'is_active' => 'boolean',
        'notif_email' => 'boolean',
    ];

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class)->latest();
    }

    public function getFotoProfilUrlAttribute()
    {
        // 'images/default-avatar.png' tidak pernah ada di public/images, jadi
        // pakai avatar berbasis inisial nama sebagai fallback yang selalu
        // valid (tidak bergantung pada file statis yang mungkin belum ada).
        return $this->foto_profil
            ? asset('storage/profil/' . $this->foto_profil)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=DBEAFE&color=1D4ED8&size=128';
    }

    /**
     * The attributes that should be hidden.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at'     => 'datetime',
            'is_active'         => 'boolean',
            'password'          => 'hashed',
        ];
    }

    // ── Relasi ──────────────────────────────────────────
    public function pasien()
    {
        return $this->hasOne(Pasien::class);
    }

    public function dokter()
    {
        return $this->hasOne(Dokter::class);
    }

    // ── Scopes ──────────────────────────────────────────
    public function scopeFilterSearch($query, ?string $search)
    {
        if (! $search) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%");
        });
    }

    public function scopeFilterRole($query, ?string $role)
    {
        return $role ? $query->where('role', $role) : $query;
    }

    public function scopeFilterStatus($query, ?string $status)
    {
        if (! $status) {
            return $query;
        }

        return $query->where('is_active', $status === 'aktif');
    }

    public function scopeFilterVerifikasi($query, ?string $verifikasi)
    {
        if (! $verifikasi) {
            return $query;
        }

        return $verifikasi === 'terverifikasi'
            ? $query->whereNotNull('email_verified_at')
            : $query->whereNull('email_verified_at');
    }

    // ── Accessors ─────────────────────────────────────────
    public function getInisialAttribute(): string
    {
        $words = preg_split('/\s+/', trim($this->name));
        $inisial = strtoupper(substr($words[0] ?? 'U', 0, 1) . substr($words[1] ?? '', 0, 1));
        return $inisial ?: 'U';
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'admin'  => 'Admin',
            'dokter' => 'Dokter',
            'pasien' => 'Pasien',
            default  => ucfirst($this->role),
        };
    }
}
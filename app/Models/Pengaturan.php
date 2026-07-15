<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = [
        'nama_klinik',
        'alamat',
        'no_telepon',
        'email',
        'logo',
        'jam_operasional',
    ];

    protected $casts = [
        'jam_operasional' => 'array', // JSON di DB → otomatis jadi array di PHP
    ];
}

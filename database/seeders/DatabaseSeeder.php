<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Pengaturan;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. USER ADMIN ──────────────────────────────────────
        User::updateOrCreate(
            ['email' => 'admin@kliniksehat.com'],
            [
                'name'              => 'Admin Klinik',
                'email'             => 'admin@kliniksehat.com',
                'password'          => Hash::make('password'),
                'role'              => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // ── 2. POLI CONTOH ──────────────────────────────────────
        $poliUmum = \App\Models\Poli::updateOrCreate(
            ['nama_poli' => 'Dokter Umum'],
            ['tarif_konsultasi' => 50000, 'is_active' => true]
        );
        \App\Models\Poli::updateOrCreate(
            ['nama_poli' => 'Spesialis Gigi'],
            ['tarif_konsultasi' => 100000, 'is_active' => true]
        );
        \App\Models\Poli::updateOrCreate(
            ['nama_poli' => 'Spesialis Anak'],
            ['tarif_konsultasi' => 150000, 'is_active' => true]
        );

        // ── 3. USER DOKTER CONTOH ──────────────────────────────
        $dokterUser = User::updateOrCreate(
            ['email' => 'dokter@kliniksehat.com'],
            [
                'name'              => 'dr. Budi Hartono',
                'email'             => 'dokter@kliniksehat.com',
                'password'          => Hash::make('password'),
                'role'              => 'dokter',
                'email_verified_at' => now(),
            ]
        );

        // Buat data dokter jika belum ada
        if (! \App\Models\Dokter::where('user_id', $dokterUser->id)->exists()) {
            \App\Models\Dokter::create([
                'user_id'      => $dokterUser->id,
                'sip'          => 'SIP-001-2024',
                'nama_lengkap' => 'Budi Hartono',
                'poli_id'      => $poliUmum->id,
                'no_hp'        => '081234567890',
                'alamat'       => 'Jakarta Selatan',
            ]);
        }

        // ── 4. USER PASIEN CONTOH ──────────────────────────────
        $pasienUser = User::updateOrCreate(
            ['email' => 'pasien@kliniksehat.com'],
            [
                'name'              => 'Budi Santoso',
                'email'             => 'pasien@kliniksehat.com',
                'password'          => Hash::make('password'),
                'role'              => 'pasien',
                'email_verified_at' => now(),
            ]
        );

        // Buat data pasien jika belum ada
        if (! \App\Models\Pasien::where('user_id', $pasienUser->id)->exists()) {
            \App\Models\Pasien::create([
                'user_id'       => $pasienUser->id,
                'nik'           => '3201234567890001',
                'nama_lengkap'  => 'Budi Santoso',
                'tempat_lahir'  => 'Jakarta',
                'tanggal_lahir' => '1990-01-15',
                'jenis_kelamin' => 'L',
                'no_hp'         => '081298765432',
                'alamat'        => 'Jl. Mawar No. 10, Jakarta',
            ]);
        }

        // ── 4. PENGATURAN KLINIK ───────────────────────────────
        Pengaturan::updateOrCreate(
            ['id' => 1],
            [
                'nama_klinik'     => 'Klinik Sehat',
                'alamat'          => 'Jl. Sehat No. 123, Jakarta Selatan, DKI Jakarta, 12345',
                'no_telepon'      => '(021) 1234 5678',
                'email'           => 'info@kliniksehat.com',
                'jam_operasional' => json_encode([
                    'Senin - Sabtu' => '08:00 - 20:00',
                    'Minggu'        => '09:00 - 14:00',
                ]),
            ]
        );

        $this->command->info('✅ Seeder selesai! Akun tersedia:');
        $this->command->table(
            ['Role', 'Email', 'Password'],
            [
                ['Admin',  'admin@kliniksehat.com',  'password'],
                ['Dokter', 'dokter@kliniksehat.com', 'password'],
                ['Pasien', 'pasien@kliniksehat.com', 'password'],
            ]
        );
    }
}
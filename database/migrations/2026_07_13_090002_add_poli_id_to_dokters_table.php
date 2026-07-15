<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1) Tambah kolom poli_id (nullable dulu, supaya bisa di-backfill)
        Schema::table('dokters', function (Blueprint $table) {
            $table->foreignId('poli_id')->nullable()->after('user_id')
                ->constrained('polis')->nullOnDelete();
        });

        // 2) Backfill: buat 1 baris `polis` untuk setiap nilai spesialisasi
        //    lama yang unik, lalu hubungkan dokter ke poli tersebut.
        //    Tarif default Rp 50.000 — admin WAJIB menyesuaikan lewat
        //    menu "Kelola Poli" setelah migrasi ini jalan.
        $spesialisasiList = DB::table('dokters')
            ->whereNotNull('spesialisasi')
            ->distinct()
            ->pluck('spesialisasi');

        foreach ($spesialisasiList as $nama) {
            $nama = trim($nama);
            if ($nama === '') {
                continue;
            }

            $poliId = DB::table('polis')->where('nama_poli', $nama)->value('id');

            if (! $poliId) {
                $poliId = DB::table('polis')->insertGetId([
                    'nama_poli'         => $nama,
                    'tarif_konsultasi'  => 50000,
                    'is_active'         => true,
                    'created_at'        => now(),
                    'updated_at'        => now(),
                ]);
            }

            DB::table('dokters')->where('spesialisasi', $nama)->update(['poli_id' => $poliId]);
        }

        // 3) Kolom lama tidak dipakai lagi — sumber kebenaran spesialisasi
        //    sekarang ada di tabel `polis`.
        Schema::table('dokters', function (Blueprint $table) {
            $table->dropColumn('spesialisasi');
        });
    }

    public function down(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            $table->string('spesialisasi', 255)->nullable()->after('poli_id');
        });

        // Kembalikan nilai spesialisasi dari relasi poli sebelum kolomnya dihapus
        DB::table('dokters')
            ->join('polis', 'polis.id', '=', 'dokters.poli_id')
            ->update(['dokters.spesialisasi' => DB::raw('polis.nama_poli')]);

        Schema::table('dokters', function (Blueprint $table) {
            $table->dropConstrainedForeignId('poli_id');
        });
    }
};

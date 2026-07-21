<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pendaftaran_online', function (Blueprint $table) {
            $table->unique(['tanggal_daftar', 'nomor_antrian'], 'pendaftaran_tanggal_nomor_antrian_unique');
        });
    }

    public function down(): void
    {
        Schema::table('pendaftaran_online', function (Blueprint $table) {
            $table->dropUnique('pendaftaran_tanggal_nomor_antrian_unique');
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pendaftaran_online', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasien_id')->constrained('pasiens')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('dokters')->onDelete('cascade');
            $table->foreignId('jadwal_id')->constrained('jadwals')->onDelete('cascade');
            $table->date('tanggal_daftar');
            $table->text('keluhan_awal');
            $table->enum('metode_pembayaran', ['transfer', 'tunai', 'qris']);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->enum('status_pembayaran', ['menunggu', 'lunas', 'ditolak'])->default('menunggu');
            $table->enum('status_pendaftaran', ['menunggu', 'diperiksa', 'selesai', 'dibatalkan'])->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_online');
    }
};

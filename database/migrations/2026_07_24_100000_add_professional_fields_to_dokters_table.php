<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            // --- Data pribadi tambahan ---
            $table->string('tempat_lahir', 100)->nullable()->after('alamat');
            $table->string('agama', 30)->nullable()->after('tempat_lahir');

            // --- Legalitas praktik ---
            $table->string('str', 50)->nullable()->after('agama'); // Surat Tanda Registrasi
            $table->date('tanggal_str_berlaku')->nullable()->after('str');
            $table->date('tanggal_str_berakhir')->nullable()->after('tanggal_str_berlaku');

            // --- Data kepegawaian ---
            $table->unsignedInteger('pengalaman_kerja')->nullable()->after('tanggal_str_berakhir'); // dalam tahun
            $table->enum('status_kepegawaian', ['Tetap', 'Kontrak', 'Paruh Waktu', 'Magang'])
                ->default('Tetap')->after('pengalaman_kerja');

            // --- Bio ---
            $table->text('tentang_saya')->nullable()->after('status_kepegawaian');

            // --- Dokumen & berkas (menyimpan nama file di storage/app/public/dokumen-dokter) ---
            $table->string('str_file')->nullable()->after('tentang_saya');
            $table->string('sip_file')->nullable()->after('str_file');
            $table->string('ktp_file')->nullable()->after('sip_file');
            $table->string('ijazah_file')->nullable()->after('ktp_file');
        });
    }

    public function down(): void
    {
        Schema::table('dokters', function (Blueprint $table) {
            $table->dropColumn([
                'tempat_lahir',
                'agama',
                'str',
                'tanggal_str_berlaku',
                'tanggal_str_berakhir',
                'pengalaman_kerja',
                'status_kepegawaian',
                'tentang_saya',
                'str_file',
                'sip_file',
                'ktp_file',
                'ijazah_file',
            ]);
        });
    }
};
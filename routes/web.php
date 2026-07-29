<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalController as AdminJadwal;
use App\Http\Controllers\Admin\RekamMedisController as AdminRekamMedis;
use App\Http\Controllers\Admin\PendaftaranController as AdminPendaftaran;
use App\Http\Controllers\Admin\PembayaranController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProfilSayaController;

use App\Http\Controllers\Dokter\DashboardController as DokterDashboard;
use App\Http\Controllers\Dokter\JadwalController as DokterJadwal;
use App\Http\Controllers\Dokter\PasienController as DokterPasien;
use App\Http\Controllers\Dokter\RekamMedisController as DokterRekamMedis;
use App\Http\Controllers\Dokter\RiwayatPemeriksaanController as DokterRiwayat;
use App\Http\Controllers\Dokter\ProfilController as DokterProfil;

use App\Http\Controllers\User\DashboardController as UserDashboard;
use App\Http\Controllers\User\PendaftaranController as UserPendaftaran;
use App\Http\Controllers\User\RekamMedisController as UserRekamMedis;
use App\Http\Controllers\User\ProfilController as UserProfil;

use App\Http\Controllers\LandingController;



// ──────────────────────────────────────────────────
//  REDIRECT ROOT → LOGIN
// ──────────────────────────────────────────────────
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/fitur', [LandingController::class, 'fitur'])->name('fitur');
Route::get('/tentang', [LandingController::class, 'tentang'])->name('tentang');
Route::get('/layanan', function () {
    return view('layanan');
})->name('layanan');
Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

require __DIR__.'/auth.php';

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {
        return match(auth()->user()->role) {
            'admin'  => redirect()->route('admin.dashboard'),
            'dokter' => redirect()->route('dokter.dashboard'),
            default  => redirect()->route('user.dashboard'),
        };
    })->name('dashboard');

    // ══════════════════════════════════════════════
    //  ADMIN ROUTES
    // ══════════════════════════════════════════════
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

        Route::get('/', [AdminDashboard::class, 'index'])->name('dashboard');
        Route::patch('/pendaftaran/{id}/verifikasi',
            [AdminDashboard::class, 'verifikasiPendaftaran'])->name('pendaftaran.verifikasi');

        Route::resource('pasien',      PasienController::class);
        Route::resource('dokter',      DokterController::class);
        Route::resource('poli',        \App\Http\Controllers\Admin\PoliController::class);
        Route::resource('jadwal',      AdminJadwal::class);
        Route::resource('rekam-medis', AdminRekamMedis::class)->parameters(['rekam-medis' => 'rekamMedis']);

        Route::resource('pendaftaran', AdminPendaftaran::class)->only(['index','show','destroy']);
        Route::patch('/pendaftaran/{id}/status',
            [AdminPendaftaran::class, 'updateStatus'])->name('pendaftaran.status');
        Route::patch('/pendaftaran/{id}/reschedule',
            [AdminPendaftaran::class, 'reschedule'])->name('pendaftaran.reschedule');

        Route::get('/pembayaran',      [PembayaranController::class, 'index'])->name('pembayaran.index');
        Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
        Route::patch('/pembayaran/{id}/verifikasi',
        [PembayaranController::class, 'verifikasi'])->name('pembayaran.verifikasi');

        Route::resource('user', UserController::class);
        Route::patch('/user/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('user.toggle-status');
        Route::resource('role', RoleController::class)->only(['index','store','update','destroy']);

        Route::prefix('laporan')->name('laporan.')->group(function () {
            Route::get('/pasien',      [LaporanController::class, 'pasien'])->name('pasien');
            Route::get('/rekam-medis', [App\Http\Controllers\Admin\LaporanRekamMedisController::class, 'index'])->name('rekam-medis');
            Route::get('/pendaftaran', [LaporanController::class, 'pendaftaran'])->name('pendaftaran');
            Route::get('/pendaftaran/export', [LaporanController::class, 'pendaftaranExportPdf'])->name('pendaftaran.export');
            Route::get('/pembayaran',  [LaporanController::class, 'pembayaran'])->name('pembayaran');
            
        });

        Route::get('/profil', [ProfilSayaController::class, 'edit'])->name('profil.edit');
        Route::patch('/profil', [ProfilSayaController::class, 'update'])->name('profil.update');
        Route::post('/profil/foto', [ProfilSayaController::class, 'updateFoto'])->name('profil.foto');
        Route::patch('/profil/preferensi', [ProfilSayaController::class, 'updatePreferensi'])->name('profil.preferensi');

        Route::get('/pengaturan',       [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan',       [PengaturanController::class, 'update'])->name('pengaturan.update');
        Route::post('/pengaturan/logo', [PengaturanController::class, 'uploadLogo'])->name('pengaturan.logo');
        

        Route::get('rekam-medis/{id}/pdf', [App\Http\Controllers\Admin\RekamMedisController::class, 'downloadPdf'])->name('rekam-medis.pdf');
    });

    // ══════════════════════════════════════════════
    //  DOKTER ROUTES
    // ══════════════════════════════════════════════
    Route::middleware(['role:dokter'])->prefix('dokter')->name('dokter.')->group(function () {

        Route::get('/', [DokterDashboard::class, 'index'])->name('dashboard');

        Route::get('/jadwal',             [DokterJadwal::class, 'index'])->name('jadwal.index');
        Route::post('/jadwal',            [DokterJadwal::class, 'store'])->name('jadwal.store');
        Route::put('/jadwal/{jadwal}',    [DokterJadwal::class, 'update'])->name('jadwal.update');
        Route::delete('/jadwal/{jadwal}', [DokterJadwal::class, 'destroy'])->name('jadwal.destroy');

        Route::get('/pasien',          [DokterPasien::class, 'index'])->name('pasien.index');
        Route::get('/pasien/{pasien}', [DokterPasien::class, 'show'])->name('pasien.show');
        Route::put('/pasien/{pasien}', [DokterPasien::class, 'update'])->name('pasien.update'); // sekarang sudah ada method-nya di controller

        Route::get('/rekam-medis',                    [DokterRekamMedis::class, 'index'])->name('rekam-medis.index');
        Route::get('/rekam-medis/create/{pendaftaran}',[DokterRekamMedis::class, 'create'])->name('rekam-medis.create');
        Route::post('/rekam-medis',                   [DokterRekamMedis::class, 'store'])->name('rekam-medis.store');
        Route::get('/rekam-medis/{rekamMedis}/edit',  [DokterRekamMedis::class, 'edit'])->name('rekam-medis.edit');
        Route::put('/rekam-medis/{rekamMedis}',       [DokterRekamMedis::class, 'update'])->name('rekam-medis.update');
        Route::delete('/rekam-medis/{rekamMedis}',    [DokterRekamMedis::class, 'destroy'])->name('rekam-medis.destroy');

        Route::get('/riwayat-pemeriksaan',        [DokterRiwayat::class, 'index'])->name('riwayat-pemeriksaan.index');
        Route::get('/riwayat-pemeriksaan/export', [DokterRiwayat::class, 'export'])->name('riwayat-pemeriksaan.export');

        Route::get('/profil',  [DokterProfil::class, 'index'])->name('profil.index');
        Route::put('/profil',  [DokterProfil::class, 'update'])->name('profil.update');
        Route::post('/profil/foto', [DokterProfil::class, 'updateFoto'])->name('profil.foto');
        Route::post('/profil/dokumen', [DokterProfil::class, 'updateDokumen'])->name('profil.dokumen');

        Route::get('/pengaturan', fn() => redirect()->route('profile.edit'))->name('pengaturan');
    });

    // ══════════════════════════════════════════════
    //  PASIEN/USER ROUTES
    // ══════════════════════════════════════════════
    Route::middleware(['role:pasien'])->prefix('user')->name('user.')->group(function () {

        Route::get('/', [UserDashboard::class, 'index'])->name('dashboard');

        // ── Pendaftaran ──────────────────────────────
        // PENTING: Route statis harus SEBELUM wildcard /{pendaftaran}
        Route::get('/pendaftaran',                      [UserPendaftaran::class, 'index'])->name('pendaftaran.index');
        Route::get('/pendaftaran-online',               [UserPendaftaran::class, 'create'])->name('pendaftaran.online');
        Route::get('/pendaftaran/create',               [UserPendaftaran::class, 'create'])->name('pendaftaran.create');
        Route::post('/pendaftaran',                     [UserPendaftaran::class, 'store'])->name('pendaftaran.store');
        Route::get('/pendaftaran/profil-pasien',        [UserPendaftaran::class, 'completeProfile'])->name('pendaftaran.profil-pasien');
        Route::post('/pendaftaran/profil-pasien',       [UserPendaftaran::class, 'storeProfile'])->name('pendaftaran.profil-pasien.store');
        Route::get('/pendaftaran/api/poli',             [UserPendaftaran::class, 'getPoli'])->name('pendaftaran.api.poli');
        Route::get('/pendaftaran/api/dokter',           [UserPendaftaran::class, 'getDokterByPoli'])->name('pendaftaran.api.dokter');
        Route::get('/pendaftaran/api/jadwal',           [UserPendaftaran::class, 'getJadwalByDokter'])->name('pendaftaran.api.jadwal');
        // Wildcard PALING BAWAH
        Route::get('/pendaftaran/{pendaftaran}',        [UserPendaftaran::class, 'show'])->name('pendaftaran.show');
        Route::post('/pendaftaran/{pendaftaran}/bukti', [UserPendaftaran::class, 'uploadBukti'])->name('pendaftaran.bukti');
        Route::get('/status', [UserPendaftaran::class, 'status'])->name('status');
        Route::get('/pembayaran', [UserPendaftaran::class, 'pembayaran'])->name('pembayaran');

        Route::get('/jadwal-dokter', [\App\Http\Controllers\User\JadwalDokterController::class, 'index'])->name('jadwal-dokter.index');

        // ── Rekam Medis ──────────────────────────────
        Route::get('/rekam-medis',                [UserRekamMedis::class, 'index'])->name('rekam-medis.index');
        Route::get('/rekam-medis/{rekamMedis}',   [UserRekamMedis::class, 'show'])->name('rekam-medis.show');
        Route::get('/rekam-medis/{rekamMedis}/pdf',[UserRekamMedis::class, 'downloadPdf'])->name('rekam-medis.pdf');

        Route::get('/profil', [UserProfil::class, 'index'])->name('profil.index');
        Route::put('/profil', [UserProfil::class, 'update'])->name('profil.update');
        Route::post('/profil/foto', [UserProfil::class, 'updateFoto'])->name('profil.foto');

        Route::get('/pengaturan', fn() => redirect()->route('profile.edit'))->name('pengaturan');
    });

    // ── Profile ───────────────────────────────────
    Route::get('/profile',    [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/password',   [\App\Http\Controllers\Auth\PasswordController::class, 'edit'])->name('password.edit');
    Route::put('/password',   [\App\Http\Controllers\Auth\PasswordController::class, 'update'])->name('password.update');
});
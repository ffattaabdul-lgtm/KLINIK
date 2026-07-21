@extends('layouts.public')

@section('title', 'Layanan Klinik Umum - Sehat Bersama, Hidup Berkualitas')

@section('content')
<!-- ================= HERO SECTION ================= -->
<header class="relative bg-gradient-to-r from-[#eaf4f6] via-[#f7fbfb] to-white overflow-hidden min-h-[540px] flex items-center">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full py-16 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

        <!-- Left Content -->
        <div class="lg:col-span-6 space-y-6">
            <span class="inline-flex items-center gap-2 bg-teal-50 border border-teal-100 text-medical-teal text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                <i class="fa-solid fa-shield-halved"></i> SISTEM INFORMASI KLINIK UMUM
            </span>
            <h1 class="text-4xl sm:text-5xl font-black text-medical-navy tracking-tight leading-tight">
                Kesehatan Anda,<br><span class="text-medical-teal">Prioritas</span> Kami
            </h1>
            <p class="text-slate-500 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
                Sistem informasi klinik berbasis web yang memudahkan Anda mengakses layanan kesehatan, melihat riwayat pemeriksaan, dan informasi kesehatan lainnya dengan cepat, aman, dan terpercaya.
            </p>

            <div class="flex flex-wrap gap-4">
                <a href="#" class="bg-medical-teal hover:bg-medical-tealHover text-white text-sm font-bold px-6 py-3.5 rounded-xl shadow-lg shadow-teal-600/20 transition-all flex items-center gap-2">
                    Lihat Layanan <i class="fa-solid fa-arrow-right text-xs"></i>
                </a>
                <a href="#" class="bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-sm font-bold px-6 py-3.5 rounded-xl shadow-sm transition-all flex items-center gap-2">
                    <i class="fa-regular fa-circle-play"></i> Tentang Kami
                </a>
            </div>

            <!-- 3 Mini Pillars -->
            <div class="pt-4 grid grid-cols-3 gap-4 text-slate-800">
                <div class="flex items-start gap-2">
                    <div class="w-8 h-8 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-sm"><i class="fa-solid fa-user-check"></i></div>
                    <div>
                        <h5 class="text-xs font-bold">Mudah & Cepat</h5>
                        <p class="text-[10px] text-slate-400">Akses layanan kapan saja</p>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <div class="w-8 h-8 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-sm"><i class="fa-solid fa-shield-heart"></i></div>
                    <div>
                        <h5 class="text-xs font-bold">Aman & Terpercaya</h5>
                        <p class="text-[10px] text-slate-400">Sistem keamanan tinggi</p>
                    </div>
                </div>
                <div class="flex items-start gap-2">
                    <div class="w-8 h-8 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-sm"><i class="fa-solid fa-user-tie"></i></div>
                    <div>
                        <h5 class="text-xs font-bold">Profesional</h5>
                        <p class="text-[10px] text-slate-400">Tenaga medis kompeten</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Content Backdrop & Quick Info -->

        <div class="lg:col-span-6 relative h-full min-h-[420px] hidden lg:block">
            <!-- Diagonal Overlay Design Concept -->
            <div class="absolute inset-0 bg-cover bg-center rounded-l-[60px] shadow-2xl overflow-hidden" 
                style='background-image: url("{{ asset("images/sakit.jpg") }}");'>
                <div class="absolute inset-0 bg-gradient-to-r from-[#eaf4f6]/40 to-transparent"></div>
            </div>

            <!-- Floating Operasional Bar -->
            <div class="absolute -bottom-6 right-0 w-[95%] bg-white rounded-2xl p-4 border border-slate-100 shadow-xl grid grid-cols-2 gap-4">
                <div class="flex items-center gap-3 border-r border-slate-100 pr-2">
                    <div class="text-medical-teal text-xl"><i class="fa-regular fa-clock"></i></div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xs">Jam Operasional</h4>
                        <p class="text-[11px] text-slate-400">Senin - Sabtu <br><span class="font-bold text-slate-700">08.00 - 17.00 WIB</span></p>
                    </div>
                </div>
                <div class="flex items-center gap-3 pl-2">
                    <div class="text-medical-teal text-xl"><i class="fa-solid fa-phone-volume"></i></div>
                    <div>
                        <h4 class="font-bold text-slate-900 text-xs">Hubungi Kami</h4>
                        <p class="text-[11px] text-slate-700 font-bold">(021) 1234 5678</p>
                        <p class="text-[10px] text-slate-400">info@klinikumum.id</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</header>

<!-- ================= LAYANAN KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-16 pb-10">
    <div class="text-center space-y-2 mb-12">
        <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
            <span>—</span> <h2 class="text-xl font-bold">Layanan Kami</h2> <span>—</span>
        </div>
        <p class="text-slate-900 text-xs sm:text-sm">Akses berbagai layanan kesehatan dengan mudah dan praktis</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Card 1 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-teal-600 text-white flex items-center justify-center text-2xl mb-4 shadow-md shadow-teal-100">
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Informasi Dokter</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">Temukan informasi lengkap mengenai dokter yang bertugas, mulai dari profil, spesialisasi, jadwal praktik, hingga pengalaman medis. Pilih dokter yang sesuai dengan kebutuhan kesehatan Anda dengan lebih mudah.</p>
            <div class="mt-4 h-5"></div>
        </div>
        <!-- Card 2 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-blue-500 text-white flex items-center justify-center text-2xl mb-4 shadow-md shadow-blue-100">
                <i class="fa-solid fa-folder-open"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Riwayat Pemeriksaan</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">Akses riwayat pemeriksaan kesehatan Anda secara praktis kapan saja. Lihat hasil konsultasi, diagnosis, resep obat, tindakan medis, serta perkembangan kondisi kesehatan yang telah tercatat di sistem.</p>
            <div class="mt-4 h-5"></div>
        </div>
        <!-- Card 3 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-emerald-500 text-white flex items-center justify-center text-2xl mb-4 shadow-md shadow-emerald-100">
                <i class="fa-regular fa-calendar-check"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Pendaftaran Online</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">Daftarkan diri Anda secara online tanpa perlu datang langsung ke klinik. Pilih dokter, jadwal pemeriksaan, dan lengkapi data pendaftaran dengan cepat untuk menghemat waktu dan mengurangi antrean.</p>
            <div class="mt-4 h-5"></div>
        </div>
        <!-- Card 4 -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white flex items-center justify-center text-2xl mb-4 shadow-md shadow-indigo-100">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Data Aman & Terlindung</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed">Kami menjaga keamanan dan kerahasiaan seluruh data pasien dengan sistem yang terpercaya. Informasi kesehatan Anda disimpan secara aman dan hanya dapat diakses oleh pihak yang berwenang sesuai standar keamanan.</p>
            <div class="mt-4 h-5"></div>
        </div>
    </div>
</section>

<!-- ================= DOKTER KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-xl font-extrabold text-medical-navy">Dokter Kami</h2>
            <p class="text-xs text-slate-400 mt-1">Dokter yang terdaftar di database klinik kami</p>
        </div>
        <a href="#" class="border border-slate-200 hover:bg-slate-50 text-slate-700 text-xs font-bold px-4 py-2 rounded-xl flex items-center gap-2 transition-all">
            Lihat Semua Dokter <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Dokter 1 -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4 flex flex-col items-center">
            <img src="https://images.unsplash.com/photo-1622253692010-333f2da6031d?auto=format&fit=crop&w=300&q=80" alt="dr. Andi Pratama" class="w-full h-44 object-cover rounded-2xl bg-slate-100">
            <div class="w-full mt-4 space-y-2">
                <h4 class="font-extrabold text-medical-navy text-sm">dr. Andi Pratama</h4>
                <p class="text-[11px] text-slate-400 font-medium">Dokter Umum</p>
                <div class="text-[10px] text-slate-500 space-y-1 bg-slate-50 p-2 rounded-xl">
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-calendar text-medical-teal"></i> Senin - Sabtu</p>
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-medical-teal"></i> 08.00 - 16.00</p>
                </div>
                <a href="#" class="block text-center border border-slate-200 hover:border-medical-teal hover:text-medical-teal text-[11px] font-bold py-2 rounded-xl transition-all">Lihat Profil</a>
            </div>
        </div>
        <!-- Dokter 2 -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4 flex flex-col items-center">
            <img src="https://images.unsplash.com/photo-1594824813573-246434e33963?auto=format&fit=crop&w=300&q=80" alt="dr. Siti Aisyah" class="w-full h-44 object-cover rounded-2xl bg-slate-100">
            <div class="w-full mt-4 space-y-2">
                <h4 class="font-extrabold text-medical-navy text-sm">dr. Siti Aisyah</h4>
                <p class="text-[11px] text-slate-400 font-medium">Dokter Umum</p>
                <div class="text-[10px] text-slate-500 space-y-1 bg-slate-50 p-2 rounded-xl">
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-calendar text-medical-teal"></i> Senin - Sabtu</p>
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-medical-teal"></i> 08.00 - 16.00</p>
                </div>
                <a href="#" class="block text-center border border-slate-200 hover:border-medical-teal hover:text-medical-teal text-[11px] font-bold py-2 rounded-xl transition-all">Lihat Profil</a>
            </div>
        </div>
        <!-- Dokter 3 -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4 flex flex-col items-center">
            <img src="https://images.unsplash.com/photo-1537368910025-700350fe46c7?auto=format&fit=crop&w=300&q=80" alt="dr. Budi Santoso" class="w-full h-44 object-cover rounded-2xl bg-slate-100">
            <div class="w-full mt-4 space-y-2">
                <h4 class="font-extrabold text-medical-navy text-sm">dr. Budi Santoso</h4>
                <p class="text-[11px] text-slate-400 font-medium">Dokter Gigi</p>
                <div class="text-[10px] text-slate-500 space-y-1 bg-slate-50 p-2 rounded-xl">
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-calendar text-medical-teal"></i> Selasa - Sabtu</p>
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-medical-teal"></i> 09.00 - 17.00</p>
                </div>
                <a href="#" class="block text-center border border-slate-200 hover:border-medical-teal hover:text-medical-teal text-[11px] font-bold py-2 rounded-xl transition-all">Lihat Profil</a>
            </div>
        </div>
        <!-- Dokter 4 -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-4 flex flex-col items-center">
            <img src="https://images.unsplash.com/photo-1651008376811-b90baee60c1f?auto=format&fit=crop&w=300&q=80" alt="dr. Rina Marlina" class="w-full h-44 object-cover rounded-2xl bg-slate-100">
            <div class="w-full mt-4 space-y-2">
                <h4 class="font-extrabold text-medical-navy text-sm">dr. Rina Marlina</h4>
                <p class="text-[11px] text-slate-400 font-medium">Dokter Umum</p>
                <div class="text-[10px] text-slate-500 space-y-1 bg-slate-50 p-2 rounded-xl">
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-calendar text-medical-teal"></i> Senin - Jumat</p>
                    <p class="flex items-center gap-1.5"><i class="fa-regular fa-clock text-medical-teal"></i> 08.00 - 15.00</p>
                </div>
                <a href="#" class="block text-center border border-slate-200 hover:border-medical-teal hover:text-medical-teal text-[11px] font-bold py-2 rounded-xl transition-all">Lihat Profil</a>
            </div>
        </div>
    </div>
</section>

<!-- ================= MENGAPA MEMILIH KLINIK KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
    <h2 class="text-xl font-extrabold text-medical-navy text-center mb-12">Mengapa Memilih Klinik Kami?</h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="flex gap-4 items-start">
            <div class="w-10 h-10 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-base"><i class="fa-solid fa-user-nurse"></i></div>
            <div>
                <h4 class="font-bold text-slate-900 text-xs">Tenaga Medis Profesional</h4>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Dokter dan tenaga medis berpengalaman di bidangnya.</p>
            </div>
        </div>
        <div class="flex gap-4 items-start">
            <div class="w-10 h-10 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-base"><i class="fa-solid fa-microscope"></i></div>
            <div>
                <h4 class="font-bold text-slate-900 text-xs">Fasilitas Modern</h4>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Peralatan medis lengkap dengan teknologi terkini.</p>
            </div>
        </div>
        <div class="flex gap-4 items-start">
            <div class="w-10 h-10 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-base"><i class="fa-solid fa-hand-holding-heart"></i></div>
            <div>
                <h4 class="font-bold text-slate-900 text-xs">Pelayanan Prima</h4>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Kami berkomitmen memberikan pelayanan terbaik untuk Anda.</p>
            </div>
        </div>
        <div class="flex gap-4 items-start">
            <div class="w-10 h-10 rounded-full bg-teal-50 text-medical-teal flex items-center justify-center flex-shrink-0 text-base"><i class="fa-solid fa-map-location-dot"></i></div>
            <div>
                <h4 class="font-bold text-slate-900 text-xs">Lokasi Strategis</h4>
                <p class="text-[11px] text-slate-400 mt-1 leading-relaxed">Lokasi klinik mudah dijangkau dengan lingkungan nyaman.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= BANNER CTA APLIKASI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
    <div class="relative bg-[#e8f2ff] rounded-[24px] p-8 lg:p-10 flex flex-col lg:flex-row items-center justify-between gap-8 overflow-hidden border border-[#d2e4f7] shadow-sm">

        <!-- DEKORASI BACKGROUND -->
        <div class="absolute left-6 bottom-12 text-[#b0d2f8] text-4xl select-none pointer-events-none font-light">+</div>
        <div class="absolute left-12 top-10 text-[#b0d2f8]/70 text-2xl select-none pointer-events-none font-light">+</div>
        <div class="absolute right-[20%] top-20 text-[#b0d2f8] text-5xl select-none pointer-events-none font-light">+</div>

        <!-- GAMBAR MOCKUP HP & KALENDER -->
        <div class="flex-shrink-0 z-10 w-full lg:w-auto flex justify-center lg:justify-start">
            <img src="/images/hp.png" alt="Mockup Aplikasi dan Kalender" class="w-[240px] h-auto object-contain drop-shadow-sm transform -translate-y-2">
        </div>

        <!-- TEKS UTAMA & TOMBOL CTA -->
        <div class="flex-1 max-w-xl space-y-5 z-10 lg:ml-6 text-center lg:text-left">
            <h2 class="text-2xl sm:text-3xl font-black text-[#0c2e56] tracking-tight leading-[1.25]">
                Kelola Kesehatan Anda<br>dengan Lebih Baik
            </h2>
            <p class="text-slate-500 text-xs sm:text-sm font-medium leading-relaxed max-w-md mx-auto lg:mx-0">
                Daftar, konsultasi, dan pantau riwayat kesehatan Anda dengan mudah melalui sistem informasi kami.
            </p>
            <div class="pt-2">
                <a href="#" class="inline-flex items-center justify-center bg-[#008b9c] hover:bg-[#007280] text-white font-bold text-xs px-6 py-3 rounded-xl shadow-md transition-all gap-2 group">
                    Daftar Sekarang <i class="fa-solid fa-arrow-right-long text-[10px] group-hover:translate-x-1 transition-transform"></i>
                </a>
            </div>
        </div>

        <!-- DAFTAR KEUNGGULAN -->
        <div class="space-y-3 z-10 text-left w-full sm:w-auto sm:px-12 lg:px-0">
            <div class="flex items-center gap-2 text-slate-700 text-xs font-semibold">
                <span class="text-emerald-500 text-sm"><i class="fa-solid fa-check"></i></span>
                <span>Akses mudah kapan saja</span>
            </div>
            <div class="flex items-center gap-2 text-slate-700 text-xs font-semibold">
                <span class="text-emerald-500 text-sm"><i class="fa-solid fa-check"></i></span>
                <span>Informasi lengkap dan akurat</span>
            </div>
            <div class="flex items-center gap-2 text-slate-700 text-xs font-semibold">
                <span class="text-emerald-500 text-sm"><i class="fa-solid fa-check"></i></span>
                <span>Sistem aman dan terpercaya</span>
            </div>
        </div>

        <!-- FOTO DOKTER -->
        <div class="relative flex-shrink-0 self-end mt-4 lg:mt-0 hidden md:block">
            <img src="/images/foto.jpg" alt="Dokter Umum Profesional" class="w-[200px] lg:w-[220px] h-auto object-cover max-h-[290px] rounded-b-[24px] drop-shadow-sm">
        </div>
    </div>
</section>

<!-- Custom Style Animasi Bawaan -->
<style>
    @keyframes bounceSlow {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-6px);
        }
    }

    .animate-bounce-slow {
        animation: bounceSlow 3.5s ease-in-out infinite;
    }
</style>
@endsection
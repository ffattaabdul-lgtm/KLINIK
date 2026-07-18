@extends('layouts.public')

@section('title', 'Layanan Kesehatan - Klinik Umum')

@section('content')
<!-- ================= HERO SECTION DUA ================= -->
<header class="relative bg-gradient-to-r from-[#eaf4f6] via-[#f7fbfb] to-white overflow-hidden min-h-[480px] flex items-center">
    <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

        <!-- Left Content -->
        <div class="lg:col-span-5 space-y-5">
            <span class="inline-flex items-center gap-2 bg-teal-50 border border-teal-100 text-medical-teal text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
                <i class="fa-solid fa-user-doctor"></i> LAYANAN KAMI
            </span>
            <h1 class="text-4xl sm:text-5xl font-black text-medical-navy tracking-tight leading-tight">
                Layanan Kesehatan<br><span class="text-medical-teal">Terlengkap</span> untuk Anda
            </h1>
            <p class="text-slate-500 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
                Kami menyediakan berbagai layanan kesehatan berkualitas dengan tenaga medis profesional dan fasilitas modern untuk memenuhi kebutuhan kesehatan Anda dan keluarga.
            </p>
        </div>

        <!-- Right Content Backdrop: Resepsionis / Lobi Klinik -->
        <div class="lg:col-span-7 relative h-full min-h-[380px] hidden lg:block">
            <div class="absolute inset-0 rounded-l-[60px] shadow-2xl overflow-hidden">
                <!-- Menggunakan tag img biasa agar VS Code tidak mengiranya sebagai CSS -->
                <img src="{{ asset('images/sakit.jpg') }}" alt="Gedung Rumah Sakit" class="w-full h-full object-cover">

                <!-- Efek gradasi overlay di atas gambar -->
                <div class="absolute inset-0 bg-gradient-to-r from-[#eaf4f6]/40 to-transparent"></div>
            </div>
        </div>


    </div>
</header>

<!-- ================= 8 KARTU POLIKLINIK & LAYANAN ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-12">
    <div class="text-center space-y-2 mb-16">
        <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
            <span>—</span>
            <h4>Layanan Kesehatan Kami</h4> <span>—</span>
        </div>
        <p class="text-slate-400 text-xs sm:text-sm">Berbagai layanan kesehatan yang kami sediakan untuk Anda dan keluarga.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- 1. Poli Umum -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-teal-50 text-medical-teal flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-stethoscope"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Poli Umum</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Layanan konsultasi dan pemeriksaan kesehatan umum untuk berbagai keluhan kesehatan.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 2. Poli Anak -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-child"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Poli Anak</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Perawatan kesehatan khusus untuk anak-anak, mulai dari bayi hingga remaja.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 3. Poli Gigi -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-tooth"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Poli Gigi</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Perawatan kesehatan gigi dan mulut mulai dari pemeriksaan hingga tindakan medis.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 4. Poli Kandungan -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-person-pregnant"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Poli Kandungan</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Layanan kesehatan wanita, kehamilan, dan konsultasi reproduksi wanita.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 5. Tindakan Medis -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-syringe"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Tindakan Medis</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Berbagai tindakan medis ringan yang ditangani oleh tenaga medis berpengalaman.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 6. Laboratorium -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-flask"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Laboratorium</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Pemeriksaan laboratorium lengkap untuk mengetahui kondisi kesehatan yang akurat.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 7. Medical Check Up -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Medical Check Up</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Paket pemeriksaan kesehatan lengkap untuk mengetahui kondisi kesehatan secara menyeluruh.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>

        <!-- 8. Layanan Darurat -->
        <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm text-center flex flex-col items-center group hover:shadow-md transition-all">
            <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center text-2xl mb-5">
                <i class="fa-solid fa-truck-medical"></i>
            </div>
            <h3 class="font-extrabold text-medical-navy text-sm">Layanan Darurat</h3>
            <p class="text-[11px] text-slate-400 mt-2 leading-relaxed flex-grow">Penanganan kondisi darurat dengan cepat dan tepat oleh tim medis profesional.</p>
            <a href="#" class="text-[11px] font-bold text-medical-teal mt-5 flex items-center gap-1 hover:text-medical-tealHover">Selengkapnya <i class="fa-solid fa-arrow-right text-[9px]"></i></a>
        </div>
    </div>
</section>

<!-- ================= PILAR MENGAPA MEMILIH (SLIM BAR) ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
    <div class="bg-slate-50 border border-slate-100 rounded-3xl p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center text-sm"><i class="fa-solid fa-shield-halved"></i></div>
            <div>
                <h5 class="text-xs font-bold text-medical-navy">Pelayanan Berkualitas</h5>
                <p class="text-[10px] text-slate-400">Standar kesehatan tinggi</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center text-sm"><i class="fa-solid fa-user-tie"></i></div>
            <div>
                <h5 class="text-xs font-bold text-medical-navy">Tenaga Profesional</h5>
                <p class="text-[10px] text-slate-400">Tenaga medis kompeten</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center text-sm"><i class="fa-solid fa-bolt"></i></div>
            <div>
                <h5 class="text-xs font-bold text-medical-navy">Cepat & Efisien</h5>
                <p class="text-[10px] text-slate-400">Sistem yang terintegrasi</p>
            </div>
        </div>
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-full bg-teal-600 text-white flex items-center justify-center text-sm"><i class="fa-solid fa-hand-holding-heart"></i></div>
            <div>
                <h5 class="text-xs font-bold text-medical-navy">Kepedulian</h5>
                <p class="text-[10px] text-slate-400">Kami peduli kesehatan Anda</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= CARA MENDAPATKAN LAYANAN ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
    <div class="text-center space-y-2 mb-16">
        <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
            <span>—</span>
            <h4>Cara Mendapatkan Layanan</h4> <span>—</span>
        </div>
        <p class="text-slate-400 text-xs sm:text-sm">Mudah dan cepat untuk mendapatkan layanan kesehatan di Klinik Kami</p>
    </div>

    <!-- 4 Langkah Alur Medis -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 relative">

        <!-- Step 1 -->
        <div class="text-center flex flex-col items-center relative group">
            <div class="w-16 h-16 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-2xl shadow-sm relative">
                <span class="absolute -top-1 -left-1 bg-medical-teal text-white w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center">1</span>
                <i class="fa-regular fa-calendar-check"></i>
            </div>
            <h4 class="font-bold text-medical-navy text-xs mt-4">Pilih Layanan</h4>
            <p class="text-[10px] text-slate-400 mt-1 max-w-[180px]">Pilih layanan kesehatan yang Anda butuhkan</p>
        </div>

        <!-- Step 2 -->
        <div class="text-center flex flex-col items-center relative group">
            <div class="w-16 h-16 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-2xl shadow-sm relative">
                <span class="absolute -top-1 -left-1 bg-medical-teal text-white w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center">2</span>
                <i class="fa-regular fa-clipboard"></i>
            </div>
            <h4 class="font-bold text-medical-navy text-xs mt-4">Daftar / Booking</h4>
            <p class="text-[10px] text-slate-400 mt-1 max-w-[180px]">Daftar atau buat janji temu melalui sistem online</p>
        </div>

        <!-- Step 3 -->
        <div class="text-center flex flex-col items-center relative group">
            <div class="w-16 h-16 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-2xl shadow-sm relative">
                <span class="absolute -top-1 -left-1 bg-medical-teal text-white w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center">3</span>
                <i class="fa-solid fa-user-doctor"></i>
            </div>
            <h4 class="font-bold text-medical-navy text-xs mt-4">Konsultasi</h4>
            <p class="text-[10px] text-slate-400 mt-1 max-w-[180px]">Datang ke klinik dan lakukan konsultasi dengan dokter</p>
        </div>

        <!-- Step 4 -->
        <div class="text-center flex flex-col items-center relative group">
            <div class="w-16 h-16 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-2xl shadow-sm relative">
                <span class="absolute -top-1 -left-1 bg-medical-teal text-white w-6 h-6 rounded-full text-xs font-bold flex items-center justify-center">4</span>
                <i class="fa-solid fa-hand-holding-heart"></i>
            </div>
            <h4 class="font-bold text-medical-navy text-xs mt-4">Tindak Lanjut</h4>
            <p class="text-[10px] text-slate-400 mt-1 max-w-[180px]">Dapatkan penanganan dan tindak lanjut terbaik</p>
        </div>

    </div>
</section>

<!-- ================= BANNER RESERVASI BAWAH ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-8 mb-12">
    <div class="relative bg-[#e8f2ff] rounded-[24px] p-8 flex flex-col lg:flex-row items-center justify-between gap-8 border border-[#d2e4f7] overflow-hidden">

        <!-- Dokter Kiri -->
        <div class="flex items-center gap-6 z-10 w-full lg:w-auto justify-center lg:justify-start">
            <img src="images/foto.jpg"
                alt="Dokter Klinik"
                class="w-24 h-24 rounded-full object-cover border-4 border-white shadow-md">
            <div class="text-center lg:text-left">
                <h3 class="text-xl font-black text-[#0c2e56]">Siap Melayani Kesehatan Anda</h3>
                <p class="text-xs text-slate-400 mt-1 font-medium">Jangan tunda kesehatan Anda dan keluarga. Konsultasikan keluhan Anda sekarang juga!</p>
                <div class="mt-4">
                    <a href="#" class="inline-flex items-center bg-[#008b9c] hover:bg-[#007280] text-white font-bold text-xs px-5 py-2.5 rounded-xl shadow-md transition-all gap-2">
                        Buat Janji Sekarang <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kontak Kanan -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 w-full lg:w-auto z-10 bg-white/60 p-5 rounded-2xl backdrop-blur-sm border border-white/40">
            <div class="flex items-center gap-3">
                <div class="text-medical-teal text-lg"><i class="fa-solid fa-phone"></i></div>
                <div>
                    <h5 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Telepon / WhatsApp</h5>
                    <p class="text-xs font-bold text-slate-800">(021) 1234 5678</p>
                </div>
            </div>
            <div class="flex items-center gap-3 border-t sm:border-t-0 sm:border-x border-slate-200/60 py-2 sm:py-0 sm:px-4">
                <div class="text-medical-teal text-lg"><i class="fa-regular fa-envelope"></i></div>
                <div>
                    <h5 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email</h5>
                    <p class="text-xs font-bold text-slate-800">info@klinikumum.id</p>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-medical-teal text-lg"><i class="fa-regular fa-clock"></i></div>
                <div>
                    <h5 class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jam Operasional</h5>
                    <p class="text-xs font-bold text-slate-800">Senin - Sabtu: 08.00 - 17.00</p>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection
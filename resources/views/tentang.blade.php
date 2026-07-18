@extends('layouts.public')

@section('title', 'Tentang Kami - Klinik Umum')

@section('content')
<!-- ================= HERO SECTION ================= -->
<header class="relative bg-gradient-to-r from-[#eaf4f6] via-[#f7fbfb] to-white overflow-hidden min-h-[480px] flex items-center">
  <div class="max-w-7xl mx-auto px-6 lg:px-8 w-full py-12 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">

    <!-- Left Content -->
    <div class="lg:col-span-5 space-y-6">
      <span class="inline-flex items-center gap-2 bg-teal-50 border border-teal-100 text-medical-teal text-xs font-bold px-3 py-1.5 rounded-full shadow-sm">
        <i class="fa-solid fa-circle-info"></i> TENTANG KAMI
      </span>
      <h1 class="text-4xl sm:text-5xl font-black text-medical-navy tracking-tight leading-tight">
        Tentang<br><span class="text-medical-teal">Klinik Umum</span>
      </h1>
      <p class="text-slate-500 text-sm sm:text-base font-medium leading-relaxed max-w-xl">
        Kami hadir untuk memberikan pelayanan kesehatan berkualitas dengan mengutamakan keselamatan, kenyamanan, dan kepuasan pasien serta keluarga.
      </p>

      <!-- Mini Badges Interaktif -->
      <div class="pt-2 grid grid-cols-3 gap-3">
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-users"></i></div>
          <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Pasien<br><span class="text-slate-400 font-medium">Adalah Prioritas</span></span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-shield-halved"></i></div>
          <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Pelayanan<br><span class="text-slate-400 font-medium">Profesional</span></span>
        </div>
        <div class="flex items-center gap-2">
          <div class="w-8 h-8 rounded-lg bg-teal-50 text-medical-teal flex items-center justify-center text-xs shadow-sm"><i class="fa-solid fa-heart-pulse"></i></div>
          <span class="text-[10px] font-extrabold text-medical-navy leading-tight">Sehat Bersama,<br><span class="text-slate-400 font-medium">Hidup Berkualitas</span></span>
        </div>
      </div>
    </div>

    <!-- Right Content Backdrop: Lobi / Resepsionis Klinik Modern -->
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

<!-- ================= VISI, MISI & NILAI KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 pt-20 pb-12">
  <div class="text-center space-y-2 mb-16">
    <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
      <span>—</span>
      <h4>Visi, Misi & Nilai Kami</h4> <span>—</span>
    </div>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Visi -->
    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm flex flex-col group hover:shadow-md transition-all">
      <div class="w-12 h-12 rounded-2xl bg-teal-50 text-medical-teal flex items-center justify-center text-xl mb-6">
        <i class="fa-regular fa-eye"></i>
      </div>
      <h3 class="font-black text-medical-navy text-base mb-4">Visi</h3>
      <p class="text-xs text-slate-500 leading-relaxed font-medium">
        Menjadi klinik pilihan utama masyarakat dengan pelayanan kesehatan yang berkualitas, terpercaya, dan terjangkau.
      </p>
    </div>

    <!-- Misi -->
    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm flex flex-col group hover:shadow-md transition-all">
      <div class="w-12 h-12 rounded-2xl bg-[#008b9c]/10 text-medical-teal flex items-center justify-center text-xl mb-6">
        <i class="fa-solid fa-list-check"></i>
      </div>
      <h3 class="font-black text-medical-navy text-base mb-4">Misi</h3>
      <ul class="space-y-3.5 text-xs text-slate-500 font-medium">
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Memberikan pelayanan kesehatan secara profesional dan sesuai standar.</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Meningkatkan kualitas sumber daya manusia dan fasilitas kesehatan.</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Mengutamakan kepuasan pasien dengan pelayanan yang ramah dan berempati.</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Berperan aktif dalam meningkatkan derajat kesehatan masyarakat.</span>
        </li>
      </ul>
    </div>

    <!-- Nilai Kami -->
    <div class="bg-white p-8 rounded-3xl border border-slate-100 shadow-sm flex flex-col group hover:shadow-md transition-all">
      <div class="w-12 h-12 rounded-2xl bg-[#008b9c]/10 text-medical-teal flex items-center justify-center text-xl mb-6">
        <i class="fa-regular fa-gem"></i>
      </div>
      <h3 class="font-black text-medical-navy text-base mb-4">Nilai Kami</h3>
      <ul class="space-y-3.5 text-xs text-slate-500 font-medium">
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Integritas dalam setiap tindakan</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Profesional dalam pelayanan</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Empati terhadap pasien</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Kolaborasi dalam bekerja</span>
        </li>
        <li class="flex items-start gap-2.5">
          <i class="fa-solid fa-check text-medical-teal mt-0.5"></i>
          <span>Inovasi untuk pelayanan yang lebih baik</span>
        </li>
      </ul>
    </div>
  </div>
</section>

<!-- ================= TIM KAMI ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-16">
  <div class="text-center space-y-2 mb-12">
    <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
      <span>—</span>
      <h4>Tim Kami</h4> <span>—</span>
    </div>
    <p class="text-slate-400 text-xs sm:text-sm">Profesional berpengalaman yang siap memberikan pelayanan terbaik untuk Anda.</p>
  </div>

  <div class="bg-gradient-to-r from-[#e8f2ff] to-[#f4f8ff] border border-[#d2e4f7] rounded-[32px] overflow-hidden grid grid-cols-1 lg:grid-cols-12 items-center gap-8 p-8 lg:p-0">

    <!-- Tim Dokter Image Banner -->
    <div class="lg:col-span-6 h-full min-h-[360px] overflow-hidden group/img">
      <img src="{{ asset('images/tim.jpg') }}"
        alt="Tim Medis Profesional Klinik Umum"
        class="w-full h-full object-cover rounded-2xl lg:rounded-none transition-transform duration-500 group-hover/img:scale-102">
    </div>

    <!-- Teks Penjelasan Tim -->
    <div class="lg:col-span-6 p-4 lg:p-12 space-y-4">
      <h3 class="text-2xl font-black text-[#0c2e56] leading-tight">
        Tenaga Medis Profesional<br>dan Berpengalaman
      </h3>
      <p class="text-xs sm:text-sm text-slate-500 font-medium leading-relaxed">
        Kami memiliki tim dokter dan tenaga medis yang kompeten di bidangnya, siap memberikan pelayanan kesehatan terbaik dengan penuh kepedulian dan dedikasi tinggi.
      </p>
      <div class="pt-2">
        <a href="{{ route('layanan') }}" class="inline-flex items-center bg-[#008b9c] hover:bg-[#007280] text-white font-bold text-xs px-6 py-3 rounded-xl shadow-md transition-all gap-2">
          Lihat Layanan Kami <i class="fa-solid fa-arrow-right text-[10px]"></i>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- ================= MENGAPA MEMILIH KAMI? ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-12">
  <div class="text-center space-y-2 mb-16">
    <div class="flex items-center justify-center gap-2 text-medical-teal font-bold text-sm">
      <span>—</span>
      <h4>Mengapa Memilih Kami?</h4> <span>—</span>
    </div>
  </div>

  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
    <!-- Pilar 1 -->
    <div class="text-center flex flex-col items-center group">
      <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-xl shadow-sm transition-transform group-hover:scale-105">
        <i class="fa-regular fa-square-check"></i>
      </div>
      <h4 class="font-extrabold text-medical-navy text-xs mt-5">Pelayanan Berkualitas</h4>
      <p class="text-[10px] text-slate-400 mt-2 leading-relaxed max-w-[200px]">Kami berkomitmen memberikan pelayanan kesehatan terbaik sesuai standar medis.</p>
    </div>

    <!-- Pilar 2 -->
    <div class="text-center flex flex-col items-center group">
      <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-xl shadow-sm transition-transform group-hover:scale-105">
        <i class="fa-solid fa-user-user"></i>
      </div>
      <h4 class="font-extrabold text-medical-navy text-xs mt-5">Tenaga Profesional</h4>
      <p class="text-[10px] text-slate-400 mt-2 leading-relaxed max-w-[200px]">Dokter dan tenaga medis berpengalaman serta terus meningkatkan kompetensi secara berkelanjutan.</p>
    </div>

    <!-- Pilar 3 -->
    <div class="text-center flex flex-col items-center group">
      <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-xl shadow-sm transition-transform group-hover:scale-105">
        <i class="fa-solid fa-hand-holding-medical"></i>
      </div>
      <h4 class="font-extrabold text-medical-navy text-xs mt-5">Fasilitas Modern</h4>
      <p class="text-[10px] text-slate-400 mt-2 leading-relaxed max-w-[200px]">Dilengkapi peralatan medis modern untuk menunjang diagnosis dan penanganan yang akurat.</p>
    </div>

    <!-- Pilar 4 -->
    <div class="text-center flex flex-col items-center group">
      <div class="w-14 h-14 rounded-full bg-teal-50 border border-teal-100 text-medical-teal flex items-center justify-center text-xl shadow-sm transition-transform group-hover:scale-105">
        <i class="fa-regular fa-clock"></i>
      </div>
      <h4 class="font-extrabold text-medical-navy text-xs mt-5">Pelayanan Cepat</h4>
      <p class="text-[10px] text-slate-400 mt-2 leading-relaxed max-w-[200px]">Proses pelayanan yang efisien agar Anda mendapatkan penanganan dengan cepat dan tepat.</p>
    </div>
  </div>
</section>

<!-- ================= SLIM BANNER INFO BAWAH ================= -->
<section class="max-w-7xl mx-auto px-6 lg:px-8 py-8 mb-16">
  <div class="relative bg-gradient-to-r from-slate-50 to-white rounded-[24px] p-6 flex flex-col lg:flex-row items-center justify-between gap-6 border border-slate-100 shadow-sm overflow-hidden">

    <!-- Ilustrasi / Teks Kiri -->
    <div class="flex items-center gap-5 w-full lg:w-auto justify-center lg:justify-start">
      <div class="w-12 h-12 text-medical-teal text-3xl hidden sm:flex items-center justify-center">
        <i class="fa-regular fa-calendar-check"></i>
      </div>
      <div class="text-center lg:text-left">
        <h4 class="text-sm font-black text-medical-navy">Kesehatan Anda, Prioritas Kami</h4>
        <p class="text-[10px] text-slate-400 mt-0.5 font-medium">Percayakan kesehatan Anda dan keluarga kepada kami.</p>
      </div>
    </div>

    <!-- Grid Info Kontak Kanan -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 w-full lg:w-auto p-4 bg-white rounded-xl border border-slate-100">
      <div class="flex items-center gap-3">
        <div class="text-medical-teal text-base"><i class="fa-regular fa-clock"></i></div>
        <div>
          <h5 class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Jam Operasional</h5>
          <p class="text-xs font-bold text-slate-800">Senin - Sabtu<br>08.00 - 17.00 WIB</p>
        </div>
      </div>
      <div class="flex items-center gap-3 border-t sm:border-t-0 sm:border-x border-slate-100 py-2 sm:py-0 sm:px-4">
        <div class="text-medical-teal text-base"><i class="fa-solid fa-phone"></i></div>
        <div>
          <h5 class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Hubungi Kami</h5>
          <p class="text-xs font-bold text-slate-800">(021) 1234 5678</p>
        </div>
      </div>
      <div class="flex items-center gap-3">
        <div class="text-medical-teal text-base"><i class="fa-regular fa-envelope"></i></div>
        <div>
          <h5 class="text-[9px] font-bold text-slate-400 uppercase tracking-wider">Email Kami</h5>
          <p class="text-xs font-bold text-slate-800">info@klinikumum.id</p>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection
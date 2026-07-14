@extends('layouts.public')

@section('title', 'Fitur')

@push('styles')
.fitur-hero{ padding:56px 0 40px; }
.fitur-hero-grid{ display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; }
.fitur-badge{ display:inline-block; background:#EFF6FF; color:#2563EB; font-size:12px; font-weight:700; padding:6px 14px; border-radius:999px; margin-bottom:18px; letter-spacing:.3px; }
.fitur-hero h1{ font-size:38px; font-weight:800; color:#0F172A; line-height:1.25; margin-bottom:16px; }
.fitur-hero h1 .accent{ color:#2563EB; }
.fitur-hero p.desc{ font-size:14.5px; color:#64748B; line-height:1.7; max-width:480px; }
.fitur-hero-visual{ position:relative; min-height:340px; display:flex; align-items:center; justify-content:center; }
.fitur-hero-visual .ph{ width:100%; height:340px; }
@media (max-width:960px){ .fitur-hero-grid{ grid-template-columns:1fr; } }

.feature-grid{ display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
@media (max-width:960px){ .feature-grid{ grid-template-columns:repeat(2, 1fr); } }
@media (max-width:560px){ .feature-grid{ grid-template-columns:1fr; } }
.feature-card{ background:#fff; border:1px solid #EEF2F7; border-radius:16px; padding:26px; text-align:center; transition:box-shadow .15s, transform .15s; }
.feature-card:hover{ box-shadow:0 12px 30px rgba(15,23,42,.08); transform:translateY(-3px); }
.feature-ico{ width:56px; height:56px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:22px; margin:0 auto 16px; }
.feature-ico.green{ background:#F0FDF4; color:#16A34A; }
.feature-ico.blue{ background:#EFF6FF; color:#2563EB; }
.feature-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.feature-ico.orange{ background:#FFF7ED; color:#EA580C; }
.feature-ico.red{ background:#FEF2F2; color:#EF4444; }
.feature-ico.teal{ background:#F0FDFA; color:#0D9488; }
.feature-ico.indigo{ background:#EEF2FF; color:#4F46E5; }
.feature-ico.violet{ background:#F5F3FF; color:#8B5CF6; }
.feature-card h3{ font-size:15px; font-weight:700; color:#0F172A; margin-bottom:8px; }
.feature-card p{ font-size:12.5px; color:#64748B; line-height:1.6; margin-bottom:14px; }
.feature-link{ font-size:12.5px; font-weight:700; color:#2563EB; display:inline-flex; align-items:center; gap:6px; }
.feature-link:hover{ gap:9px; }

.role-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; }
@media (max-width:860px){ .role-grid{ grid-template-columns:1fr; } }
.role-card{ border-radius:16px; padding:26px; display:flex; flex-direction:column; gap:16px; }
.role-card.admin{ background:#EFF6FF; }
.role-card.dokter{ background:#F0FDF4; }
.role-card.pasien{ background:#F5F3FF; }
.role-card .ph{ height:160px; border:none; }
.role-card h4{ font-size:16px; font-weight:800; }
.role-card.admin h4{ color:#1D4ED8; }
.role-card.dokter h4{ color:#15803D; }
.role-card.pasien h4{ color:#7C3AED; }
.role-list{ list-style:none; display:flex; flex-direction:column; gap:8px; }
.role-list li{ font-size:13px; color:#334155; display:flex; align-items:center; gap:8px; }
.role-list li i{ color:#16A34A; font-size:12px; }
.role-btn{ align-self:flex-start; display:inline-flex; align-items:center; gap:8px; color:#fff; font-size:13px; font-weight:700; padding:9px 18px; border-radius:8px; }
.role-card.admin .role-btn{ background:#2563EB; }
.role-card.dokter .role-btn{ background:#16A34A; }
.role-card.pasien .role-btn{ background:#7C3AED; }

.why-row{ display:grid; grid-template-columns:repeat(4, 1fr); gap:24px; text-align:center; }
@media (max-width:760px){ .why-row{ grid-template-columns:repeat(2, 1fr); } }
.why-row-ico{ width:60px; height:60px; border-radius:50%; background:#EFF6FF; color:#2563EB; display:flex; align-items:center; justify-content:center; font-size:22px; margin:0 auto 14px; }
.why-row h4{ font-size:14.5px; font-weight:700; color:#0F172A; margin-bottom:6px; }
.why-row p{ font-size:12.5px; color:#64748B; line-height:1.6; }

.fitur-cta{ background:linear-gradient(120deg,#2563EB,#1D4ED8); border-radius:20px; padding:36px 40px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap; position:relative; overflow:hidden; }
.fitur-cta:before{ content:''; position:absolute; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.06); right:-50px; top:-70px; }
.fitur-cta-left{ position:relative; z-index:1; max-width:460px; }
.fitur-cta-left h3{ color:#fff; font-size:22px; font-weight:800; margin-bottom:8px; }
.fitur-cta-left p{ color:#DBEAFE; font-size:13.5px; }
.fitur-cta-actions{ display:flex; gap:12px; position:relative; z-index:1; }
.btn-white{ background:#fff; color:#2563EB; }
.btn-white:hover{ background:#EFF6FF; }
.btn-ghost-white{ background:transparent; border:1.5px solid rgba(255,255,255,.6); color:#fff; }
.btn-ghost-white:hover{ background:rgba(255,255,255,.1); }
.fitur-cta-visual{ position:relative; z-index:1; width:150px; }
.fitur-cta-visual .ph{ height:150px; background:rgba(255,255,255,.08); border-color:rgba(255,255,255,.3); color:#fff; }
@endpush

@section('content')

{{-- ===== HERO FITUR ===== --}}
<section class="fitur-hero">
  <div class="container">
    <div class="fitur-hero-grid">
      <div>
        <span class="fitur-badge">FITUR UNGGULAN</span>
        <h1>Fitur Lengkap untuk Layanan Kesehatan yang <span class="accent">Lebih Baik</span></h1>
        <p class="desc">Klinik Sehat menghadirkan berbagai fitur modern yang dirancang untuk memudahkan pasien, dokter, dan admin dalam mengelola layanan kesehatan secara terintegrasi.</p>
      </div>
      <div class="fitur-hero-visual">
        @if(file_exists(public_path('images/fitur-dashboard-mockup.png')))
          <img src="{{ asset('images/fitur-dashboard-mockup.png') }}" alt="Tampilan dashboard Klinik Sehat">
        @else
          <div class="ph"><i class="fa-solid fa-display"></i><span>images/fitur-dashboard-mockup.png</span></div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- ===== FITUR SISTEM ===== --}}
<section>
  <div class="container">
    <div class="section-title" style="margin-bottom:40px;">Fitur Sistem Informasi Klinik Sehat</div>

    <div class="feature-grid">
      <div class="feature-card">
        <div class="feature-ico green"><i class="fa-solid fa-user-plus"></i></div>
        <h3>Pendaftaran Online</h3>
        <p>Daftar konsultasi kapan saja dan di mana saja tanpa harus datang ke klinik.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico blue"><i class="fa-regular fa-calendar"></i></div>
        <h3>Jadwal Dokter</h3>
        <p>Lihat jadwal dokter secara real-time dan pilih jadwal konsultasi sesuai kebutuhan.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico purple"><i class="fa-solid fa-folder-open"></i></div>
        <h3>Rekam Medis Digital</h3>
        <p>Akses riwayat kesehatan Anda dengan aman, terorganisir, dan mudah kapan saja.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico orange"><i class="fa-regular fa-credit-card"></i></div>
        <h3>Pembayaran Online</h3>
        <p>Lakukan pembayaran secara online dengan aman, cepat, dan terverifikasi.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico red"><i class="fa-solid fa-bell"></i></div>
        <h3>Notifikasi & Pengingat</h3>
        <p>Dapatkan pengingat jadwal konsultasi, pembayaran, dan informasi penting lainnya.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico teal"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Keamanan Data</h3>
        <p>Data pribadi dan medis Anda dilindungi dengan sistem keamanan berlapis.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico indigo"><i class="fa-solid fa-chart-line"></i></div>
        <h3>Laporan & Statistik</h3>
        <p>Kelola data pasien, transaksi, dan layanan dalam bentuk laporan yang informatif.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
      <div class="feature-card">
        <div class="feature-ico violet"><i class="fa-solid fa-users"></i></div>
        <h3>Multi Role Access</h3>
        <p>Sistem dengan akses berbeda untuk Admin, Dokter, dan Pasien.</p>
        <a href="#" class="feature-link">Pelajari lebih lanjut <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

{{-- ===== DIRANCANG UNTUK SETIAP PENGGUNA ===== --}}
<section style="background:#F8FAFC;">
  <div class="container">
    <div class="section-title" style="margin-bottom:40px;">Dirancang untuk Setiap Pengguna</div>

    <div class="role-grid">
      <div class="role-card admin">
        @if(file_exists(public_path('images/fitur-avatar-admin.png')))
          <img src="{{ asset('images/fitur-avatar-admin.png') }}" alt="Ilustrasi Admin" style="height:160px; object-fit:contain;">
        @else
          <div class="ph"><i class="fa-solid fa-user-tie"></i><span>images/fitur-avatar-admin.png</span></div>
        @endif
        <h4>Untuk Admin</h4>
        <ul class="role-list">
          <li><i class="fa-solid fa-circle-check"></i> Kelola data pasien, dokter, dan layanan</li>
          <li><i class="fa-solid fa-circle-check"></i> Manajemen jadwal dan pendaftaran</li>
          <li><i class="fa-solid fa-circle-check"></i> Laporan dan statistik lengkap</li>
        </ul>
        <a href="{{ route('register') }}" class="role-btn">Pelajari Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="role-card dokter">
        @if(file_exists(public_path('images/fitur-avatar-dokter.png')))
          <img src="{{ asset('images/fitur-avatar-dokter.png') }}" alt="Ilustrasi Dokter" style="height:160px; object-fit:contain;">
        @else
          <div class="ph"><i class="fa-solid fa-user-doctor"></i><span>images/fitur-avatar-dokter.png</span></div>
        @endif
        <h4>Untuk Dokter</h4>
        <ul class="role-list">
          <li><i class="fa-solid fa-circle-check"></i> Kelola jadwal praktik dengan mudah</li>
          <li><i class="fa-solid fa-circle-check"></i> Akses rekam medis pasien</li>
          <li><i class="fa-solid fa-circle-check"></i> Catat diagnosa dan tindakan medis</li>
        </ul>
        <a href="{{ route('register') }}" class="role-btn">Pelajari Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="role-card pasien">
        @if(file_exists(public_path('images/fitur-avatar-pasien.png')))
          <img src="{{ asset('images/fitur-avatar-pasien.png') }}" alt="Ilustrasi Pasien" style="height:160px; object-fit:contain;">
        @else
          <div class="ph"><i class="fa-solid fa-user"></i><span>images/fitur-avatar-pasien.png</span></div>
        @endif
        <h4>Untuk Pasien</h4>
        <ul class="role-list">
          <li><i class="fa-solid fa-circle-check"></i> Daftar dan booking secara online</li>
          <li><i class="fa-solid fa-circle-check"></i> Lihat riwayat kesehatan sendiri</li>
          <li><i class="fa-solid fa-circle-check"></i> Pembayaran praktis dan aman</li>
        </ul>
        <a href="{{ route('register') }}" class="role-btn">Pelajari Selengkapnya <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </div>
</section>

{{-- ===== MENGAPA MEMILIH ===== --}}
<section>
  <div class="container">
    <div class="section-title" style="margin-bottom:40px;">Mengapa Memilih Sistem Klinik Sehat?</div>

    <div class="why-row">
      <div>
        <div class="why-row-ico"><i class="fa-solid fa-shield-halved"></i></div>
        <h4>Terpercaya</h4>
        <p>Sistem aman dan terpercaya untuk melindungi data Anda.</p>
      </div>
      <div>
        <div class="why-row-ico"><i class="fa-solid fa-bolt"></i></div>
        <h4>Cepat & Efisien</h4>
        <p>Proses yang cepat, mudah, dan efisien untuk semua kebutuhan.</p>
      </div>
      <div>
        <div class="why-row-ico"><i class="fa-regular fa-face-smile"></i></div>
        <h4>Mudah Digunakan</h4>
        <p>Antarmuka yang intuitif dan nyaman digunakan semua pengguna.</p>
      </div>
      <div>
        <div class="why-row-ico"><i class="fa-solid fa-headset"></i></div>
        <h4>Dukungan 24/7</h4>
        <p>Tim support siap membantu Anda kapan saja.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== CTA BANNER ===== --}}
<section style="padding-top:0;">
  <div class="container">
    <div class="fitur-cta">
      <div class="fitur-cta-left">
        <h3>Nikmati kemudahan layanan kesehatan dengan fitur lengkap dan terintegrasi</h3>
        <p>Bergabung sekarang dan rasakan pengalaman terbaik bersama kami.</p>
        <div class="fitur-cta-actions" style="margin-top:18px;">
          <a href="{{ route('register') }}" class="btn btn-white">Daftar Sekarang</a>
          <a href="{{ route('fitur') }}" class="btn btn-ghost-white">Pelajari Lebih Lanjut</a>
        </div>
      </div>
      <div class="fitur-cta-visual">
        @if(file_exists(public_path('images/fitur-cta-phone.png')))
          <img src="{{ asset('images/fitur-cta-phone.png') }}" alt="Ilustrasi keamanan aplikasi">
        @else
          <div class="ph"><i class="fa-solid fa-mobile-screen"></i><span>images/fitur-cta-phone.png</span></div>
        @endif
      </div>
    </div>
  </div>
</section>

@endsection
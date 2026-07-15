@extends('layouts.public')

@section('title', 'Beranda')

@push('styles')
/* ===== HERO ===== */
.hero{ padding:56px 0 40px; overflow:hidden; }
.hero-grid{ display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; }
.eyebrow{ display:inline-flex; align-items:center; gap:8px; background:#F0FDF4; color:#15803D; font-size:12.5px; font-weight:700; padding:6px 14px; border-radius:999px; margin-bottom:20px; }
.eyebrow i{ font-size:6px; }
.hero h1{ font-size:42px; font-weight:800; color:#0F172A; line-height:1.22; margin-bottom:18px; }
.hero h1 .accent{ color:#2563EB; }
.hero p.desc{ font-size:15px; color:#64748B; max-width:460px; margin-bottom:28px; line-height:1.7; }
.hero-cta{ display:flex; gap:14px; margin-bottom:34px; flex-wrap:wrap; }
.btn-lg{ padding:13px 26px; font-size:15px; border-radius:10px; }
.hero-points{ display:flex; flex-wrap:wrap; gap:26px; }
.hero-point{ display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600; color:#334155; }
.hero-point .hp-ico{ width:34px; height:34px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:14px; flex-shrink:0; }
.hero-point .hp-ico.green{ background:#F0FDF4; color:#16A34A; }
.hero-point .hp-ico.blue{ background:#EFF6FF; color:#2563EB; }
.hero-point .hp-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.hero-point .hp-ico.orange{ background:#FFF7ED; color:#EA580C; }

/* Hero visual (mockup dashboard, bukan foto asli) */
.hero-visual{ position:relative; display:flex; align-items:center; justify-content:center; min-height:420px; }
.hero-blob{ position:absolute; inset:0; margin:auto; width:400px; height:400px; border-radius:50%; background:radial-gradient(circle at 40% 30%, #DBEAFE 0%, #EFF6FF 55%, transparent 75%); }
.hero-illustration{ position:relative; width:100%; max-width:460px; min-height:300px; display:flex; align-items:center; justify-content:center; }
.hero-illustration .ph{ height:300px; width:100%; }

.hero-card-main{
position:relative; width:250px; background:#fff; border-radius:16px; padding:18px;
box-shadow:0 20px 45px rgba(15,23,42,.14); border:1px solid #F1F5F9; z-index:2;
}
.hero-card-main .hc-title{ display:flex; align-items:center; justify-content:space-between; font-size:13px; font-weight:700; color:#0F172A; margin-bottom:14px; }
.hero-card-main .hc-title i{ color:#94A3B8; font-size:11px; }
.hc-row{ display:flex; align-items:center; gap:10px; padding:9px 0; border-bottom:1px solid #F8FAFC; }
.hc-row:last-child{ border-bottom:none; }
.hc-row .hc-ico{ width:32px; height:32px; border-radius:9px; display:flex; align-items:center; justify-content:center; font-size:12px; flex-shrink:0; }
.hc-row .hc-ico.blue{ background:#EFF6FF; color:#2563EB; }
.hc-row .hc-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.hc-row .hc-ico.green{ background:#F0FDF4; color:#16A34A; }
.hc-row .hc-ico.orange{ background:#FFF7ED; color:#EA580C; }
.hc-row .hc-t{ font-size:12px; font-weight:700; color:#1E293B; }
.hc-row .hc-s{ font-size:10.5px; color:#94A3B8; }
.hc-row.done i.fa-check-circle{ margin-left:auto; color:#16A34A; }

.float-card{ position:absolute; background:#fff; border-radius:14px; padding:12px 16px; box-shadow:0 12px 30px rgba(15,23,42,.12); display:flex; align-items:center; gap:12px; z-index:3; max-width:200px; }
.float-card-1{ top:6px; right:-10px; }
.float-card-1 .fc-ico{ width:38px; height:38px; border-radius:50%; background:#FEF2F2; color:#EF4444; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.float-card-2{ bottom:6px; left:-16px; }
.float-card-2 .fc-ico{ width:34px; height:34px; border-radius:50%; background:#DCFCE7; color:#16A34A; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
.fc-t{ font-size:12px; font-weight:700; color:#0F172A; }
.fc-s{ font-size:11px; color:#94A3B8; }

/* ===== STATS BAR ===== */
.stats-bar{
background:#fff; border:1px solid #EEF2F7; border-radius:18px; box-shadow:0 6px 24px rgba(15,23,42,.05);
display:flex; align-items:center; justify-content:space-around; padding:26px 20px; margin-top:10px; flex-wrap:wrap; gap:20px;
}
.stat-item{ display:flex; align-items:center; gap:14px; }
.stat-ico{ width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.stat-ico.blue{ background:#EFF6FF; color:#2563EB; }
.stat-ico.green{ background:#F0FDF4; color:#16A34A; }
.stat-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.stat-ico.amber{ background:#FFFBEB; color:#D97706; }
.stat-num{ font-size:24px; font-weight:800; color:#0F172A; line-height:1.2; }
.stat-label{ font-size:12.5px; color:#64748B; font-weight:500; }

/* ===== WHY CHOOSE US ===== */
.why-grid{ display:grid; grid-template-columns:repeat(3, 1fr); gap:20px; }
@media (max-width:960px){ .why-grid{ grid-template-columns:repeat(2, 1fr); } }
@media (max-width:600px){ .why-grid{ grid-template-columns:1fr; } }
.why-card{ background:#fff; border:1px solid #EEF2F7; border-radius:16px; padding:26px; transition:box-shadow .15s, transform .15s; }
.why-card:hover{ box-shadow:0 12px 30px rgba(15,23,42,.08); transform:translateY(-3px); }
.why-ico{ width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; margin-bottom:18px; }
.why-ico.blue{ background:#EFF6FF; color:#2563EB; }
.why-ico.green{ background:#F0FDF4; color:#16A34A; }
.why-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.why-ico.orange{ background:#FFF7ED; color:#EA580C; }
.why-ico.teal{ background:#F0FDFA; color:#0D9488; }
.why-ico.indigo{ background:#EEF2FF; color:#4F46E5; }
.why-card h3{ font-size:15.5px; font-weight:700; color:#0F172A; margin-bottom:8px; }
.why-card p{ font-size:13px; color:#64748B; line-height:1.6; }

/* ===== ALUR PELAYANAN ===== */
.alur-section{ background:#F8FAFC; }
.alur-grid{ display:grid; grid-template-columns:repeat(4, 1fr); gap:34px 20px; position:relative; }
@media (max-width:860px){ .alur-grid{ grid-template-columns:repeat(2, 1fr); } }
@media (max-width:480px){ .alur-grid{ grid-template-columns:1fr; } }
.alur-item{ text-align:center; position:relative; }
.alur-circle{
width:64px; height:64px; border-radius:50%; background:#fff; border:2px solid #DBEAFE; color:#2563EB;
display:flex; align-items:center; justify-content:center; font-size:20px; margin:0 auto 14px; position:relative; z-index:2;
}
.alur-num{ position:absolute; top:-6px; left:50%; transform:translateX(-50%); background:#2563EB; color:#fff; font-size:10px; font-weight:800; width:22px; height:22px; border-radius:50%; display:flex; align-items:center; justify-content:center; z-index:3; }
.alur-item h4{ font-size:13.5px; font-weight:700; color:#0F172A; margin-bottom:5px; }
.alur-item p{ font-size:11.5px; color:#64748B; line-height:1.5; max-width:150px; margin-inline:auto; }

/* ===== DOKTER KAMI ===== */
.dokter-header{ display:flex; align-items:center; justify-content:space-between; margin-bottom:30px; }
.dokter-header h2{ font-size:22px; font-weight:800; color:#0F172A; }
.dokter-grid{ display:grid; grid-template-columns:repeat(4, 1fr); gap:20px; }
@media (max-width:860px){ .dokter-grid{ grid-template-columns:repeat(2, 1fr); } }
@media (max-width:480px){ .dokter-grid{ grid-template-columns:1fr; } }
.dokter-card{ background:#fff; border:1px solid #EEF2F7; border-radius:16px; padding:18px; text-align:center; transition:box-shadow .15s, transform .15s; }
.dokter-card:hover{ box-shadow:0 12px 30px rgba(15,23,42,.08); transform:translateY(-3px); }
.dokter-avatar{ width:78px; height:78px; border-radius:50%; margin:0 auto 14px; object-fit:cover; }
.dokter-card h4{ font-size:14.5px; font-weight:700; color:#0F172A; }
.dokter-spesialis{ font-size:12.5px; color:#2563EB; font-weight:600; margin:2px 0 8px; }
.dokter-rating{ font-size:12px; color:#F59E0B; font-weight:700; margin-bottom:10px; }
.dokter-rating span{ color:#94A3B8; font-weight:500; }
.dokter-jadwal{ font-size:11.5px; color:#64748B; margin-bottom:16px; line-height:1.5; min-height:32px; }
.btn-jadwal{ display:block; width:100%; padding:8px; border-radius:8px; border:1px solid #BFDBFE; color:#2563EB; font-size:12.5px; font-weight:700; text-align:center; }
.btn-jadwal:hover{ background:#EFF6FF; }
.dokter-empty{ text-align:center; padding:40px; color:#94A3B8; grid-column:1 / -1; }

/* ===== CTA BANNER ===== */
.cta-banner{
background:linear-gradient(120deg, #2563EB, #1D4ED8); border-radius:20px;
padding:38px 44px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap;
position:relative; overflow:hidden;
}
.cta-banner:before{ content:''; position:absolute; width:220px; height:220px; border-radius:50%; background:rgba(255,255,255,.06); right:-60px; top:-80px; }
.cta-left{ display:flex; align-items:center; gap:18px; position:relative; z-index:1; }
.cta-ico{ width:56px; height:56px; border-radius:14px; background:rgba(255,255,255,.15); color:#fff; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; }
.cta-left .tag{ color:#BFDBFE; font-size:12px; font-weight:700; text-transform:uppercase; letter-spacing:.5px; }
.cta-left h3{ color:#fff; font-size:22px; font-weight:800; margin:4px 0 6px; }
.cta-left p{ color:#DBEAFE; font-size:13.5px; }
.cta-actions{ display:flex; gap:12px; align-items:center; position:relative; z-index:1; }
.btn-white{ background:#fff; color:#2563EB; }
.btn-white:hover{ background:#EFF6FF; }
.btn-ghost-white{ background:transparent; border:1px solid rgba(255,255,255,.5); color:#fff; }
.btn-ghost-white:hover{ background:rgba(255,255,255,.1); }
.cta-arrow{ width:42px; height:42px; border-radius:50%; background:rgba(255,255,255,.15); color:#fff; display:flex; align-items:center; justify-content:center; }
@endpush

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
  <div class="container">
    <div class="hero-grid">
      <div>
        <div class="eyebrow"><i class="fa-solid fa-circle"></i> Pelayanan Kesehatan Modern</div>
        <h1>Kesehatan Anda,<br><span class="accent">Prioritas</span> Kami</h1>
        <p class="desc">Sistem Informasi Klinik Umum yang memudahkan Anda mengakses layanan kesehatan secara cepat, aman, dan terpercaya.</p>

        <div class="hero-cta">
          <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></a>
          <a href="{{ route('fitur') }}" class="btn btn-outline btn-lg">Pelajari Lebih Lanjut <i class="fa-solid fa-arrow-right"></i></a>
        </div>

        <div class="hero-points">
          <div class="hero-point">
            <div class="hp-ico green"><i class="fa-solid fa-user-plus"></i></div> Pendaftaran Online
          </div>
          <div class="hero-point">
            <div class="hp-ico blue"><i class="fa-solid fa-folder-open"></i></div> Rekam Medis Digital
          </div>
          <div class="hero-point">
            <div class="hp-ico purple"><i class="fa-solid fa-user-doctor"></i></div> Dokter Profesional
          </div>
          <div class="hero-point">
            <div class="hp-ico orange"><i class="fa-regular fa-credit-card"></i></div> Pembayaran Aman
          </div>
        </div>
      </div>

      {{-- Visual hero: mockup dashboard --}}
      <div class="hero-visual">
        <div class="hero-blob"></div>

        <div class="hero-illustration">
          @if(file_exists(public_path('images/hero-konsultasi.png')))
          <img src="{{ asset('images/hero-konsultasi.png') }}" alt="Dokter berkonsultasi dengan pasien" style="position:relative; z-index:1;">
          @else
          <div class="hero-card-main">
            <div class="hc-title">Dashboard Pasien <i class="fa-solid fa-arrow-right"></i></div>
            <div class="hc-row">
              <div class="hc-ico blue"><i class="fa-regular fa-calendar"></i></div>
              <div>
                <div class="hc-t">Jadwal Dokter</div>
                <div class="hc-s">12 Jan 2024</div>
              </div>
            </div>
            <div class="hc-row">
              <div class="hc-ico purple"><i class="fa-solid fa-folder-open"></i></div>
              <div>
                <div class="hc-t">Rekam Medis</div>
                <div class="hc-s">Aman &amp; Digital</div>
              </div>
            </div>
            <div class="hc-row done">
              <div class="hc-ico green"><i class="fa-solid fa-check"></i></div>
              <div>
                <div class="hc-t">Pembayaran</div>
                <div class="hc-s">Berhasil</div>
              </div>
              <i class="fa-solid fa-check-circle"></i>
            </div>
            <div class="hc-row">
              <div class="hc-ico orange"><i class="fa-solid fa-bell"></i></div>
              <div>
                <div class="hc-t">Notifikasi</div>
                <div class="hc-s">Pengingat</div>
              </div>
            </div>
          </div>
          @endif

          <div class="float-card float-card-1">
            <div class="fc-ico"><i class="fa-solid fa-heart-pulse"></i></div>
            <div>
              <div class="fc-t">Cek Kesehatan Rutin</div>
              <div class="fc-s">Buat Hidup Lebih Berkualitas</div>
            </div>
          </div>

          <div class="float-card float-card-2">
            <div class="fc-ico"><i class="fa-solid fa-check"></i></div>
            <div>
              <div class="fc-t">Pembayaran Berhasil</div>
              <div class="fc-s">Rp 250.000</div>
            </div>
          </div>
        </div>
      </div>
    </div>

    {{-- STATS BAR (data asli dari database) --}}
    <div class="stats-bar">
      <div class="stat-item">
        <div class="stat-ico blue"><i class="fa-solid fa-user-doctor"></i></div>
        <div>
          <div class="stat-num">{{ $totalDokter }}+</div>
          <div class="stat-label">Dokter Profesional</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-ico green"><i class="fa-solid fa-users"></i></div>
        <div>
          <div class="stat-num">{{ number_format($totalPasien, 0, ',', '.') }}+</div>
          <div class="stat-label">Pasien Terdaftar</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-ico purple"><i class="fa-solid fa-heart-pulse"></i></div>
        <div>
          <div class="stat-num">15+</div>
          <div class="stat-label">Layanan Kesehatan</div>
        </div>
      </div>
      <div class="stat-item">
        <div class="stat-ico amber"><i class="fa-solid fa-trophy"></i></div>
        <div>
          <div class="stat-num">10+</div>
          <div class="stat-label">Tahun Pengalaman</div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== MENGAPA MEMILIH KAMI ===== --}}
<section>
  <div class="container">
    <div class="sec-header">
      <h2>Mengapa Memilih Klinik Sehat?</h2>
    </div>
    <div class="why-grid">
      <div class="why-card">
        <div class="why-ico blue"><i class="fa-solid fa-clipboard-list"></i></div>
        <h3>Pendaftaran Online</h3>
        <p>Daftar konsultasi kapan saja tanpa harus datang ke klinik.</p>
      </div>
      <div class="why-card">
        <div class="why-ico green"><i class="fa-regular fa-calendar-check"></i></div>
        <h3>Jadwal Dokter</h3>
        <p>Lihat jadwal dokter secara real-time dan mudah.</p>
      </div>
      <div class="why-card">
        <div class="why-ico purple"><i class="fa-solid fa-folder-open"></i></div>
        <h3>Rekam Medis Digital</h3>
        <p>Akses riwayat kesehatan Anda dengan aman dan mudah.</p>
      </div>
      <div class="why-card">
        <div class="why-ico orange"><i class="fa-regular fa-credit-card"></i></div>
        <h3>Pembayaran Mudah</h3>
        <p>Pembayaran online aman dan terverifikasi.</p>
      </div>
      <div class="why-card">
        <div class="why-ico teal"><i class="fa-solid fa-shield-halved"></i></div>
        <h3>Data Aman</h3>
        <p>Data medis Anda terlindungi dengan sistem keamanan tinggi.</p>
      </div>
      <div class="why-card">
        <div class="why-ico indigo"><i class="fa-solid fa-bell"></i></div>
        <h3>Notifikasi Pintar</h3>
        <p>Dapatkan pengingat jadwal konsultasi dan informasi penting.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== ALUR PELAYANAN ===== --}}
<section class="alur-section">
  <div class="container">
    <div class="sec-header">
      <h2>Alur Pelayanan</h2>
    </div>
    <div class="alur-grid">
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">01</span><i class="fa-solid fa-user-plus"></i></div>
        <h4>Buat Akun</h4>
        <p>Daftarkan akun Anda dengan mudah</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">02</span><i class="fa-solid fa-right-to-bracket"></i></div>
        <h4>Login</h4>
        <p>Masuk ke akun Anda</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">03</span><i class="fa-solid fa-user-doctor"></i></div>
        <h4>Pilih Dokter</h4>
        <p>Pilih dokter sesuai kebutuhan Anda</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">04</span><i class="fa-regular fa-calendar"></i></div>
        <h4>Pilih Jadwal</h4>
        <p>Pilih tanggal dan jam konsultasi</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">05</span><i class="fa-solid fa-file-lines"></i></div>
        <h4>Pendaftaran</h4>
        <p>Lengkapi data dan pendaftaran</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">06</span><i class="fa-regular fa-credit-card"></i></div>
        <h4>Pembayaran</h4>
        <p>Lakukan pembayaran secara online</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">07</span><i class="fa-solid fa-stethoscope"></i></div>
        <h4>Pemeriksaan</h4>
        <p>Datang ke klinik dan lakukan pemeriksaan</p>
      </div>
      <div class="alur-item">
        <div class="alur-circle"><span class="alur-num">08</span><i class="fa-solid fa-folder-open"></i></div>
        <h4>Rekam Medis</h4>
        <p>Rekam medis Anda tersimpan otomatis</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== DOKTER KAMI (data asli dari database) ===== --}}
<section>
  <div class="container">
    <div class="dokter-header">
      <h2>Dokter Kami</h2>
      <a href="{{ route('register') }}" class="btn btn-outline">Lihat Semua Dokter <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="dokter-grid">
      @forelse($dokterUnggulan as $dokter)
      <div class="dokter-card">
        <img class="dokter-avatar"
          src="https://ui-avatars.com/api/?name={{ urlencode($dokter->nama_lengkap) }}&background=DBEAFE&color=1D4ED8&size=128"
          alt="{{ $dokter->nama_lengkap }}">
        <h4>{{ Str::startsWith(strtolower($dokter->spesialisasi ?? ''), 'gigi') ? 'drg.' : 'dr.' }} {{ $dokter->nama_lengkap }}</h4>
        <div class="dokter-spesialis">{{ $dokter->spesialisasi }}</div>
        <div class="dokter-rating">
          <i class="fa-solid fa-star"></i> 4,9 <span>({{ rand(80, 130) }})</span>
        </div>
        <div class="dokter-jadwal">{{ $dokter->jadwal_ringkas }}</div>
        <a href="{{ route('login') }}" class="btn-jadwal">Lihat Jadwal</a>
      </div>
      @empty
      <div class="dokter-empty">
        <i class="fa-solid fa-user-doctor fa-2x" style="display:block; margin-bottom:10px; opacity:.4;"></i>
        Data dokter belum tersedia.
      </div>
      @endforelse
    </div>
  </div>
</section>

{{-- ===== CTA BANNER ===== --}}
<section style="padding-top:0;">
  <div class="container">
    <div class="cta-banner">
      <div class="cta-left">
        <div class="cta-ico"><i class="fa-solid fa-shield-heart"></i></div>
        <div>
          <span class="tag">Mulai Sekarang</span>
          <h3>Jaga Kesehatan Anda dan Keluarga</h3>
          <p>Daftar sekarang dan nikmati layanan kesehatan terbaik dari kami.</p>
        </div>
      </div>
      <div class="cta-actions">
        <a href="{{ route('register') }}" class="btn btn-lg btn-white">Daftar Sekarang</a>
        <a href="{{ route('login') }}" class="btn btn-lg btn-ghost-white">Login</a>
        <div class="cta-arrow"><i class="fa-solid fa-arrow-right"></i></div>
      </div>
    </div>
  </div>
</section>

@endsection
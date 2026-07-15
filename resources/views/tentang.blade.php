@extends('layouts.public')

@section('title', 'Tentang Kami')

@push('styles')
/* ===== HERO TENTANG ===== */
.tentang-hero{ padding:56px 0 40px; }
.tentang-hero-grid{ display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; }
.tentang-badge{ display:inline-block; background:#F0FDF4; color:#15803D; font-size:12px; font-weight:700; padding:6px 14px; border-radius:999px; margin-bottom:18px; letter-spacing:.3px; }
.tentang-hero h1{ font-size:36px; font-weight:800; color:#0F172A; line-height:1.25; margin-bottom:16px; }
.tentang-hero p.desc{ font-size:14.5px; color:#64748B; line-height:1.7; max-width:480px; margin-bottom:26px; }
.tentang-points{ display:flex; flex-wrap:wrap; gap:24px; }
.tentang-point{ display:flex; align-items:center; gap:10px; font-size:13px; font-weight:600; color:#334155; }
.tentang-point .tp-ico{ width:32px; height:32px; border-radius:50%; background:#F0FDF4; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; }

.tentang-hero-visual{ position:relative; min-height:320px; border-radius:20px; overflow:hidden; }
.tentang-hero-visual img{ width:100%; height:100%; object-fit:cover; border-radius:20px; }
.tentang-hero-visual .ph{ height:320px; border-radius:20px; }

/* ===== VISI MISI ===== */
.vm-grid{ display:grid; grid-template-columns:1fr 1fr; gap:20px; }
@media (max-width:860px){ .vm-grid{ grid-template-columns:1fr; } }
.vm-card{ background:#F8FAFC; border:1px solid #EEF2F7; border-radius:16px; padding:30px; display:flex; gap:18px; }
.vm-ico{ width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.vm-ico.visi{ background:#F0FDF4; color:#16A34A; }
.vm-ico.misi{ background:#EFF6FF; color:#2563EB; }
.vm-card h3{ font-size:16px; font-weight:800; color:#0F172A; margin-bottom:8px; }
.vm-card p{ font-size:13.5px; color:#64748B; line-height:1.7; }
.vm-list{ list-style:none; display:flex; flex-direction:column; gap:8px; }
.vm-list li{ font-size:13.5px; color:#334155; display:flex; align-items:flex-start; gap:8px; line-height:1.5; }
.vm-list li i{ color:#16A34A; font-size:12px; margin-top:4px; flex-shrink:0; }

/* ===== STATS ===== */
.tentang-stats{
background:#fff; border:1px solid #EEF2F7; border-radius:18px; box-shadow:0 6px 24px rgba(15,23,42,.05);
display:flex; align-items:center; justify-content:space-around; padding:26px 20px; flex-wrap:wrap; gap:20px;
}
.tentang-stats .stat-item{ display:flex; align-items:center; gap:14px; }
.tentang-stats .stat-ico{ width:52px; height:52px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0; }
.tentang-stats .stat-ico.blue{ background:#EFF6FF; color:#2563EB; }
.tentang-stats .stat-ico.green{ background:#F0FDF4; color:#16A34A; }
.tentang-stats .stat-ico.purple{ background:#F5F3FF; color:#7C3AED; }
.tentang-stats .stat-ico.amber{ background:#FFFBEB; color:#D97706; }
.tentang-stats .stat-num{ font-size:24px; font-weight:800; color:#0F172A; line-height:1.2; }
.tentang-stats .stat-label{ font-size:12.5px; color:#64748B; font-weight:500; }

/* ===== NILAI-NILAI ===== */
.nilai-row{ display:grid; grid-template-columns:repeat(5, 1fr); gap:24px; text-align:center; }
@media (max-width:960px){ .nilai-row{ grid-template-columns:repeat(3, 1fr); } }
@media (max-width:600px){ .nilai-row{ grid-template-columns:repeat(2, 1fr); } }
.nilai-ico{ width:64px; height:64px; border-radius:50%; display:flex; align-items:center; justify-content:center; font-size:24px; margin:0 auto 14px; }
.nilai-ico.peduli{ background:#F0FDF4; color:#16A34A; }
.nilai-ico.integritas{ background:#EFF6FF; color:#2563EB; }
.nilai-ico.kualitas{ background:#FFFBEB; color:#D97706; }
.nilai-ico.kerjasama{ background:#F5F3FF; color:#7C3AED; }
.nilai-ico.inovasi{ background:#F0FDFA; color:#0D9488; }
.nilai-row h4{ font-size:14.5px; font-weight:700; color:#0F172A; margin-bottom:6px; }
.nilai-row p{ font-size:12.5px; color:#64748B; line-height:1.6; }

/* ===== DOKTER (reuse pattern dari landing) ===== */
.dokter-header{ display:flex; align-items:center; justify-content:space-between; margin-bottom:30px; }
.dokter-header h2{ font-size:22px; font-weight:800; color:#0F172A; }
.dokter-grid{ display:grid; grid-template-columns:repeat(5, 1fr); gap:20px; }
@media (max-width:1100px){ .dokter-grid{ grid-template-columns:repeat(3, 1fr); } }
@media (max-width:700px){ .dokter-grid{ grid-template-columns:repeat(2, 1fr); } }
.dokter-card{ background:#fff; border:1px solid #EEF2F7; border-radius:16px; padding:18px; text-align:center; transition:box-shadow .15s, transform .15s; }
.dokter-card:hover{ box-shadow:0 12px 30px rgba(15,23,42,.08); transform:translateY(-3px); }
.dokter-avatar{ width:78px; height:78px; border-radius:50%; margin:0 auto 14px; object-fit:cover; }
.dokter-card h4{ font-size:14px; font-weight:700; color:#0F172A; }
.dokter-spesialis{ font-size:12px; color:#2563EB; font-weight:600; margin:2px 0 10px; }
.dokter-jadwal{ font-size:11.5px; color:#64748B; margin-bottom:14px; line-height:1.5; min-height:32px; }
.dokter-social{ display:flex; justify-content:center; gap:10px; }
.dokter-social a{ width:28px; height:28px; border-radius:50%; background:#F8FAFC; color:#64748B; display:flex; align-items:center; justify-content:center; font-size:12px; }
.dokter-social a:hover{ background:#EFF6FF; color:#2563EB; }
.dokter-empty{ text-align:center; padding:40px; color:#94A3B8; grid-column:1 / -1; }
.dokter-lihat-semua{ text-align:center; margin-top:30px; }

/* ===== FASILITAS ===== */
.fasilitas-grid{ display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; }
@media (max-width:860px){ .fasilitas-grid{ grid-template-columns:1fr; } }
.fasilitas-photo{ border-radius:18px; overflow:hidden; min-height:280px; }
.fasilitas-photo img{ width:100%; height:100%; object-fit:cover; display:block; }
.fasilitas-photo .ph{ height:280px; border-radius:18px; }
.fasilitas-badge{ display:inline-block; background:#EFF6FF; color:#2563EB; font-size:12px; font-weight:700; padding:6px 14px; border-radius:999px; margin-bottom:14px; }
.fasilitas-content h3{ font-size:24px; font-weight:800; color:#0F172A; margin-bottom:12px; }
.fasilitas-content > p{ font-size:13.5px; color:#64748B; line-height:1.7; margin-bottom:20px; }
.fasilitas-list{ list-style:none; display:grid; grid-template-columns:1fr 1fr; gap:12px; }
.fasilitas-list li{ font-size:13px; color:#334155; font-weight:600; display:flex; align-items:center; gap:8px; }
.fasilitas-list li i{ color:#16A34A; font-size:13px; }

/* ===== CTA BANNER ===== */
.tentang-cta{ background:linear-gradient(120deg,#2563EB,#1D4ED8); border-radius:20px; padding:36px 40px; display:flex; align-items:center; justify-content:space-between; gap:24px; flex-wrap:wrap; position:relative; overflow:hidden; }
.tentang-cta:before{ content:''; position:absolute; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.06); right:-50px; top:-70px; }
.tentang-cta-left{ display:flex; align-items:center; gap:18px; position:relative; z-index:1; }
.tentang-cta-ico{ width:56px; height:56px; border-radius:14px; background:rgba(255,255,255,.15); color:#fff; display:flex; align-items:center; justify-content:center; font-size:24px; flex-shrink:0; }
.tentang-cta-left p{ color:#DBEAFE; font-size:13.5px; margin:0; }
.tentang-cta-left strong{ color:#fff; font-size:18px; font-weight:800; display:block; margin-bottom:4px; }
.btn-white{ background:#fff; color:#2563EB; }
.btn-white:hover{ background:#EFF6FF; }
@endpush

@section('content')

{{-- ===== HERO TENTANG KAMI ===== --}}
<section class="tentang-hero">
  <div class="container">
    <div class="tentang-hero-grid">
      <div>
        <span class="tentang-badge">TENTANG KLINIK SEHAT</span>
        <h1>Kesehatan Anda, <br>Prioritas Utama Kami</h1>
        <p class="desc">Klinik Sehat hadir untuk memberikan pelayanan kesehatan yang berkualitas, profesional, dan terpercaya. Kami berkomitmen untuk menjadi mitra kesehatan keluarga Anda.</p>

        <div class="tentang-points">
          <div class="tentang-point">
            <div class="tp-ico"><i class="fa-solid fa-check"></i></div> Pelayanan Berkualitas
          </div>
          <div class="tentang-point">
            <div class="tp-ico"><i class="fa-solid fa-check"></i></div> Dokter Profesional
          </div>
          <div class="tentang-point">
            <div class="tp-ico"><i class="fa-solid fa-check"></i></div> Keamanan Terjamin
          </div>
        </div>
      </div>

      <div class="tentang-hero-visual">
        @if(file_exists(public_path('images/tentang-gedung-klinik.jpg')))
        <img src="{{ asset('images/tentang-gedung-klinik.jpg') }}" alt="Gedung Klinik Sehat">
        @else
        <div class="ph"><i class="fa-solid fa-hospital"></i><span>images/tentang-gedung-klinik.jpg</span></div>
        @endif
      </div>
    </div>
  </div>
</section>

{{-- ===== VISI & MISI ===== --}}
<section>
  <div class="container">
    <div class="sec-header" style="margin-bottom:30px;">
      <h2 style="font-size:26px; font-weight:800; color:#0F172A; position:relative; display:inline-block; padding-bottom:14px;">
        Visi &amp; Misi Kami
      </h2>
    </div>

    <div class="vm-grid">
      <div class="vm-card">
        <div class="vm-ico visi"><i class="fa-solid fa-eye"></i></div>
        <div>
          <h3>Visi</h3>
          <p>Menjadi klinik terpercaya pilihan utama masyarakat dalam memberikan pelayanan kesehatan yang modern, profesional, dan berorientasi pada kepuasan pasien.</p>
        </div>
      </div>
      <div class="vm-card">
        <div class="vm-ico misi"><i class="fa-solid fa-bullseye"></i></div>
        <div>
          <h3>Misi</h3>
          <ul class="vm-list">
            <li><i class="fa-solid fa-check"></i> Memberikan pelayanan kesehatan yang berkualitas dan terjangkau</li>
            <li><i class="fa-solid fa-check"></i> Mengembangkan teknologi informasi untuk pelayanan yang lebih baik</li>
            <li><i class="fa-solid fa-check"></i> Meningkatkan kompetensi dan profesionalisme tenaga medis</li>
            <li><i class="fa-solid fa-check"></i> Mewujudkan lingkungan klinik yang nyaman dan aman</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== STATISTIK ===== --}}
<section style="padding-top:0;">
  <div class="container">
    <div class="tentang-stats">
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
        <div class="stat-ico amber"><i class="fa-regular fa-calendar"></i></div>
        <div>
          <div class="stat-num">10+</div>
          <div class="stat-label">Tahun Melayani</div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ===== NILAI-NILAI KAMI ===== --}}
<section style="background:#F8FAFC;">
  <div class="container">
    <div class="sec-header">
      <h2>Nilai-Nilai Kami</h2>
    </div>

    <div class="nilai-row">
      <div>
        <div class="nilai-ico peduli"><i class="fa-solid fa-heart"></i></div>
        <h4>Peduli</h4>
        <p>Kami peduli terhadap kesehatan dan kenyamanan setiap pasien.</p>
      </div>
      <div>
        <div class="nilai-ico integritas"><i class="fa-solid fa-shield-halved"></i></div>
        <h4>Integritas</h4>
        <p>Menjunjung tinggi kejujuran dan profesionalisme dalam setiap pelayanan.</p>
      </div>
      <div>
        <div class="nilai-ico kualitas"><i class="fa-solid fa-award"></i></div>
        <h4>Kualitas</h4>
        <p>Selalu berkomitmen memberikan pelayanan terbaik dengan standar tinggi.</p>
      </div>
      <div>
        <div class="nilai-ico kerjasama"><i class="fa-solid fa-people-group"></i></div>
        <h4>Kerja Sama</h4>
        <p>Bekerja sama secara profesional untuk hasil yang lebih optimal.</p>
      </div>
      <div>
        <div class="nilai-ico inovasi"><i class="fa-solid fa-lightbulb"></i></div>
        <h4>Inovasi</h4>
        <p>Terus berinovasi untuk memberikan pelayanan yang lebih modern dan efisien.</p>
      </div>
    </div>
  </div>
</section>

{{-- ===== TIM DOKTER KAMI (data asli dari database) ===== --}}
<section>
  <div class="container">
    <div class="dokter-header">
      <h2>Tim Dokter Kami</h2>
    </div>

    <div class="dokter-grid">
      @forelse($dokterUnggulan as $dokter)
      <div class="dokter-card">
        <img class="dokter-avatar"
          src="https://ui-avatars.com/api/?name={{ urlencode($dokter->nama_lengkap) }}&background=DBEAFE&color=1D4ED8&size=128"
          alt="{{ $dokter->nama_lengkap }}">
        <h4>dr. {{ $dokter->nama_lengkap }}</h4>
        <div class="dokter-spesialis">{{ $dokter->spesialisasi }}</div>
        <div class="dokter-jadwal">{{ $dokter->jadwal_ringkas }}</div>
        <div class="dokter-social">
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-solid fa-envelope"></i></a>
        </div>
      </div>
      @empty
      <div class="dokter-empty">
        <i class="fa-solid fa-user-doctor fa-2x" style="display:block; margin-bottom:10px; opacity:.4;"></i>
        Data dokter belum tersedia.
      </div>
      @endforelse
    </div>

    <div class="dokter-lihat-semua">
      <a href="{{ route('register') }}" class="btn btn-outline">Lihat Semua Dokter <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

{{-- ===== FASILITAS ===== --}}
<section style="background:#F8FAFC;">
  <div class="container">
    <div class="fasilitas-grid">
      <div class="fasilitas-photo">
        @if(file_exists(public_path('images/tentang-fasilitas.jpg')))
        <img src="{{ asset('images/tentang-fasilitas.jpg') }}" alt="Fasilitas Klinik Sehat">
        @else
        <div class="ph"><i class="fa-solid fa-building"></i><span>images/tentang-fasilitas.jpg</span></div>
        @endif
      </div>
      <div class="fasilitas-content">
        <span class="fasilitas-badge">FASILITAS MODERN</span>
        <h3>Fasilitas Nyaman &amp; Modern</h3>
        <p>Kami menyediakan fasilitas lengkap dan modern untuk mendukung pelayanan kesehatan yang optimal bagi Anda dan keluarga.</p>
        <ul class="fasilitas-list">
          <li><i class="fa-solid fa-circle-check"></i> Ruang Periksa Nyaman</li>
          <li><i class="fa-solid fa-circle-check"></i> Ruang Tunggu Luas</li>
          <li><i class="fa-solid fa-circle-check"></i> Laboratorium Lengkap</li>
          <li><i class="fa-solid fa-circle-check"></i> Peralatan Medis Modern</li>
          <li><i class="fa-solid fa-circle-check"></i> Farmasi Terintegrasi</li>
          <li><i class="fa-solid fa-circle-check"></i> Parkir Luas &amp; Aman</li>
        </ul>
      </div>
    </div>
  </div>
</section>

{{-- ===== CTA BANNER ===== --}}
<section style="padding-top:0;">
  <div class="container">
    <div class="tentang-cta">
      <div class="tentang-cta-left">
        <div class="tentang-cta-ico"><i class="fa-solid fa-shield-heart"></i></div>
        <div>
          <strong>Kami siap menjadi mitra kesehatan Anda dan keluarga.</strong>
          <p>Kesehatan Anda adalah prioritas utama kami.</p>
        </div>
      </div>
      <a href="{{ route('register') }}" class="btn btn-lg btn-white">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></a>
    </div>
  </div>
</section>

@endsection
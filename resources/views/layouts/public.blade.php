<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Klinik Sehat') - Sistem Informasi Klinik Umum</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<style>
  *{ box-sizing:border-box; margin:0; padding:0; }
  body{ font-family:'Segoe UI', Roboto, Arial, sans-serif; color:#1E293B; background:#fff; line-height:1.5; }
  a{ text-decoration:none; color:inherit; }
  img,.ph{ max-width:100%; display:block; }
  .container{ max-width:1180px; margin:0 auto; padding:0 24px; }
  .btn{ display:inline-flex; align-items:center; gap:8px; padding:12px 24px; border-radius:9px; font-weight:600; font-size:14.5px; cursor:pointer; border:none; }
  .btn-primary{ background:#2563EB; color:#fff; }
  .btn-primary:hover{ background:#1D4ED8; }
  .btn-outline{ background:#fff; color:#2563EB; border:1.5px solid #2563EB; }
  .btn-outline:hover{ background:#EFF6FF; }
  .section-label{ text-align:center; color:#2563EB; font-size:12.5px; font-weight:700; letter-spacing:.6px; text-transform:uppercase; margin-bottom:8px; }
  .section-title{ text-align:center; font-size:28px; font-weight:800; color:#0F172A; margin-bottom:10px; }
  .section-sub{ text-align:center; color:#64748B; font-size:14.5px; max-width:560px; margin:0 auto 40px; }

  /* Placeholder image box (kalau belum ada gambar asli) */
  .ph{
    display:flex; flex-direction:column; align-items:center; justify-content:center; gap:8px;
    background:linear-gradient(135deg,#EFF6FF,#F5F3FF); border:1.5px dashed #C7D2FE;
    border-radius:16px; color:#818CF8; text-align:center; padding:20px;
  }
  .ph i{ font-size:32px; }
  .ph span{ font-size:12px; font-weight:600; }

  /* ===== NAVBAR ===== */
  .navbar{ border-bottom:1px solid #EEF2F7; position:sticky; top:0; background:#fff; z-index:50; }
  .navbar .container{ display:flex; align-items:center; justify-content:space-between; height:72px; gap:20px; }
  .brand{ display:flex; align-items:center; gap:10px; flex-shrink:0; }
  .brand-logo{ width:38px; height:38px; border-radius:10px; background:#2563EB; color:#fff; display:flex; align-items:center; justify-content:center; font-size:17px; }
  .brand-name{ font-size:16.5px; font-weight:800; color:#0F172A; }
  .brand-sub{ font-size:10.5px; color:#94A3B8; }
  .nav-links{ display:flex; align-items:center; gap:32px; flex:1; justify-content:center; }
  .nav-links a{ font-size:14px; font-weight:600; color:#475569; position:relative; padding-bottom:4px; }
  .nav-links a.active{ color:#2563EB; }
  .nav-links a.active::after{ content:''; position:absolute; left:0; right:0; bottom:-2px; height:2px; background:#2563EB; border-radius:2px; }
  .nav-links a:hover{ color:#2563EB; }
  @media (max-width:960px){ .nav-links{ display:none; } }
  .nav-actions{ display:flex; align-items:center; gap:12px; flex-shrink:0; }
  .nav-search-btn{
    width:38px; height:38px; border-radius:50%; border:1px solid #E2E8F0; background:#fff;
    display:flex; align-items:center; justify-content:center; color:#64748B; cursor:pointer; flex-shrink:0;
  }
  .nav-search-btn:hover{ background:#F8FAFC; color:#2563EB; }
  .btn-nav{ padding:10px 20px; font-size:13.5px; white-space:nowrap; }

  /* ===== FOOTER ===== */
  footer{ background:#0F172A; color:#CBD5E1; padding:56px 0 26px; }
  .footer-grid{ display:grid; grid-template-columns:1.4fr 1fr 1fr 1.2fr; gap:34px; margin-bottom:36px; }
  @media (max-width:860px){ .footer-grid{ grid-template-columns:1fr 1fr; } }
  @media (max-width:520px){ .footer-grid{ grid-template-columns:1fr; } }
  .footer-brand{ display:flex; align-items:center; gap:10px; margin-bottom:14px; }
  .footer-brand .brand-logo{ background:#2563EB; }
  .footer-brand-name{ font-size:15.5px; font-weight:800; color:#fff; }
  footer p{ font-size:12.5px; color:#94A3B8; margin-bottom:16px; max-width:280px; }
  .footer-social{ display:flex; gap:10px; }
  .footer-social a{ width:34px; height:34px; border-radius:8px; background:#1E293B; display:flex; align-items:center; justify-content:center; color:#CBD5E1; }
  .footer-social a:hover{ background:#2563EB; color:#fff; }
  footer h5{ font-size:13.5px; font-weight:700; color:#fff; margin-bottom:16px; }
  footer .flinks{ list-style:none; display:flex; flex-direction:column; gap:11px; }
  footer .flinks a{ font-size:13px; color:#94A3B8; }
  footer .flinks a:hover{ color:#fff; }
  .footer-contact-item{ display:flex; align-items:flex-start; gap:10px; font-size:12.5px; color:#94A3B8; margin-bottom:12px; }
  .footer-contact-item i{ color:#2563EB; margin-top:2px; }
  .store-badge{ display:flex; align-items:center; gap:8px; background:#1E293B; border-radius:8px; padding:8px 12px; margin-bottom:10px; font-size:11.5px; color:#fff; }
  .store-badge i{ font-size:18px; }
  .store-badge small{ display:block; color:#94A3B8; font-size:9px; }
  .footer-bottom{ border-top:1px solid #1E293B; padding-top:20px; text-align:center; font-size:12px; color:#64748B; }

  @stack('styles')
</style>
</head>
<body>

  {{-- ===== NAVBAR ===== --}}
  <nav class="navbar">
    <div class="container">
      <div class="brand">
        <div class="brand-logo"><i class="fa-solid fa-plus"></i></div>
        <div>
          <div class="brand-name">KLINIK <span style="color:#2563EB;">SEHAT</span></div>
          <div class="brand-sub">Sistem Informasi Klinik Umum</div>
        </div>
      </div>
      <div class="nav-links">
        <a href="{{ route('landing') }}" class="{{ request()->routeIs('landing') ? 'active' : '' }}">Beranda</a>
        <a href="{{ route('fitur') }}" class="{{ request()->routeIs('fitur') ? 'active' : '' }}">Fitur</a>
        <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'active' : '' }}">Tentang Kami</a>
        <a href="{{ route('layanan') }}" class="{{ request()->routeIs('layanan') ? 'active' : '' }}">Layanan</a>
        <a href="{{ route('kontak') }}" class="{{ request()->routeIs('kontak') ? 'active' : '' }}">Kontak</a>
      </div>
      <div class="nav-actions">
        <button type="button" class="nav-search-btn" aria-label="Cari"><i class="fa-solid fa-magnifying-glass"></i></button>
        <a href="{{ route('login') }}" class="btn btn-outline btn-nav">Login</a>
        <a href="{{ route('register') }}" class="btn btn-primary btn-nav">Daftar Sekarang <i class="fa-solid fa-arrow-right"></i></a>
      </div>
    </div>
  </nav>

  @yield('content')

  {{-- ===== FOOTER ===== --}}
  <footer>
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-brand">
            <div class="brand-logo"><i class="fa-solid fa-plus"></i></div>
            <div class="footer-brand-name">KLINIK SEHAT</div>
          </div>
          <p>Klinik Sehat berkomitmen memberikan pelayanan kesehatan terbaik dengan teknologi modern, aman, dan terpercaya.</p>
          <div class="footer-social">
            <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="#"><i class="fa-brands fa-instagram"></i></a>
            <a href="#"><i class="fa-brands fa-whatsapp"></i></a>
            <a href="#"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>
        <div>
          <h5>Menu</h5>
          <ul class="flinks">
            <li><a href="{{ route('landing') }}">Beranda</a></li>
            <li><a href="{{ route('fitur') }}">Fitur</a></li>
            <li><a href="{{ route('tentang') }}">Tentang Kami</a></li>
            <li><a href="{{ route('layanan') }}">Layanan</a></li>
            <li><a href="{{ route('kontak') }}">Kontak</a></li>
          </ul>
        </div>
        <div>
          <h5>Layanan</h5>
          <ul class="flinks">
            <li><a href="#">Poli Umum</a></li>
            <li><a href="#">Poli Anak</a></li>
            <li><a href="#">Poli Saraf</a></li>
            <li><a href="#">Poli Gigi</a></li>
            <li><a href="#">Medical Check Up</a></li>
          </ul>
        </div>
        <div>
          <h5>Kontak Kami</h5>
          <div class="footer-contact-item"><i class="fa-solid fa-location-dot"></i> Jl. Kesehatan No. 123, Sukajadi, Bandung 40162</div>
          <div class="footer-contact-item"><i class="fa-solid fa-phone"></i> (022) 1234 5678</div>
          <div class="footer-contact-item"><i class="fa-solid fa-envelope"></i> info@kliniksehat.co.id</div>
          <div class="footer-contact-item"><i class="fa-regular fa-clock"></i> Senin - Sabtu, 08.00 - 20.00</div>
        </div>
      </div>

      <div class="footer-grid" style="margin-top:-10px; grid-template-columns:1fr; margin-bottom:24px;">
        <div style="display:flex; gap:10px; max-width:220px;">
          <div class="store-badge" style="flex:1;">
            <i class="fa-brands fa-google-play"></i>
            <div><small>GET IT ON</small>Google Play</div>
          </div>
          <div class="store-badge" style="flex:1;">
            <i class="fa-brands fa-app-store-ios"></i>
            <div><small>Download on the</small>App Store</div>
          </div>
        </div>
      </div>

      <div class="footer-bottom">
        &copy; {{ date('Y') }} Klinik Sehat - Sistem Informasi Klinik Umum. Semua hak dilindungi.
      </div>
    </div>
  </footer>

  @stack('scripts')

</body>
</html>
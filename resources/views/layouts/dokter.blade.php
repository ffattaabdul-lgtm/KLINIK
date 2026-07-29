<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') – Klinik Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/dokter.css') }}" />
  @stack('styles')
</head>

<body>

  {{-- ===== SIDEBAR DOKTER ===== --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon"><i class="fa-solid fa-plus"></i></div>
      <div class="logo-text">
        <span class="logo-name">KLINIK SEHAT</span>
        <span class="logo-sub">Sistem Informasi Klinik</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <a href="{{ route('dokter.dashboard') }}"
        class="nav-item {{ request()->routeIs('dokter.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i> <span class="nav-label">Dashboard</span>
      </a>

      <div class="nav-section">MENU UTAMA</div>
      <a href="{{ route('dokter.jadwal.index') }}"
        class="nav-item {{ request()->routeIs('dokter.jadwal.*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days"></i> <span class="nav-label">Jadwal Praktik</span>
      </a>
      <a href="{{ route('dokter.pasien.index') }}"
        class="nav-item {{ request()->routeIs('dokter.pasien.*') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> <span class="nav-label">Pasien</span>
      </a>
      <a href="{{ route('dokter.rekam-medis.index') }}"
        class="nav-item {{ request()->routeIs('dokter.rekam-medis.*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-medical"></i> <span class="nav-label">Rekam Medis</span>
      </a>
      <a href="{{ route('dokter.riwayat-pemeriksaan.index') }}"
        class="nav-item {{ request()->routeIs('dokter.riwayat-pemeriksaan.*') ? 'active' : '' }}">
        <i class="fa-solid fa-clock-rotate-left"></i> <span class="nav-label">Riwayat Pemeriksaan</span>
      </a>

      <div class="nav-section">PENGATURAN</div>
      <a href="{{ route('dokter.profil.index') }}"
        class="nav-item {{ request()->routeIs('dokter.profil.*') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-user"></i> <span class="nav-label">Profil Saya</span>
      </a>
      <a href="{{ route('password.edit') }}" class="nav-item">
        <i class="fa-solid fa-lock"></i> <span class="nav-label">Ubah Password</span>
      </a>

      <form method="POST" action="{{ route('logout') }}" style="margin-top:auto;">
        @csrf
        <button type="submit" class="nav-item nav-logout">
          <i class="fa-solid fa-right-from-bracket"></i> <span class="nav-label">Logout</span>
        </button>
      </form>
    </nav>
  </aside>

  {{-- ===== MAIN WRAPPER ===== --}}
  <div class="main-wrapper" id="mainWrapper">

    {{-- TOPBAR --}}
    <header class="topbar">
      <div class="topbar-left">
        <button class="topbar-menu" onclick="toggleSidebar()">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="topbar-title">@yield('page-title', 'Dashboard Dokter')</h1>
      </div>
      <div class="topbar-right">
        <div class="topbar-info">
          <i class="fa-regular fa-calendar"></i>
          {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
        </div>
        <div class="topbar-info">
          <i class="fa-regular fa-clock"></i>
          <span id="jamSekarang"></span> WIB
        </div>
        <div class="topbar-notif">
          <i class="fa-solid fa-bell"></i>
          @if(isset($notifCount) && $notifCount > 0)
          <span class="notif-badge">{{ $notifCount }}</span>
          @endif
        </div>
        <div class="topbar-user">
          <div class="user-avatar-dokter">
            <i class="fa-solid fa-user-doctor"></i>
          </div>
          <div class="user-info">
            <span class="user-name">{{ Auth::user()->name }}</span>
            <span class="user-role">{{ $dokter->spesialisasi ?? 'Dokter' }}</span>
          </div>
          <i class="fa-solid fa-chevron-down" style="font-size:10px;color:#94A3B8;"></i>
        </div>
      </div>
    </header>

    {{-- FLASH --}}
    @if(session('success'))
    <div class="alert alert-success">
      <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    @endif
    @if(session('error'))
    <div class="alert alert-error">
      <i class="fa-solid fa-circle-xmark"></i> {{ session('error') }}
      <button class="alert-close" onclick="this.parentElement.remove()">×</button>
    </div>
    @endif

    <main class="content">
      @yield('content')
    </main>
  </div>

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainWrapper').classList.toggle('expanded');
    }
    // Jam realtime
    function updateJam() {
      const now = new Date();
      const h = String(now.getHours()).padStart(2, '0');
      const m = String(now.getMinutes()).padStart(2, '0');
      const el = document.getElementById('jamSekarang');
      if (el) el.textContent = h + ':' + m;
    }
    updateJam();
    setInterval(updateJam, 60000);
  </script>
  @stack('scripts')
</body>

</html>
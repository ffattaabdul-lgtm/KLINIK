<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') – Klinik Sehat</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="{{ asset('css/user.css') }}" />
  @stack('styles')
</head>

<body>

  {{-- ===== SIDEBAR PASIEN ===== --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon"><i class="fa-solid fa-plus"></i></div>
      <div class="logo-text">
        <span class="logo-name">KLINIK SEHAT</span>
        <span class="logo-sub">Sistem Informasi Klinik</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <a href="{{ route('user.dashboard') }}"
        class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i> <span>Dashboard</span>
      </a>

      <div class="nav-section">PENDAFTARAN</div>
      <a href="{{ route('user.pendaftaran.create') }}"
        class="nav-item {{ request()->routeIs('user.pendaftaran.create') ? 'active' : '' }}">
        <i class="fa-solid fa-clipboard-list"></i> <span>Pendaftaran Online</span>
      </a>
      <a href="{{ route('user.pendaftaran.index') }}"
        class="nav-item {{ request()->routeIs('user.pendaftaran.index') ? 'active' : '' }}">
        <i class="fa-solid fa-clock-rotate-left"></i> <span>Riwayat Pendaftaran</span>
      </a>

      <div class="nav-section">PEMBAYARAN</div>
      {{-- DIPERBAIKI: mengarah ke route user.pembayaran --}}
      <a href="{{ route('user.pembayaran') }}"
        class="nav-item {{ request()->routeIs('user.pembayaran') ? 'active' : '' }}">
        <i class="fa-solid fa-credit-card"></i> <span>Pembayaran</span>
      </a>
      <a href="{{ route('user.status') }}"
        class="nav-item {{ request()->routeIs('user.status') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-check"></i> <span>Status Pembayaran</span>
      </a>

      <div class="nav-section">INFORMASI</div>
      <a href="{{ route('user.jadwal-dokter.index') }}"
        class="nav-item {{ request()->routeIs('user.jadwal-dokter.*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days"></i> <span>Jadwal Dokter</span>
      </a>

      <a href="{{ route('user.rekam-medis.index') }}"
        class="nav-item {{ request()->routeIs('user.rekam-medis.*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-medical"></i> <span>Rekam Medis</span>
      </a>

      <div class="nav-section">PENGATURAN</div>
      <a href="{{ route('user.profil.index') }}"
        class="nav-item {{ request()->routeIs('user.profil.index') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-user"></i> <span>Profil Saya</span>
      </a>
      <a href="{{ route('password.edit') }}" class="nav-item">
        <i class="fa-solid fa-lock"></i> <span>Ubah Password</span>
      </a>

      <form method="POST" action="{{ route('logout') }}" style="margin-top:auto;">
        @csrf
        <button type="submit" class="nav-item nav-logout">
          <i class="fa-solid fa-right-from-bracket"></i> <span>Keluar</span>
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
        <h1 class="topbar-title">@yield('page-title', 'Dashboard Pasien')</h1>
      </div>
      <div class="topbar-right">
        <div class="topbar-notif">
          <i class="fa-solid fa-bell"></i>
          @if(isset($notifCount) && $notifCount > 0)
          <span class="notif-badge">{{ $notifCount }}</span>
          @endif
        </div>
        <div class="topbar-user">
          <div class="user-avatar">
            @if(Auth::user()->avatar ?? false)
            <img src="{{ asset('storage/'.Auth::user()->avatar) }}" alt="{{ Auth::user()->name }}">
            @else
            <i class="fa-solid fa-user"></i>
            @endif
          </div>
          <div class="user-info">
            <span class="user-name">{{ Auth::user()->name }}</span>
            <span class="user-role">Pasien</span>
          </div>
          <i class="fa-solid fa-chevron-down"></i>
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
  </script>
  @stack('scripts')
</body>

</html>
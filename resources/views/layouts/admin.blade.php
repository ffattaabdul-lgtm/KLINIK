<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') – Klinik Sehat</title>

  {{-- Font & Icons --}}
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  {{-- CSS utama --}}
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
  @stack('styles')
</head>

<body>

  {{-- ===== SIDEBAR ===== --}}
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
      <div class="logo-icon"><i class="fa-solid fa-plus"></i></div>
      <div class="logo-text">
        <span class="logo-name">KLINIK SEHAT</span>
        <span class="logo-sub">Sistem Informasi Klinik</span>
      </div>
    </div>

    <nav class="sidebar-nav">
      <a href="{{ route('admin.dashboard') }}"
        class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="fa-solid fa-house"></i> Dashboard
      </a>

      <div class="nav-section">DATA MASTER</div>
      <a href="{{ route('admin.pasien.index') }}"
        class="nav-item {{ request()->routeIs('admin.pasien.*') ? 'active' : '' }}">
        <i class="fa-solid fa-users"></i> Data Pasien
      </a>
      <a href="{{ route('admin.dokter.index') }}"
        class="nav-item {{ request()->routeIs('admin.dokter.*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-doctor"></i> Data Dokter
      </a>
      <a href="{{ route('admin.poli.index') }}"
        class="nav-item {{ request()->routeIs('admin.poli.*') ? 'active' : '' }}">
        <i class="fa-solid fa-hospital"></i> Kelola Poli
      </a>
      <a href="{{ route('admin.jadwal.index') }}"
        class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
        <i class="fa-solid fa-calendar-days"></i> Jadwal Dokter
      </a>
      <a href="{{ route('admin.rekam-medis.index') }}"
        class="nav-item {{ request()->routeIs('admin.rekam-medis.*') ? 'active' : '' }}">
        <i class="fa-solid fa-file-medical"></i> Rekam Medis
      </a>

      <div class="nav-section">PENDAFTARAN</div>
      <a href="{{ route('admin.pendaftaran.index') }}"
        class="nav-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
        <i class="fa-solid fa-clipboard-list"></i> Pendaftaran Online
      </a>
      <a href="{{ route('admin.pembayaran.index') }}"
        class="nav-item {{ request()->routeIs('admin.pembayaran.*') ? 'active' : '' }}">
        <i class="fa-solid fa-credit-card"></i> Verifikasi Pembayaran
      </a>

      <div class="nav-section">MANAJEMEN</div>
      <a href="{{ route('admin.user.index') }}"
        class="nav-item {{ request()->routeIs('admin.user.*') ? 'active' : '' }}">
        <i class="fa-solid fa-user-gear"></i> Kelola User
      </a>
      <a href="{{ route('admin.role.index') }}"
        class="nav-item {{ request()->routeIs('admin.role.*') ? 'active' : '' }}">
        <i class="fa-solid fa-shield-halved"></i> Manajemen Role
      </a>

      <div class="nav-section">LAPORAN</div>
      <a href="{{ route('admin.laporan.pasien') }}"
        class="nav-item {{ request()->routeIs('admin.laporan.pasien') ? 'active' : '' }}">
        <i class="fa-solid fa-chart-bar"></i> Laporan Pasien
      </a>
      <a href="{{ route('admin.laporan.rekam-medis') }}"
        class="nav-item {{ request()->routeIs('admin.laporan.rekam-medis') ? 'active' : '' }}">
        <i class="fa-solid fa-notes-medical"></i> Laporan Rekam Medis
      </a>
      <a href="{{ route('admin.laporan.pendaftaran') }}"
        class="nav-item {{ request()->routeIs('admin.laporan.pendaftaran') ? 'active' : '' }}">
        <i class="fa-solid fa-list-check"></i> Laporan Pendaftaran
      </a>
      <a href="{{ route('admin.laporan.pembayaran') }}"
        class="nav-item {{ request()->routeIs('admin.laporan.pembayaran') ? 'active' : '' }}">
        <i class="fa-solid fa-money-bill-wave"></i> Laporan Pembayaran
      </a>

      <div class="nav-section">PENGATURAN</div>
      <a href="{{ route('admin.pengaturan.index') }}"
        class="nav-item {{ request()->routeIs('admin.pengaturan.*') ? 'active' : '' }}">
        <i class="fa-solid fa-gear"></i> Pengaturan Klinik
      </a>
      <a href="{{ route('admin.profil.edit') }}"
        class="nav-item {{ request()->routeIs('admin.profil.*') ? 'active' : '' }}">
        <i class="fa-solid fa-circle-user"></i> Profil Saya
      </a>
      <a href="{{ route('password.edit') }}"
        class="nav-item">
        <i class="fa-solid fa-lock"></i> Ubah Password
      </a>

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav-item nav-logout">
          <i class="fa-solid fa-right-from-bracket"></i> Logout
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
        <h1 class="topbar-title">@yield('page-title', 'Dashboard Admin')</h1>
      </div>
      <div class="topbar-right">
        <div class="topbar-date">
          <i class="fa-regular fa-calendar"></i>
          {{ \Carbon\Carbon::now()->locale('id')->isoFormat('D MMMM YYYY, dddd') }}
        </div>

        {{-- Notifikasi: pendaftaran menunggu --}}
        <div class="topbar-notif" title="Pendaftaran menunggu verifikasi">
          <i class="fa-solid fa-bell"></i>
          @if(isset($notifCount) && $notifCount > 0)
          <span class="notif-badge">{{ $notifCount }}</span>
          @endif
        </div>

        {{-- User info --}}
        <div class="topbar-user">
          <div class="user-avatar">
            <i class="fa-solid fa-user-tie"></i>
          </div>
          <div class="user-info">
            <span class="user-name">{{ Auth::user()->name }}</span>
            <span class="user-role">{{ ucfirst(Auth::user()->role) }}</span>
          </div>
          <i class="fa-solid fa-chevron-down"></i>
        </div>
      </div>
    </header>

    {{-- FLASH MESSAGES --}}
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

    {{-- PAGE CONTENT --}}
    <main class="content">
      @yield('content')
    </main>

  </div>{{-- /main-wrapper --}}

  <script>
    function toggleSidebar() {
      document.getElementById('sidebar').classList.toggle('collapsed');
      document.getElementById('mainWrapper').classList.toggle('expanded');
    }
  </script>
  @stack('scripts')
</body>

</html>
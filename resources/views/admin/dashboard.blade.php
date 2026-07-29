@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin')

@section('breadcrumb')
<span class="bc-sep">/</span> <span class="bc-current">Dashboard</span>
@endsection

@section('content')

{{-- ===== WELCOME ===== --}}
<div class="welcome">
  <h2>Selamat datang, {{ Auth::user()->name }} 👋</h2>
  <p>Berikut adalah ringkasan informasi sistem hari ini.</p>
</div>

{{-- ===== STAT CARDS ===== --}}
{{--
  Data dari DashboardController:
  $totalPasien, $totalDokter, $totalRekamMedis, $totalPendaftaran, $totalPembayaran
  $deltaPasien, $deltaDokter, $deltaRekamMedis, $deltaPendaftaran, $deltaPembayaran
--}}
<div class="stat-grid">

  <div class="stat-card">
    <div class="stat-icon" style="background:#EFF6FF;">
      <i class="fa-solid fa-users" style="color:#3B82F6;"></i>
    </div>
    <div class="stat-body">
      <span class="stat-label">Total Pasien</span>
      <span class="stat-value">{{ number_format($totalPasien ?? 0) }}</span>
      <span class="stat-delta up">
        <i class="fa-solid fa-arrow-up"></i>
        {{ $deltaPasien ?? 0 }} dari bulan lalu
      </span>
    </div>
    <svg class="stat-sparkline" viewBox="0 0 80 30" preserveAspectRatio="none">
      <polyline points="0,25 13,20 26,22 39,15 52,18 65,12 80,8"
        fill="none" stroke="#3B82F6" stroke-width="2" />
    </svg>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:#F0FDF4;">
      <i class="fa-solid fa-user-doctor" style="color:#22C55E;"></i>
    </div>
    <div class="stat-body">
      <span class="stat-label">Total Dokter</span>
      <span class="stat-value">{{ number_format($totalDokter ?? 0) }}</span>
      <span class="stat-delta up">
        <i class="fa-solid fa-arrow-up"></i>
        {{ $deltaDokter ?? 0 }} dari bulan lalu
      </span>
    </div>
    <svg class="stat-sparkline" viewBox="0 0 80 30" preserveAspectRatio="none">
      <polyline points="0,28 13,24 26,26 39,20 52,22 65,16 80,14"
        fill="none" stroke="#22C55E" stroke-width="2" />
    </svg>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:#FAF5FF;">
      <i class="fa-solid fa-file-medical" style="color:#A855F7;"></i>
    </div>
    <div class="stat-body">
      <span class="stat-label">Total Rekam Medis</span>
      <span class="stat-value">{{ number_format($totalRekamMedis ?? 0) }}</span>
      <span class="stat-delta up">
        <i class="fa-solid fa-arrow-up"></i>
        {{ $deltaRekamMedis ?? 0 }} dari bulan lalu
      </span>
    </div>
    <svg class="stat-sparkline" viewBox="0 0 80 30" preserveAspectRatio="none">
      <polyline points="0,26 13,22 26,24 39,16 52,20 65,13 80,10"
        fill="none" stroke="#A855F7" stroke-width="2" />
    </svg>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:#FFF7ED;">
      <i class="fa-solid fa-calendar-check" style="color:#F97316;"></i>
    </div>
    <div class="stat-body">
      <span class="stat-label">Total Pendaftaran</span>
      <span class="stat-value">{{ number_format($totalPendaftaran ?? 0) }}</span>
      <span class="stat-delta up">
        <i class="fa-solid fa-arrow-up"></i>
        {{ $deltaPendaftaran ?? 0 }} dari bulan lalu
      </span>
    </div>
    <svg class="stat-sparkline" viewBox="0 0 80 30" preserveAspectRatio="none">
      <polyline points="0,27 13,22 26,24 39,18 52,21 65,14 80,11"
        fill="none" stroke="#F97316" stroke-width="2" />
    </svg>
  </div>

  <div class="stat-card">
    <div class="stat-icon" style="background:#F0FDFA;">
      <i class="fa-solid fa-wallet" style="color:#14B8A6;"></i>
    </div>
    <div class="stat-body">
      <span class="stat-label">Total Pembayaran</span>
      <span class="stat-value">{{ number_format($totalPembayaran ?? 0) }}</span>
      <span class="stat-delta up">
        <i class="fa-solid fa-arrow-up"></i>
        {{ $deltaPembayaran ?? 0 }} dari bulan lalu
      </span>
    </div>
    <svg class="stat-sparkline" viewBox="0 0 80 30" preserveAspectRatio="none">
      <polyline points="0,28 13,24 26,22 39,17 52,20 65,14 80,10"
        fill="none" stroke="#14B8A6" stroke-width="2" />
    </svg>
  </div>

</div>{{-- /stat-grid --}}

{{-- ===== MID ROW: Tabel + Chart ===== --}}
<div class="mid-row">

  {{-- Tabel Pendaftaran Menunggu --}}
  {{-- Data: $pendaftaranMenunggu (collection PendaftaranOnline dengan relasi pasien, dokter, jadwal) --}}
  <div class="card table-card">
    <div class="card-header">
      <div>
        <h3>Pendaftaran Menunggu Verifikasi</h3>
        @if(isset($pendaftaranMenunggu) && $pendaftaranMenunggu->count() > 0)
        <span class="badge-orange">{{ $pendaftaranMenunggu->count() }}</span>
        @endif
      </div>
      <a href="{{ route('admin.pendaftaran.index') }}" class="link-blue">Lihat Semua</a>
    </div>

    <div class="table-scroll">
      <table class="data-table">
        <thead>
          <tr>
            <th>No</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Jadwal</th>
            <th>Metode</th>
            <th>Status Pembayaran</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftaranMenunggu ?? [] as $i => $item)
          @php
          $namaPendaftar = $item->pasien->nama_lengkap ?? $item->pasien->user->name ?? '-';
          @endphp
          <tr>
            <td>{{ $i + 1 }}</td>
            <td>
                <div class="patient-cell">
                    <div class="avatar-sm">
                        <img
                            src="{{ optional(optional($item->pasien)->user)->foto_profil_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($namaPendaftar) }}"
                            alt="{{ $namaPendaftar }}">
                    </div>

                    <span>{{ $namaPendaftar }}</span>
                </div>
            </td>
            <td>dr. {{ $item->dokter->nama_lengkap ?? '-' }}</td>
            <td>
              {{ \Carbon\Carbon::parse($item->tanggal_daftar)->isoFormat('D MMM YYYY') }}<br>
              <small style="color:#94A3B8;">
                {{ $item->jadwal->jam_mulai ?? '' }} – {{ $item->jadwal->jam_selesai ?? '' }}
              </small>
            </td>
            <td>{{ ucfirst($item->metode_pembayaran) }}</td>
            <td>
              @php $sp = $item->status_pembayaran; @endphp
              <span class="badge-status {{ $sp === 'lunas' ? 'lunas' : ($sp === 'ditolak' ? 'ditolak' : 'menunggu') }}">
                {{ ucfirst(str_replace('_',' ',$sp)) }}
              </span>
            </td>
            <td>
              <div class="aksi-group">
                <a href="{{ route('admin.pendaftaran.index', ['detail' => $item->id]) }}"
                  class="btn-detail" title="Detail">
                  <i class="fa-solid fa-eye"></i>
                </a>
                <form method="POST"
                  action="{{ route('admin.pendaftaran.verifikasi', $item->id) }}"
                  style="display:inline;">
                  @csrf
                  @method('PATCH')
                  <input type="hidden" name="aksi" value="diperiksa">
                  <button type="submit" class="btn-verify"
                    onclick="return confirm('Verifikasi pendaftaran ini?')">
                    Verifikasi
                  </button>
                </form>
              </div>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="empty-row">
              <i class="fa-solid fa-inbox"></i> Tidak ada pendaftaran yang menunggu verifikasi.
            </td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>{{-- /table-scroll --}}
  </div>

  {{-- Chart Statistik 6 Bulan --}}
  {{-- Data: $chartLabels (array bulan), $chartPendaftaran, $chartDiterima --}}
  <div class="card chart-card">
    <div class="card-header">
      <h3>Statistik Pendaftaran (6 Bulan Terakhir)</h3>
      <select class="select-filter" id="chartFilter" onchange="filterChart(this.value)">
        <option value="6">6 Bulan Terakhir</option>
        <option value="3">3 Bulan Terakhir</option>
      </select>
    </div>
    <div class="chart-legend">
      <span class="legend-dot blue"></span> Pendaftaran
      <span class="legend-dot green" style="margin-left:12px;"></span> Diterima
    </div>
    <canvas id="statsChart" height="200"></canvas>
  </div>

</div>{{-- /mid-row --}}

{{-- ===== BOTTOM ROW ===== --}}
<div class="bottom-row">

  {{-- Pendapatan & Metode Pembayaran --}}
  {{-- Data: $pendapatanBulanIni, $deltaPendapatan, $metodePembayaran (array) --}}
  <div class="card bottom-card">

    <div class="card-header">
      <h3><i class="fa-solid fa-chart-line" style="color:#22C55E;"></i> Pendapatan Bulan Ini</h3>
    </div>
    <p class="revenue-value">
      Rp {{ number_format($pendapatanBulanIni ?? 0, 0, ',', '.') }}
    </p>
    <p class="revenue-delta">
      <i class="fa-solid fa-arrow-up"></i>
      {{ $deltaPendapatan ?? 0 }}% dari bulan lalu
    </p>
    <svg viewBox="0 0 200 50" width="100%" height="50" style="margin-top:6px;">
      <polyline points="0,45 30,38 60,42 90,28 120,32 150,18 200,12"
        fill="none" stroke="#22C55E" stroke-width="2" />
    </svg>

    <h4 class="sub-title">Metode Pembayaran</h4>
    <div class="donut-wrap">
      <canvas id="donutChart" width="120" height="120"></canvas>
      <div class="donut-legend">
        @php
        $tunai = $metodePembayaran['tunai'] ?? 0;
        $transfer = $metodePembayaran['transfer'] ?? 0;
        $qris = $metodePembayaran['qris'] ?? 0;
        $totalM = $tunai + $transfer + $qris;
        @endphp
        <div class="legend-row">
          <span class="dot" style="background:#3B82F6;"></span>
          Tunai
          <strong>{{ $tunai }} ({{ $totalM > 0 ? round($tunai/$totalM*100) : 0 }}%)</strong>
        </div>
        <div class="legend-row">
          <span class="dot" style="background:#22C55E;"></span>
          Transfer Bank
          <strong>{{ $transfer }} ({{ $totalM > 0 ? round($transfer/$totalM*100) : 0 }}%)</strong>
        </div>
        <div class="legend-row">
          <span class="dot" style="background:#FBBF24;"></span>
          QRIS
          <strong>{{ $qris }} ({{ $totalM > 0 ? round($qris/$totalM*100) : 0 }}%)</strong>
        </div>
        <div class="legend-row total-row">
          <strong>Total {{ $totalM }} (100%)</strong>
        </div>
      </div>
    </div>

  </div>

  {{-- Notifikasi Sistem --}}
  {{-- Data: $notifikasi (array aktivitas terbaru dari pendaftaran & rekam medis) --}}
  <div class="card bottom-card">
    <div class="card-header">
      <h3>Notifikasi Sistem</h3>
      <a href="{{ route('admin.pendaftaran.index') }}" class="link-blue">Lihat Semua</a>
    </div>
    <ul class="notif-list">

      @php
      // Pendaftaran baru hari ini
      $pendaftaranHariIni = $notifData['pendaftaran_hari_ini'] ?? 0;
      // Pembayaran menunggu
      $pembayaranMenunggu = $notifData['pembayaran_menunggu'] ?? 0;
      // Rekam medis baru
      $rekamMedisBaru = $notifData['rekam_medis_baru'] ?? 0;
      // Jadwal baru
      $jadwalBaru = $notifData['jadwal_baru'] ?? null;
      @endphp

      <li class="notif-item">
        <div class="notif-icon blue"><i class="fa-solid fa-user-plus"></i></div>
        <div class="notif-body">
          <span class="notif-title">Pendaftaran baru</span>
          <span class="notif-desc">{{ $pendaftaranHariIni }} pendaftaran baru hari ini</span>
        </div>
        <span class="notif-time">{{ now()->format('H:i') }}</span>
      </li>

      <li class="notif-item">
        <div class="notif-icon orange"><i class="fa-solid fa-credit-card"></i></div>
        <div class="notif-body">
          <span class="notif-title">Pembayaran menunggu verifikasi</span>
          <span class="notif-desc">{{ $pembayaranMenunggu }} pembayaran perlu diverifikasi</span>
        </div>
        <span class="notif-time">{{ now()->subMinutes(15)->format('H:i') }}</span>
      </li>

      <li class="notif-item">
        <div class="notif-icon teal"><i class="fa-solid fa-file-medical"></i></div>
        <div class="notif-body">
          <span class="notif-title">Rekam medis baru</span>
          <span class="notif-desc">{{ $rekamMedisBaru }} rekam medis baru hari ini</span>
        </div>
        <span class="notif-time">{{ now()->subMinutes(42)->format('H:i') }}</span>
      </li>

      @if($jadwalBaru)
      <li class="notif-item">
        <div class="notif-icon purple"><i class="fa-solid fa-calendar-plus"></i></div>
        <div class="notif-body">
          <span class="notif-title">Jadwal dokter baru</span>
          <span class="notif-desc">dr. {{ $jadwalBaru }} menambah jadwal baru</span>
        </div>
        <span class="notif-time">{{ now()->subHour()->format('H:i') }}</span>
      </li>
      @endif

      <li class="notif-item">
        <div class="notif-icon red"><i class="fa-solid fa-database"></i></div>
        <div class="notif-body">
          <span class="notif-title">Sistem backup</span>
          <span class="notif-desc">Backup data otomatis berhasil dilakukan</span>
        </div>
        <span class="notif-time">02:00</span>
      </li>

    </ul>
  </div>

  {{-- Informasi Klinik --}}
  {{-- Data: $pengaturan (model Pengaturan) --}}
  <div class="card bottom-card">
    <div class="card-header">
      <h3>Informasi Klinik</h3>
      <a href="{{ route('admin.pengaturan.index') }}" class="link-blue">Edit</a>
    </div>
    <div class="klinik-img-wrap">
      @if(isset($pengaturan) && $pengaturan->logo)
      <img src="{{ asset('storage/'.$pengaturan->logo) }}" alt="Logo Klinik" class="klinik-logo" />
      @else
      <div class="klinik-logo-placeholder">
        <i class="fa-solid fa-hospital fa-3x" style="color:#3B82F6;"></i>
      </div>
      @endif
    </div>
    <h4 class="klinik-name">{{ $pengaturan->nama_klinik ?? 'Klinik Sehat' }}</h4>
    <ul class="klinik-info-list">
      <li>
        <i class="fa-solid fa-location-dot"></i>
        {{ $pengaturan->alamat ?? '-' }}
      </li>
      <li>
        <i class="fa-solid fa-phone"></i>
        {{ $pengaturan->no_telepon ?? '-' }}
      </li>
      <li>
        <i class="fa-solid fa-envelope"></i>
        {{ $pengaturan->email ?? '-' }}
      </li>
      <li>
        <i class="fa-solid fa-clock"></i>
        @if(isset($pengaturan) && $pengaturan->jam_operasional)
        @php $jam = is_string($pengaturan->jam_operasional)
        ? json_decode($pengaturan->jam_operasional, true)
        : $pengaturan->jam_operasional;
        @endphp
        @foreach($jam ?? [] as $hari => $waktu)
        {{ $hari }}: {{ $waktu }}<br>
        @endforeach
        @else
        Senin – Sabtu: 08.00 – 20.00<br>Minggu: 09.00 – 14.00
        @endif
      </li>
    </ul>
  </div>

</div>{{-- /bottom-row --}}

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  // ===== DATA DARI CONTROLLER (JSON) =====
  const chartLabels = {!! json_encode($chartLabels ?? ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun']) !!};
  const chartPendaftaran = {!! json_encode($chartPendaftaran ?? [120, 145, 165, 180, 210, 260]) !!};
  const chartDiterima = {!! json_encode($chartDiterima ?? [65, 80, 95, 115, 140, 180]) !!};
  const donutTunai = {{ $metodePembayaran['tunai'] ?? 45 }};
  const donutTransfer = {{ $metodePembayaran['transfer'] ?? 78 }};
  const donutQris = {{ $metodePembayaran['qris'] ?? 64 }};

  // ===== LINE CHART STATISTIK =====
  const ctxLine = document.getElementById('statsChart').getContext('2d');
  const statsChart = new Chart(ctxLine, {
    type: 'line',
    data: {
      labels: chartLabels,
      datasets: [{
          label: 'Pendaftaran',
          data: chartPendaftaran,
          borderColor: '#3B82F6',
          backgroundColor: 'rgba(59,130,246,0.08)',
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: '#3B82F6',
        },
        {
          label: 'Diterima',
          data: chartDiterima,
          borderColor: '#22C55E',
          backgroundColor: 'rgba(34,197,94,0.06)',
          tension: 0.4,
          fill: true,
          pointRadius: 4,
          pointBackgroundColor: '#22C55E',
        }
      ]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: false },
        tooltip: { mode: 'index', intersect: false }
      },
      scales: {
        y: {
          beginAtZero: true,
          grid: { color: '#F1F5F9' },
          ticks: { color: '#94A3B8', font: { size: 11 } }
        },
        x: {
          grid: { display: false },
          ticks: { color: '#94A3B8', font: { size: 11 } }
        }
      }
    }
  });

  // ===== DONUT CHART METODE PEMBAYARAN =====
  const ctxDonut = document.getElementById('donutChart').getContext('2d');
  new Chart(ctxDonut, {
    type: 'doughnut',
    data: {
      labels: ['Tunai', 'Transfer Bank', 'QRIS'],
      datasets: [{
        data: [donutTunai, donutTransfer, donutQris],
        backgroundColor: ['#3B82F6', '#22C55E', '#FBBF24'],
        borderWidth: 2,
        borderColor: '#fff',
        hoverOffset: 4
      }]
    },
    options: {
      cutout: '68%',
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.label}: ${ctx.raw} (${Math.round(ctx.parsed / (donutTunai + donutTransfer + donutQris) * 100)}%)`
          }
        }
      }
    }
  });
</script>
@endpush
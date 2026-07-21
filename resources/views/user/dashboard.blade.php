@extends('layouts.user')

@section('title', 'Dashboard Pasien')
@section('page-title', 'Dashboard Pasien')

@section('content')

{{-- Welcome --}}
<div class="welcome">
  <h2>Selamat Datang, {{ Auth::user()->name }} 👋</h2>
  <p>Kelola informasi kesehatan dan pendaftaran Anda dengan mudah.</p>
</div>

{{-- ===== STAT CARDS ===== --}}
@php
$statusBayar = $pembayaranTerakhir?->status_pembayaran;
$statusBayarLabel = match($statusBayar) {
'lunas' => 'Lunas',
'ditolak' => 'Ditolak',
'menunggu' => 'Menunggu',
default => '-',
};

$antrianPillLabel = match($statusAntrianRealtime) {
'sedang_diperiksa'    => 'Sedang Diperiksa',
'menunggu_giliran'    => $sisaAntrianDidepan > 0
    ? 'Menunggu Giliran (' . $sisaAntrianDidepan . ' pasien di depan)'
    : 'Menunggu Giliran',
'menunggu_konfirmasi' => 'Menunggu Konfirmasi Pembayaran',
'selesai'             => 'Selesai Diperiksa',
'dibatalkan'          => 'Dibatalkan',
default               => null,
};
// Warna pill: hijau kalau benar-benar sedang diperiksa sekarang,
// oranye kalau masih menunggu giliran / konfirmasi.
$antrianPillColor = $statusAntrianRealtime === 'sedang_diperiksa' ? 'green' : 'orange';
@endphp

<div class="stat-grid-user">
  <div class="stat-card-user">
    <div class="stat-icon-user blue"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="stat-card-body">
      <span class="stat-label-user">Pendaftaran Aktif</span>
      <span class="stat-value-user blue">{{ $pendaftaranAktifCount }}</span>
      <span class="stat-sub">Pendaftaran yang sedang berjalan</span>
    </div>
  </div>

  <div class="stat-card-user">
    <div class="stat-icon-user green"><i class="fa-solid fa-credit-card"></i></div>
    <div class="stat-card-body">
      <span class="stat-label-user">Status Pembayaran</span>
      <span class="stat-value-user green">{{ $statusBayarLabel }}</span>
      <span class="stat-sub">Pembayaran terakhir Anda</span>
    </div>
  </div>

  <div class="stat-card-user">
    <div class="stat-icon-user purple"><i class="fa-solid fa-user-group"></i></div>
    <div class="stat-card-body">
      <span class="stat-label-user">Nomor Antrian Hari Ini</span>
      <span class="stat-value-user purple">{{ $antrianAktif?->nomor_antrian ?? '-' }}</span>
      @if($antrianPillLabel)
      <span class="stat-pill {{ $antrianPillColor }}">{{ $antrianPillLabel }}</span>
      @else
      <span class="stat-sub">Belum ada antrian aktif</span>
      @endif
    </div>
  </div>

  <div class="stat-card-user">
    <div class="stat-icon-user orange"><i class="fa-solid fa-folder-open"></i></div>
    <div class="stat-card-body">
      <span class="stat-label-user">Rekam Medis</span>
      <span class="stat-value-user orange">{{ $totalRekamMedis }}</span>
      <span class="stat-sub">Riwayat pemeriksaan Anda</span>
    </div>
  </div>
</div>

{{-- ===== ANTRIAN + JADWAL MENDATANG ===== --}}
<div class="row-antrian-jadwal">

  {{-- ANTRIAN --}}
  <div class="card-user">
    <div class="card-header-user">
      <h3>Nomor Antrian Hari Ini</h3>
    </div>

    @if($antrianAktif)
    <div class="antrian-body">
      <div class="antrian-illustration">
        <svg viewBox="0 0 150 130" xmlns="http://www.w3.org/2000/svg">
          <rect x="0" y="0" width="150" height="130" fill="none" />
          <rect x="100" y="14" width="34" height="92" rx="4" fill="#DBEAFE" />
          <circle cx="123" cy="58" r="2.4" fill="#93C5FD" />
          <rect x="14" y="98" width="122" height="6" rx="3" fill="#C7D9F7" />
          <rect x="22" y="70" width="98" height="28" rx="6" fill="#BFDBFE" />
          <circle cx="58" cy="58" r="11" fill="#2563EB" />
          <rect x="46" y="68" width="24" height="26" rx="8" fill="#2563EB" />
          <circle cx="92" cy="56" r="11" fill="#1D4ED8" />
          <rect x="80" y="66" width="24" height="28" rx="8" fill="#1D4ED8" />
        </svg>
      </div>

      <div class="antrian-info">
        <p class="antrian-label">Nomor Antrian Anda</p>
        <p class="antrian-number">{{ $antrianAktif->nomor_antrian ?? '-' }}</p>

        <div class="antrian-detail-grid">
          <div class="antrian-detail-item">
            <i class="fa-solid fa-stethoscope"></i>
            <div class="antrian-detail-text">
              <span class="dt-label">Poli</span>
              <span class="dt-value">{{ $antrianAktif->dokter->spesialisasi ?? 'Poli Umum' }}</span>
            </div>
          </div>
          <div class="antrian-detail-item">
            <i class="fa-solid fa-user-doctor"></i>
            <div class="antrian-detail-text">
              <span class="dt-label">Dokter</span>
              <span class="dt-value">dr. {{ $antrianAktif->dokter->nama_lengkap ?? '-' }}</span>
            </div>
          </div>
          <div class="antrian-detail-item">
            <i class="fa-regular fa-calendar"></i>
            <div class="antrian-detail-text">
              <span class="dt-label">Jadwal</span>
              <span class="dt-value">
                {{ \Carbon\Carbon::parse($antrianAktif->tanggal_daftar)->isoFormat('D MMMM YYYY') }},
                {{ $antrianAktif->jadwal->jam_mulai ?? '' }} WIB
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="antrian-note">
      <i class="fa-solid fa-circle-info"></i>
      @if($statusAntrianRealtime === 'sedang_diperiksa')
      <p>Nomor antrian Anda sedang diperiksa sekarang. Silakan menuju ruang periksa dokter.</p>
      @elseif($statusAntrianRealtime === 'menunggu_giliran' && $sisaAntrianDidepan > 0)
      <p>Masih ada {{ $sisaAntrianDidepan }} pasien sebelum giliran Anda. Harap tetap berada di ruang tunggu.</p>
      @else
      <p>Harap menunggu hingga nomor antrian Anda dipanggil. Terima kasih telah mempercayakan kesehatan Anda kepada kami.</p>
      @endif
    </div>
    @else
    <div class="antrian-empty">
      <i class="fa-solid fa-user-group fa-2x"></i>
      <p>Belum ada antrian aktif untuk hari ini.</p>
      <a href="{{ route('user.pendaftaran.create') }}" class="btn-daftar"><i class="fa-solid fa-plus"></i> Daftar Sekarang</a>
    </div>
    @endif
  </div>

  {{-- JADWAL MENDATANG --}}
  <div class="card-user">
    <div class="card-header-user">
      <h3>Jadwal Mendatang</h3>
      <a href="{{ route('user.pendaftaran.index') }}" class="link-blue-user">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
    </div>

    @if($antrianAktif)
    @php
    $statusLabelJm = match($statusAntrianRealtime) {
        'sedang_diperiksa' => 'Sedang Diperiksa',
        'menunggu_giliran' => 'Menunggu Giliran',
        'selesai'          => 'Selesai',
        'dibatalkan'       => 'Dibatalkan',
        default            => 'Terjadwal',
    };
    // Kelas CSS badge tetap satu kata supaya cocok dengan style yang ada
    // (badge-status.diperiksa / .terjadwal / .dibatalkan / .selesai).
    $statusBadgeClassJm = match($statusAntrianRealtime) {
        'sedang_diperiksa' => 'diperiksa',
        'menunggu_giliran' => 'menunggu',
        'selesai'          => 'selesai',
        'dibatalkan'       => 'dibatalkan',
        default            => 'terjadwal',
    };
    @endphp
    <div class="jadwal-mendatang-item">
      <div class="jm-date">
        <span class="jm-day">{{ \Carbon\Carbon::parse($antrianAktif->tanggal_daftar)->format('d') }}</span>
        <span class="jm-month">{{ strtoupper(\Carbon\Carbon::parse($antrianAktif->tanggal_daftar)->locale('id')->isoFormat('MMM')) }}</span>
      </div>
      <div class="jm-info">
        <p class="jm-poli">{{ $antrianAktif->dokter->spesialisasi ?? 'Poli Umum' }}</p>
        <p class="jm-doctor">dr. {{ $antrianAktif->dokter->nama_lengkap ?? '-' }}</p>
      </div>
      <span class="jm-time-badge">{{ $antrianAktif->jadwal->jam_mulai ?? '-' }} WIB</span>
    </div>

    <div class="jadwal-mendatang-rows">
      <div class="jm-row">
        <span class="jm-row-label">Lokasi</span>
        <span class="jm-row-value">Klinik Sehat - {{ $antrianAktif->dokter->spesialisasi ?? 'Poli Umum' }}</span>
      </div>
      <div class="jm-row">
        <span class="jm-row-label">Jenis Kunjungan</span>
        <span class="jm-row-value">{{ $antrianAktif->keluhan_awal ?? 'Pemeriksaan Umum' }}</span>
      </div>
      <div class="jm-row">
        <span class="jm-row-label">Status</span>
        <span class="badge-status {{ $statusBadgeClassJm }}">{{ $statusLabelJm }}</span>
      </div>
    </div>

    <a href="{{ route('user.pendaftaran.show', $antrianAktif->id) }}" class="btn-outline-block">
      <i class="fa-regular fa-calendar"></i> Lihat Detail
    </a>
    @else
    <div class="jadwal-empty">
      <i class="fa-regular fa-calendar-xmark fa-2x"></i>
      <p>Tidak ada jadwal mendatang.</p>
    </div>
    @endif
  </div>
</div>

{{-- ===== 3 KOLOM BAWAH ===== --}}
<div class="dashboard-grid">

  {{-- RIWAYAT PENDAFTARAN TERAKHIR --}}
  <div class="col-left">
    <div class="card-user card-user-flex">
      <div class="card-header-user">
        <h3>Riwayat Pendaftaran Terakhir</h3>
        <a href="{{ route('user.pendaftaran.index') }}" class="link-blue-user">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="riwayat-list card-list-area">
        @forelse($pendaftaranTerbaru as $item)
        @php
        $sp = $item->status_pendaftaran;
        $badgeClass = match($sp) {
        'selesai' => 'selesai',
        'dibatalkan' => 'dibatalkan',
        'diperiksa' => 'diperiksa',
        default => 'menunggu',
        };
        @endphp
        <div class="riwayat-item">
          <div class="rw-date">
            <span class="rw-day">{{ \Carbon\Carbon::parse($item->tanggal_daftar)->format('d') }}</span>
            <span class="rw-month">{{ strtoupper(\Carbon\Carbon::parse($item->tanggal_daftar)->locale('id')->isoFormat('MMM')) }}</span>
          </div>
          <div class="rw-info">
            <p class="rw-doctor">dr. {{ $item->dokter->nama_lengkap ?? '-' }}</p>
            <p class="rw-poli">{{ $item->dokter->spesialisasi ?? 'Poli Umum' }}</p>
            <p class="rw-time"><i class="fa-regular fa-clock"></i> {{ $item->jadwal->jam_mulai ?? '-' }} WIB</p>
          </div>
          <div class="rw-right">
            <span class="badge-status {{ $badgeClass }}">{{ ucfirst($sp) }}</span>
            @if($item->nomor_antrian)
            <span class="rw-antrian">{{ $item->nomor_antrian }}</span>
            @endif
          </div>
        </div>
        @empty
        <p class="empty-td">Belum ada riwayat pendaftaran.</p>
        @endforelse
      </div>

      <a href="{{ route('user.pendaftaran.index') }}" class="btn-outline-block">Lihat Semua Riwayat</a>
    </div>
  </div>

  {{-- STATUS PEMBAYARAN TERAKHIR --}}
  <div class="col-mid">
    <div class="card-user card-user-flex">
      <div class="card-header-user">
        <h3>Status Pembayaran Terakhir</h3>
        <a href="{{ route('user.status') }}" class="link-blue-user">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="card-list-area">
        @if($pembayaranTerakhir)
        @php
        $spb = $pembayaranTerakhir->status_pembayaran;
        $hlClass = $spb === 'lunas' ? '' : ($spb === 'ditolak' ? 'red' : 'orange');
        $hlIcon = $spb === 'lunas' ? 'fa-check' : ($spb === 'ditolak' ? 'fa-xmark' : 'fa-clock');
        $hlTitle = $spb === 'lunas' ? 'Pembayaran Lunas' : ($spb === 'ditolak' ? 'Pembayaran Ditolak' : 'Menunggu Verifikasi');
        $hlSub = $spb === 'lunas'
        ? 'Terima kasih, pembayaran Anda telah diterima.'
        : ($spb === 'ditolak'
        ? ($pembayaranTerakhir->catatan_admin ?: 'Pembayaran Anda ditolak, silakan unggah ulang bukti bayar.')
        : 'Pembayaran Anda sedang diverifikasi oleh admin.');
        @endphp
        <div class="pembayaran-highlight {{ $hlClass }}">
          <div class="ph-icon"><i class="fa-solid {{ $hlIcon }}"></i></div>
          <div>
            <p class="ph-title">{{ $hlTitle }}</p>
            <p class="ph-sub">{{ $hlSub }}</p>
          </div>
        </div>

        <div class="pembayaran-detail-rows">
          <div class="pd-row">
            <span class="pd-label">Kode Pendaftaran</span>
            <span class="pd-value">REG-{{ str_pad($pembayaranTerakhir->id, 7, '0', STR_PAD_LEFT) }}</span>
          </div>
          <div class="pd-row">
            <span class="pd-label">Tanggal Bayar</span>
            <span class="pd-value">{{ \Carbon\Carbon::parse($pembayaranTerakhir->updated_at)->isoFormat('D MMMM YYYY') }}</span>
          </div>
          <div class="pd-row">
            <span class="pd-label">Metode Pembayaran</span>
            <span class="pd-value">{{ ucfirst($pembayaranTerakhir->metode_pembayaran ?? '-') }}</span>
          </div>
          <div class="pd-row">
            <span class="pd-label">Total Bayar</span>
            <span class="pd-value total">Rp 50.000</span>
          </div>
        </div>
        @else
        <p class="empty-td">Belum ada data pembayaran.</p>
        @endif
      </div>

      <a href="{{ route('user.status') }}" class="btn-outline-block">Lihat Detail Pembayaran</a>
    </div>
  </div>

  {{-- REKAM MEDIS TERAKHIR --}}
  <div class="col-right">
    <div class="card-user card-user-flex">
      <div class="card-header-user">
        <h3>Rekam Medis Terakhir</h3>
        <a href="{{ route('user.rekam-medis.index') }}" class="link-blue-user">Lihat Semua <i class="fa-solid fa-arrow-right"></i></a>
      </div>

      <div class="rekam-list card-list-area">
        @forelse($rekamMedisTerbaru as $rm)
        <div class="rekam-item">
          <div class="rekam-icon"><i class="fa-solid fa-file-medical"></i></div>
          <div class="rekam-info">
            <p class="rekam-date">{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->isoFormat('D MMMM YYYY') }}</p>
            <p class="rekam-diagnosa">{{ $rm->diagnosa }}</p>
            <p class="rekam-dokter">dr. {{ $rm->dokter->nama_lengkap ?? '-' }}</p>
          </div>
          <a href="{{ route('user.rekam-medis.show', $rm->id) }}" class="btn-detail-sm">Lihat</a>
        </div>
        @empty
        <p class="empty-td">Belum ada rekam medis.</p>
        @endforelse
      </div>

      <a href="{{ route('user.rekam-medis.index') }}" class="btn-outline-block">Lihat Semua Rekam Medis</a>
    </div>
  </div>

</div>
@endsection
{{-- ============================================================
     resources/views/user/jadwal-dokter/index.blade.php
     ============================================================ --}}
@extends('layouts.user')

@section('title', 'Jadwal Dokter')
@section('page-title', 'Jadwal Dokter')

@push('styles')
<style>
  .jd-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    max-width: 100%;
    overflow-x: hidden;
  }

  .jd-page .card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  }

  /* ── Header info ── */
  .jd-page .intro-card {
    padding: 18px 20px;
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .jd-page .intro-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #DBEAFE;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }

  .jd-page .intro-title {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px;
  }

  .jd-page .intro-sub {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
  }

  /* ── Toolbar filter ── */
  .jd-page .toolbar {
    padding: 18px 20px;
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
    align-items: end;
  }

  .jd-page .toolbar .field {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .jd-page .toolbar label {
    font-size: 12.5px;
    font-weight: 600;
    color: #334155;
  }

  .jd-page .toolbar input,
  .jd-page .toolbar select {
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 13.5px;
    color: #334155;
    background: #F8FAFC;
    min-width: 170px;
  }

  .jd-page .search-field {
    position: relative;
    min-width: 220px;
    flex: 1;
  }

  .jd-page .search-field i {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
  }

  .jd-page .search-field input {
    width: 100%;
    box-sizing: border-box;
  }

  .jd-page .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #2563EB;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
  }

  .jd-page .btn-primary:hover {
    background: #1D4ED8;
  }

  /* ── Kartu dokter ── */
  .jd-page .dokter-card {
    padding: 20px;
    display: grid;
    grid-template-columns: auto 1fr auto auto;
    gap: 24px;
    align-items: start;
    min-width: 0;
  }

  @media (max-width:1000px) {
    .jd-page .dokter-card {
      grid-template-columns: 1fr;
    }
  }

  .jd-page .avatar-dokter {
    width: 64px;
    height: 64px;
    border-radius: 14px;
    background: #DBEAFE;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 22px;
    flex-shrink: 0;
  }

  .jd-page .dokter-nama {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px;
  }

  .jd-page .dokter-spesialis {
    font-size: 13.5px;
    color: #2563EB;
    font-weight: 600;
    margin: 0 0 4px;
  }

  .jd-page .dokter-poli {
    font-size: 12.5px;
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .jd-page .jadwal-praktek-title {
    font-size: 12.5px;
    color: #64748B;
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .jd-page .badge-hari-ini {
    background: #DCFCE7;
    color: #15803D;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 9px;
    border-radius: 999px;
  }

  .jd-page .jadwal-blocks {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
  }

  .jd-page .jadwal-block {
    font-size: 12.5px;
  }

  .jd-page .jadwal-block .hari-label {
    color: #0F172A;
    font-weight: 600;
    margin-bottom: 2px;
  }

  .jd-page .jadwal-block .jam-label {
    color: #64748B;
  }

  .jd-page .slot-title {
    font-size: 12.5px;
    color: #64748B;
    margin-bottom: 8px;
  }

  .jd-page .slot-list {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    max-width: 280px;
  }

  .jd-page .slot-btn {
    border: 1px solid #93C5FD;
    color: #2563EB;
    background: #fff;
    font-size: 12.5px;
    font-weight: 600;
    padding: 6px 12px;
    border-radius: 8px;
    cursor: default;
  }

  .jd-page .slot-btn.penuh {
    border-color: #E2E8F0;
    color: #CBD5E1;
    text-decoration: line-through;
  }

  .jd-page .slot-empty {
    font-size: 12.5px;
    color: #94A3B8;
  }

  .jd-page .action-col {
    display: flex;
    flex-direction: column;
    align-items: stretch;
    gap: 8px;
    min-width: 160px;
  }

  .jd-page .btn-daftar {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #2563EB;
    color: #fff;
    border: none;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
  }

  .jd-page .btn-daftar:hover {
    background: #1D4ED8;
  }

  .jd-page .link-detail {
    text-align: center;
    font-size: 13px;
    color: #2563EB;
    font-weight: 600;
    text-decoration: none;
  }

  .jd-page .link-detail:hover {
    text-decoration: underline;
  }

  .jd-page .empty-state {
    text-align: center;
    padding: 48px 20px;
    color: #94A3B8;
  }

  .jd-page .empty-state i {
    font-size: 32px;
    display: block;
    margin-bottom: 10px;
    color: #CBD5E1;
  }

  .jd-page .info-footer {
    padding: 14px 20px;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 12px;
    font-size: 13px;
    color: #1D4ED8;
    display: flex;
    align-items: center;
    gap: 10px;
  }
</style>
@endpush

@section('content')
<div class="jd-page">

  {{-- Intro --}}
  <div class="card intro-card">
    <div class="intro-icon"><i class="fa-solid fa-calendar-days"></i></div>
    <div>
      <p class="intro-title">Jadwal Dokter</p>
      <p class="intro-sub">Pilih dokter dan jadwal yang tersedia untuk melakukan pendaftaran.</p>
    </div>
  </div>

  {{-- Filter toolbar --}}
  <form method="GET" action="{{ route('user.jadwal-dokter.index') }}" class="card toolbar">
    <div class="field search-field">
      <label>Cari Dokter / Poli</label>
      <div style="position:relative;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari dokter atau poli...">
        <i class="fa-solid fa-magnifying-glass"></i>
      </div>
    </div>

    <div class="field">
      <label>Pilih Poli</label>
      <select name="poli">
        <option value="semua">Semua Poli</option>
        @foreach($daftarPoli as $poli)
        <option value="{{ $poli }}" {{ request('poli') == $poli ? 'selected' : '' }}>{{ $poli }}</option>
        @endforeach
      </select>
    </div>

    <div class="field">
      <label>Pilih Hari</label>
      <select name="hari">
        <option value="semua">Semua Hari</option>
        @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $h)
        <option value="{{ $h }}" {{ request('hari') == $h ? 'selected' : '' }}>{{ $h }}</option>
        @endforeach
      </select>
    </div>

    <div class="field">
      <label>Tanggal</label>
      <input type="date" name="tanggal" value="{{ $tanggal->format('Y-m-d') }}">
    </div>

    <button type="submit" class="btn-primary"><i class="fa-solid fa-filter"></i> Filter</button>
  </form>

  {{-- List dokter --}}
  @forelse($dokters as $dokter)
  @php
  $nama = preg_split('/\s+/', trim($dokter->nama_lengkap));
  $inisial = strtoupper(substr($nama[0] ?? 'D',0,1).substr($nama[1] ?? '',0,1));
  @endphp
  <div class="card dokter-card">

    @if($dokter->punya_foto)
      <img src="{{ $dokter->foto_profil_url }}" alt="dr. {{ $dokter->nama_lengkap }}" class="avatar-dokter" style="object-fit:cover;">
    @else
      <div class="avatar-dokter">{{ $inisial }}</div>
    @endif

    <div>
      <p class="dokter-nama">{{ $dokter->nama_lengkap }}</p>
      <p class="dokter-spesialis">Spesialis {{ $dokter->spesialisasi }}</p>
      <div class="dokter-poli"><i class="fa-solid fa-hospital"></i> Poli {{ $dokter->spesialisasi }}</div>

      <div class="jadwal-praktek-title" style="margin-top:12px;">
        Jadwal Praktek
        @if($dokter->jadwal_hari_terpilih)
        <span class="badge-hari-ini">Hari Ini</span>
        @endif
      </div>
      <div class="jadwal-blocks">
        @forelse($dokter->jadwals as $j)
        <div class="jadwal-block">
          <div class="hari-label">{{ $j->hari }}</div>
          <div class="jam-label">{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</div>
        </div>
        @empty
        <span class="slot-empty">Belum ada jadwal aktif.</span>
        @endforelse
      </div>
    </div>

    <div>
      <div class="slot-title">Jadwal Tersedia ({{ $tanggal->translatedFormat('d M Y') }})</div>
      @if($dokter->slot_tersedia->isNotEmpty())
      <div class="slot-list">
        @foreach($dokter->slot_tersedia as $slot)
        <span class="slot-btn {{ $slot['penuh'] ? 'penuh' : '' }}">{{ $slot['label'] }}</span>
        @endforeach
      </div>
      @else
      <span class="slot-empty">Tidak praktik pada tanggal ini.</span>
      @endif
    </div>

    <div class="action-col">
      @if($dokter->jadwal_hari_terpilih && $dokter->slot_tersedia->isNotEmpty())
      <a href="{{ route('user.pendaftaran.create', ['dokter_id' => $dokter->id, 'jadwal_id' => $dokter->jadwal_hari_terpilih->id]) }}"
        class="btn-daftar">
        <i class="fa-solid fa-calendar-plus"></i> Daftar Sekarang
      </a>
      @else
      <button class="btn-daftar" style="background:#CBD5E1;cursor:not-allowed;" disabled>
        <i class="fa-solid fa-calendar-xmark"></i> Tidak Tersedia
      </button>
      @endif
      <a href="{{ route('user.jadwal-dokter.index', ['search' => $dokter->nama_lengkap]) }}" class="link-detail">
        Lihat Detail <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

  </div>
  @empty
  <div class="card empty-state">
    <i class="fa-regular fa-calendar-xmark"></i>
    Tidak ada dokter/jadwal yang cocok dengan filter Anda.
  </div>
  @endforelse

  <div class="info-footer">
    <i class="fa-solid fa-circle-info"></i>
    Jadwal dapat berubah sewaktu-waktu. Silakan periksa kembali sebelum melakukan pendaftaran.
  </div>

</div>
@endsection
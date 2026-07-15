@extends('layouts.admin')

@section('title', 'Poli')
@section('page-title', 'Poli')

@section('breadcrumb')
<span class="bc-sep">/</span>
<span class="bc-current">Poli</span>
@endsection

@section('content')

<div class="page-header">
  <div></div>
  <a href="{{ route('admin.poli.create') }}" class="btn-tambah-poli">
    <i class="fa-solid fa-plus"></i> Tambah Poli
  </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- ===== HERO BANNER ===== --}}
<div class="poli-hero">
  <div class="poli-hero-text">
    <h2>Kelola Data Poli<br>Klinik dengan Mudah</h2>
    <p>Atur dan kelola seluruh data poli yang tersedia di Klinik Sehat secara terstruktur dan efisien.</p>

    <div class="poli-hero-stats">
      <div class="phs-item">
        <div class="phs-icon" style="background:rgba(59,130,246,.15); color:#93C5FD;">
          <i class="fa-solid fa-hospital"></i>
        </div>
        <div>
          <div class="phs-value">{{ $totalPoli }}</div>
          <div class="phs-label">Total Poli</div>
        </div>
      </div>
      <div class="phs-item">
        <div class="phs-icon" style="background:rgba(34,197,94,.15); color:#86EFAC;">
          <i class="fa-solid fa-user-doctor"></i>
        </div>
        <div>
          <div class="phs-value">{{ $dokterAktif }}</div>
          <div class="phs-label">Dokter Aktif</div>
        </div>
      </div>
      <div class="phs-item">
        <div class="phs-icon" style="background:rgba(251,146,60,.15); color:#FDBA74;">
          <i class="fa-solid fa-calendar-day"></i>
        </div>
        <div>
          <div class="phs-value">{{ $jadwalHariIni }}</div>
          <div class="phs-label">Jadwal Hari Ini</div>
        </div>
      </div>
    </div>
  </div>

  <div class="poli-hero-art">
    <div class="pha-ring pha-ring-1"></div>
    <div class="pha-ring pha-ring-2"></div>
    <div class="pha-card">
      <i class="fa-solid fa-stethoscope"></i>
    </div>
    <div class="pha-badge pha-badge-1"><i class="fa-solid fa-heart-pulse"></i></div>
    <div class="pha-badge pha-badge-2"><i class="fa-solid fa-tablet-screen-button"></i></div>
    <div class="pha-badge pha-badge-3"><i class="fa-solid fa-notes-medical"></i></div>
  </div>
</div>

{{-- ===== DAFTAR POLI ===== --}}
<div class="poli-list-header">
  <div>
    <h3>Daftar Poli</h3>
    <p>Berikut adalah daftar seluruh poli yang tersedia di Klinik Sehat.</p>
  </div>

  <form method="GET" class="poli-filter-form">
    <select name="status" class="poli-status-select" onchange="this.form.submit()">
      <option value="semua" {{ request('status', 'semua') == 'semua' ? 'selected' : '' }}>Semua Status</option>
      <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
      <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
    </select>
  </form>
</div>

<div class="poli-grid">
  @forelse($polis as $poli)
  @php
  $icons = [
  'Poli Umum' => ['fa-stethoscope', '#3B82F6', '#EFF6FF'],
  'Poli Anak' => ['fa-baby', '#EC4899', '#FDF2F8'],
  'Poli Gigi' => ['fa-tooth', '#14B8A6', '#F0FDFA'],
  'Poli Penyakit Dalam' => ['fa-user-doctor', '#2563EB', '#DBEAFE'],
  'Poli Saraf' => ['fa-brain', '#A855F7', '#FAF5FF'],
  'Poli Jantung' => ['fa-heart-pulse', '#EF4444', '#FEF2F2'],
  'Poli Paru' => ['fa-lungs', '#06B6D4', '#ECFEFF'],
  'Poli Kandungan' => ['fa-person-pregnant', '#8B5CF6', '#F5F3FF'],
  'Poli Bedah' => ['fa-user-doctor', '#DC2626', '#FEF2F2'],
  'Poli Mata' => ['fa-eye', '#0EA5E9', '#F0F9FF'],
  'Poli THT' => ['fa-ear-listen', '#10B981', '#ECFDF5'],
  'Poli Kulit dan Kelamin' => ['fa-hand-sparkles', '#F59E0B', '#FFFBEB'],
  'Poli Ortopedi' => ['fa-bone', '#7C3AED', '#F5F3FF'],
  'Poli Urologi' => ['fa-kidneys', '#0891B2', '#ECFEFF'],
  'Poli Psikiatri' => ['fa-head-side-virus', '#9333EA', '#FAF5FF'],
  'Poli Gizi' => ['fa-apple-whole', '#22C55E', '#F0FDF4'],
  'Poli Rehabilitasi Medik' => ['fa-person-walking', '#0F766E', '#F0FDFA'],
  'Poli Anestesi' => ['fa-syringe', '#6366F1', '#EEF2FF'],
  'Poli Laboratorium' => ['fa-flask', '#EAB308', '#FEFCE8'],
  'Poli Radiologi' => ['fa-x-ray', '#475569', '#F8FAFC'],
  'Poli Fisioterapi' => ['fa-dumbbell', '#F97316', '#FFF7ED'],
  'Poli Hemodialisa' => ['fa-droplet', '#2563EB', '#EFF6FF'],
  'Poli Vaksinasi' => ['fa-syringe', '#10B981', '#ECFDF5'],
  'Poli MCU' => ['fa-notes-medical', '#0EA5E9', '#F0F9FF'],
  'Poli Telemedicine' => ['fa-laptop-medical', '#6366F1', '#EEF2FF'],
  ];

  [$icon, $iconColor, $iconBg] = $icons[$poli->nama_poli] ?? ['fa-hospital', '#3B82F6', '#EFF6FF'];
  @endphp
  <div class="poli-card">
    <div class="pc-icon" style="background:{{ $iconBg }}; color:{{ $iconColor }};">
      <i class="fa-solid {{ $icon }}"></i>
    </div>
    <h4 class="pc-name">{{ $poli->nama_poli }}</h4>
    <p class="pc-desc">{{ $poli->deskripsi }}</p>

    <div class="pc-meta">
      <span class="pc-dokter"><i class="fa-solid fa-user"></i> {{ $poli->dokters_count }} Dokter</span>
      <span class="pc-badge {{ $poli->is_active ? 'pc-badge-aktif' : 'pc-badge-nonaktif' }}">
        {{ $poli->is_active ? 'Aktif' : 'Nonaktif' }}
      </span>
    </div>

    <a href="{{ route('admin.poli.show', $poli->id) }}" class="pc-link">
      Lihat Detail <i class="fa-solid fa-arrow-right"></i>
    </a>
  </div>
  @empty
  <div class="poli-empty">
    <i class="fa-solid fa-hospital"></i>
    <p>Belum ada data poli. Klik "Tambah Poli" untuk menambahkan.</p>
  </div>
  @endforelse
</div>

@endsection

@push('styles')
<style>
  .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }

  .alert {
    border-radius: 10px;
    padding: 12px 16px;
    font-size: 13px;
    margin-bottom: 18px;
  }

  .alert-success {
    background: #DCFCE7;
    color: #15803D;
    border: 1px solid #BBF7D0;
  }

  .alert-danger {
    background: #FEE2E2;
    color: #B91C1C;
    border: 1px solid #FECACA;
  }

  .btn-tambah-poli {
    background: #2563EB;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 10px 18px;
    font-weight: 600;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    text-decoration: none;
  }

  .btn-tambah-poli:hover {
    background: #1D4ED8;
  }

  /* ===== HERO ===== */
  .poli-hero {
    position: relative;
    overflow: hidden;
    border-radius: 20px;
    background: linear-gradient(120deg, #1E3A8A 0%, #1D4ED8 45%, #3B82F6 100%);
    color: #fff;
    padding: 36px 40px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-bottom: 28px;
  }

  .poli-hero-text h2 {
    font-size: 26px;
    font-weight: 800;
    line-height: 1.25;
    margin: 0 0 10px;
  }

  .poli-hero-text p {
    font-size: 14px;
    color: #DBEAFE;
    max-width: 420px;
    margin: 0 0 22px;
  }

  .poli-hero-stats {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
  }

  .phs-item {
    display: flex;
    align-items: center;
    gap: 10px;
    background: rgba(255, 255, 255, .08);
    border: 1px solid rgba(255, 255, 255, .15);
    border-radius: 12px;
    padding: 10px 16px;
    backdrop-filter: blur(4px);
  }

  .phs-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }

  .phs-value {
    font-size: 18px;
    font-weight: 800;
    line-height: 1;
  }

  .phs-label {
    font-size: 11px;
    color: #DBEAFE;
    margin-top: 2px;
  }

  .poli-hero-art {
    position: relative;
    width: 180px;
    height: 180px;
    flex-shrink: 0;
    display: none;
  }

  @media (min-width: 900px) {
    .poli-hero-art {
      display: block;
    }
  }

  .pha-ring {
    position: absolute;
    border-radius: 50%;
    border: 1.5px dashed rgba(255, 255, 255, .3);
  }

  .pha-ring-1 {
    inset: 0;
  }

  .pha-ring-2 {
    inset: 22px;
    border-style: solid;
    border-color: rgba(255, 255, 255, .15);
  }

  .pha-card {
    position: absolute;
    inset: 50px;
    background: rgba(255, 255, 255, .15);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    color: #fff;
    border: 1px solid rgba(255, 255, 255, .25);
  }

  .pha-badge {
    position: absolute;
    width: 38px;
    height: 38px;
    border-radius: 11px;
    background: #fff;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    box-shadow: 0 6px 16px rgba(0, 0, 0, .2);
  }

  .pha-badge-1 {
    top: -6px;
    right: 10px;
  }

  .pha-badge-2 {
    bottom: 6px;
    left: -10px;
  }

  .pha-badge-3 {
    bottom: -10px;
    right: 20px;
  }

  /* ===== LIST HEADER ===== */
  .poli-list-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 16px;
    flex-wrap: wrap;
  }

  .poli-list-header h3 {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 4px;
  }

  .poli-list-header p {
    font-size: 13px;
    color: #64748B;
    margin: 0;
  }

  .poli-status-select {
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 9px 14px;
    font-size: 13px;
    color: #334155;
    background: #fff;
  }

  /* ===== GRID ===== */
  .poli-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
  }

  @media (max-width: 1200px) {
    .poli-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 620px) {
    .poli-grid {
      grid-template-columns: 1fr;
    }
  }

  .poli-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    padding: 20px;
    display: flex;
    flex-direction: column;
    transition: box-shadow .15s, transform .15s;
  }

  .poli-card:hover {
    box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
    transform: translateY(-2px);
  }

  .pc-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    margin-bottom: 14px;
  }

  .pc-name {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 6px;
  }

  .pc-desc {
    font-size: 12.5px;
    color: #64748B;
    line-height: 1.5;
    margin: 0 0 16px;
    min-height: 38px;
  }

  .pc-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
  }

  .pc-dokter {
    font-size: 12.5px;
    color: #475569;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .pc-badge {
    font-size: 11px;
    font-weight: 700;
    padding: 3px 10px;
    border-radius: 999px;
  }

  .pc-badge-aktif {
    background: #DCFCE7;
    color: #15803D;
  }

  .pc-badge-nonaktif {
    background: #F1F5F9;
    color: #64748B;
  }

  .pc-link {
    font-size: 13px;
    font-weight: 600;
    color: #2563EB;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 6px;
    padding-top: 14px;
    border-top: 1px solid #F1F5F9;
  }

  .pc-link:hover {
    gap: 9px;
  }

  .poli-empty {
    grid-column: 1 / -1;
    text-align: center;
    padding: 60px 20px;
    color: #94A3B8;
  }

  .poli-empty i {
    font-size: 32px;
    margin-bottom: 10px;
    display: block;
  }
</style>
@endpush
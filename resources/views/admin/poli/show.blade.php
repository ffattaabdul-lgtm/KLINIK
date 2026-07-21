@extends('layouts.admin')

@section('title', $poli->nama_poli)
@section('page-title', $poli->nama_poli)

@section('breadcrumb')
<span class="bc-sep">/</span>
<a href="{{ route('admin.poli.index') }}">Poli</a>
<span class="bc-sep">/</span>
<span class="bc-current">{{ $poli->nama_poli }}</span>
@endsection

@section('content')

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

<div class="pd-header">
  <a href="{{ route('admin.poli.index') }}" class="pd-btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
  <a href="{{ route('admin.poli.edit', $poli->id) }}" class="pd-btn-edit">
    <i class="fa-solid fa-pen"></i> Edit Poli
  </a>
</div>

{{-- ===== HERO DETAIL ===== --}}
<div class="pd-hero">
  <div class="pd-hero-icon" style="background:{{ $iconBg }}; color:{{ $iconColor }};">
    <i class="fa-solid {{ $icon }}"></i>
  </div>
  <div class="pd-hero-text">
    <div class="pd-hero-top">
      <h2>{{ $poli->nama_poli }}</h2>
      <span class="pd-badge {{ $poli->is_active ? 'pd-badge-aktif' : 'pd-badge-nonaktif' }}">
        <i class="fa-solid {{ $poli->is_active ? 'fa-circle-check' : 'fa-circle-xmark' }}"></i>
        {{ $poli->is_active ? 'Aktif' : 'Nonaktif' }}
      </span>
    </div>
    <p>{{ $poli->deskripsi }}</p>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="pd-stats">
  <div class="pd-stat-card">
    <div class="pd-stat-icon" style="background:#EFF6FF; color:#3B82F6;"><i class="fa-solid fa-money-bill-wave"></i></div>
    <div>
      <span class="pd-stat-label">Tarif Konsultasi</span>
      <span class="pd-stat-value">Rp {{ number_format($poli->tarif_konsultasi, 0, ',', '.') }}</span>
    </div>
  </div>
  <div class="pd-stat-card">
    <div class="pd-stat-icon" style="background:#F0FDF4; color:#22C55E;"><i class="fa-solid fa-user-doctor"></i></div>
    <div>
      <span class="pd-stat-label">Jumlah Dokter</span>
      <span class="pd-stat-value">{{ $poli->dokters_count }} Dokter</span>
    </div>
  </div>
  <div class="pd-stat-card">
    <div class="pd-stat-icon" style="background:{{ $poli->is_active ? '#F0FDF4' : '#FEF2F2' }}; color:{{ $poli->is_active ? '#22C55E' : '#EF4444' }};">
      <i class="fa-solid {{ $poli->is_active ? 'fa-toggle-on' : 'fa-toggle-off' }}"></i>
    </div>
    <div>
      <span class="pd-stat-label">Status Poli</span>
      <span class="pd-stat-value">{{ $poli->is_active ? 'Aktif' : 'Nonaktif' }}</span>
    </div>
  </div>
</div>

{{-- ===== DAFTAR DOKTER ===== --}}
<div class="pd-list-header">
  <h3>Dokter di Poli Ini</h3>
  <p>Semua dokter yang tergabung dalam {{ $poli->nama_poli }}.</p>
</div>

<div class="pd-table-wrap">
  @if($dokters->isEmpty())
  <div class="pd-empty">
    <i class="fa-solid fa-user-doctor"></i>
    <p>Belum ada dokter di poli ini.</p>
    <a href="{{ route('admin.dokter.create') }}" class="pd-empty-link">+ Tambah Dokter Baru</a>
  </div>
  @else
  <table class="pd-table">
    <thead>
      <tr>
        <th>Nama Dokter</th>
        <th>SIP</th>
        <th>No. HP</th>
        <th>Jadwal</th>
        <th class="text-right">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @foreach($dokters as $dokter)
      <tr>
        <td>
          <div class="pd-dokter-cell">
            @if($dokter->punya_foto)
              <img src="{{ $dokter->foto_profil_url }}" alt="Foto {{ $dokter->nama_lengkap }}" class="pd-avatar" style="object-fit:cover;">
            @else
              <div class="pd-avatar">{{ strtoupper(substr($dokter->nama_lengkap, 0, 1)) }}</div>
            @endif
            <span>dr. {{ $dokter->nama_lengkap }}</span>
          </div>
        </td>
        <td>{{ $dokter->sip }}</td>
        <td>{{ $dokter->no_hp }}</td>
        <td><span class="pd-jadwal-chip">{{ $dokter->jadwals->count() }} jadwal</span></td>
        <td class="text-right">
          <a href="{{ route('admin.dokter.show', $dokter->id) }}" class="pd-btn-icon" title="Lihat Dokter">
            <i class="fa-solid fa-eye"></i>
          </a>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @endif
</div>

@endsection

@push('styles')
<style>
  .pd-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
  }

  .pd-btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    border: 1px solid #E2E8F0;
    color: #334155;
    border-radius: 10px;
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
  }

  .pd-btn-back:hover {
    background: #F8FAFC;
  }

  .pd-btn-edit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #2563EB;
    color: #fff;
    border-radius: 10px;
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
  }

  .pd-btn-edit:hover {
    background: #1D4ED8;
  }

  /* ===== HERO ===== */
  .pd-hero {
    display: flex;
    align-items: center;
    gap: 20px;
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 18px;
    padding: 26px;
    margin-bottom: 22px;
  }

  .pd-hero-icon {
    width: 68px;
    height: 68px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 28px;
    flex-shrink: 0;
  }

  .pd-hero-top {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
  }

  .pd-hero-text h2 {
    font-size: 21px;
    font-weight: 800;
    color: #0F172A;
    margin: 0;
  }

  .pd-hero-text p {
    font-size: 13.5px;
    color: #64748B;
    margin: 8px 0 0;
    max-width: 520px;
  }

  .pd-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    padding: 4px 12px;
    border-radius: 999px;
  }

  .pd-badge-aktif {
    background: #DCFCE7;
    color: #15803D;
  }

  .pd-badge-nonaktif {
    background: #FEE2E2;
    color: #B91C1C;
  }

  /* ===== STAT CARDS ===== */
  .pd-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 28px;
  }

  @media (max-width: 700px) {
    .pd-stats {
      grid-template-columns: 1fr;
    }
  }

  .pd-stat-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 18px;
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .pd-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
  }

  .pd-stat-label {
    display: block;
    font-size: 12px;
    color: #64748B;
    margin-bottom: 3px;
  }

  .pd-stat-value {
    display: block;
    font-size: 17px;
    font-weight: 800;
    color: #0F172A;
  }

  /* ===== LIST HEADER ===== */
  .pd-list-header {
    margin-bottom: 14px;
  }

  .pd-list-header h3 {
    font-size: 17px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 4px;
  }

  .pd-list-header p {
    font-size: 13px;
    color: #64748B;
    margin: 0;
  }

  /* ===== TABLE ===== */
  .pd-table-wrap {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    overflow: hidden;
  }

  .pd-table {
    width: 100%;
    border-collapse: collapse;
  }

  .pd-table th {
    text-align: left;
    font-size: 11.5px;
    font-weight: 700;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: .03em;
    padding: 14px 20px;
    background: #F8FAFC;
    border-bottom: 1px solid #E2E8F0;
  }

  .pd-table td {
    padding: 14px 20px;
    font-size: 13.5px;
    color: #334155;
    border-bottom: 1px solid #F1F5F9;
  }

  .pd-table tr:last-child td {
    border-bottom: none;
  }

  .pd-table .text-right {
    text-align: right;
  }

  .pd-dokter-cell {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .pd-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #EFF6FF;
    color: #3B82F6;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    font-weight: 700;
    flex-shrink: 0;
  }

  .pd-jadwal-chip {
    background: #F1F5F9;
    color: #475569;
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
  }

  .pd-btn-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    color: #475569;
    text-decoration: none;
  }

  .pd-btn-icon:hover {
    background: #F8FAFC;
  }

  .pd-empty {
    text-align: center;
    padding: 60px 20px;
    color: #94A3B8;
  }

  .pd-empty i {
    font-size: 32px;
    margin-bottom: 12px;
    display: block;
  }

  .pd-empty p {
    margin: 0 0 14px;
    font-size: 13.5px;
  }

  .pd-empty-link {
    color: #2563EB;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
  }
</style>
@endpush
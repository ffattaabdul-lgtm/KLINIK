@extends('layouts.user')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
  .breadcrumb-profil {
    font-size: 12.5px;
    color: #94A3B8;
    margin: -10px 0 18px;
  }

  .breadcrumb-profil a {
    color: #94A3B8;
    text-decoration: none;
  }

  .breadcrumb-profil a:hover {
    text-decoration: underline;
  }

  /* ===== Header Card ===== */
  .profil-header-card {
    position: relative;
    overflow: hidden;
    background: linear-gradient(120deg, #EFF6FF 0%, #F8FAFF 55%, #ffffff 100%);
    border-radius: 16px;
    padding: 28px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 24px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    margin-bottom: 20px;
  }

  .profil-header-left {
    display: flex;
    align-items: flex-start;
    gap: 20px;
  }

  .profil-avatar-wrap {
    position: relative;
    flex-shrink: 0;
  }

  .profil-avatar {
    width: 92px;
    height: 92px;
    border-radius: 50%;
    background: #E2E8F0;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 34px;
    overflow: hidden;
    border: 4px solid #fff;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.08);
  }

  .profil-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
  }

  .profil-avatar-cam {
    position: absolute;
    right: 2px;
    bottom: 2px;
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: #2563EB;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    border: 3px solid #fff;
    cursor: pointer;
  }

  .profil-name-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 2px;
  }

  .profil-name {
    font-size: 21px;
    font-weight: 800;
    color: #0F172A;
  }

  .badge-role-pasien {
    font-size: 11px;
    font-weight: 700;
    color: #2563EB;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    padding: 3px 10px;
    border-radius: 999px;
  }

  .profil-meta {
    display: flex;
    flex-direction: column;
    gap: 6px;
    margin-top: 12px;
  }

  .profil-meta-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: #475569;
  }

  .profil-meta-item i {
    width: 16px;
    color: #94A3B8;
    text-align: center;
  }

  .btn-edit-profil {
    display: flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: #2563EB;
    border: 1px solid #BFDBFE;
    padding: 9px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
    white-space: nowrap;
    flex-shrink: 0;
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
  }

  .btn-edit-profil:hover {
    background: #EFF6FF;
  }

  /* ===== Content Grid ===== */
  .profil-grid {
    display: grid;
    grid-template-columns: 1.15fr 1fr;
    gap: 18px;
    align-items: start;
  }

  .info-icon-badge {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }

  .info-icon-badge.blue {
    background: #EFF6FF;
    color: #2563EB;
  }

  .info-icon-badge.green {
    background: #F0FDF4;
    color: #16A34A;
  }

  .info-icon-badge.orange {
    background: #FFF7ED;
    color: #EA580C;
  }

  .card-title-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 18px;
  }

  .card-title-row h3 {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
  }

  /* Key-value rows (Informasi Pribadi) */
  .kv-list {
    display: flex;
    flex-direction: column;
  }

  .kv-row {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 12px 0;
    border-bottom: 1px solid #F1F5F9;
  }

  .kv-row:last-child {
    border-bottom: none;
  }

  .kv-icon {
    width: 15px;
    color: #94A3B8;
    font-size: 13px;
    margin-top: 2px;
  }

  .kv-label {
    width: 130px;
    flex-shrink: 0;
    font-size: 12.5px;
    color: #64748B;
  }

  .kv-sep {
    width: 8px;
    flex-shrink: 0;
    color: #CBD5E1;
  }

  .kv-value {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
    line-height: 1.5;
  }

  /* Informasi Kesehatan mini cards */
  .kesehatan-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
  }

  .kesehatan-box {
    background: #F8FAFC;
    border-radius: 12px;
    padding: 14px;
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .kesehatan-box .ico {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }

  .kesehatan-box .ico.blue {
    background: #EFF6FF;
    color: #2563EB;
  }

  .kesehatan-box .ico.orange {
    background: #FFF7ED;
    color: #EA580C;
  }

  .kesehatan-box .ico.yellow {
    background: #FEFCE8;
    color: #CA8A04;
  }

  .kesehatan-box .ico.purple {
    background: #F5F3FF;
    color: #7C3AED;
  }

  .kesehatan-box .ico.red {
    background: #FEF2F2;
    color: #DC2626;
  }

  .kesehatan-box .ico.teal {
    background: #F0FDFA;
    color: #0D9488;
  }

  .kesehatan-box .lbl {
    font-size: 11.5px;
    color: #64748B;
    margin-bottom: 3px;
  }

  .kesehatan-box .val {
    font-size: 15px;
    font-weight: 800;
    color: #0F172A;
    line-height: 1.2;
  }

  .kesehatan-box .val.muted {
    color: #94A3B8;
    font-weight: 700;
    font-size: 14px;
  }

  .kesehatan-box .sub-note {
    font-size: 10.5px;
    color: #94A3B8;
    margin-top: 2px;
    font-weight: 600;
  }

  .card-user.mt-gap {
    margin-top: 18px;
  }

  /* Kontak darurat */
  .darurat-list {
    display: flex;
    flex-direction: column;
  }

  .darurat-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #F1F5F9;
    font-size: 13px;
  }

  .darurat-row:last-child {
    border-bottom: none;
  }

  .darurat-row .dl {
    color: #64748B;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .darurat-row .dl i {
    width: 15px;
    text-align: center;
    color: #94A3B8;
  }

  .darurat-row .dv {
    font-weight: 600;
    color: #1E293B;
  }

  /* Banner keamanan data */
  .keamanan-banner {
    margin-top: 18px;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .keamanan-left {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }

  .keamanan-left .ic {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #DBEAFE;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }

  .keamanan-left h4 {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 3px;
  }

  .keamanan-left p {
    font-size: 12px;
    color: #475569;
    line-height: 1.5;
    max-width: 560px;
  }

  .keamanan-link {
    font-size: 12.5px;
    font-weight: 700;
    color: #2563EB;
    text-decoration: none;
    white-space: nowrap;
  }

  .keamanan-link:hover {
    text-decoration: underline;
  }

  @media (max-width: 1000px) {
    .profil-grid {
      grid-template-columns: 1fr;
    }

    .kesehatan-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (max-width: 600px) {
    .profil-header-card {
      flex-direction: column;
    }

    .kesehatan-grid {
      grid-template-columns: 1fr;
    }

    .keamanan-banner {
      flex-direction: column;
      align-items: flex-start;
    }
  }
</style>
@endpush

@section('content')

<div class="breadcrumb-profil">
  <a href="{{ route('user.dashboard') }}">Dashboard</a> &nbsp;•&nbsp; Profil Saya
</div>

@php
// Umur tidak dipakai langsung, tapi tanggal lahir diformat rapi kalau ada.
$tanggalLahirFormatted = $pasien?->tanggal_lahir
? \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d F Y')
: null;

$jenisKelaminLabel = match($pasien?->jenis_kelamin) {
'L' => 'Laki-laki',
'P' => 'Perempuan',
default => null,
};
@endphp

{{-- ===== HEADER CARD ===== --}}
<div class="profil-header-card">
  <div class="profil-header-left">
    <div class="profil-avatar-wrap">
      <div class="profil-avatar">
        @if($user->avatar ?? false)
        <img src="{{ asset('storage/'.$user->avatar) }}" alt="{{ $user->name }}">
        @else
        <i class="fa-solid fa-user"></i>
        @endif
      </div>
      <div class="profil-avatar-cam" title="Ubah foto profil belum tersedia">
        <i class="fa-solid fa-camera"></i>
      </div>
    </div>

    <div>
      <div class="profil-name-row">
        <span class="profil-name">{{ $user->name }}</span>
        <span class="badge-role-pasien">Pasien</span>
      </div>

      <div class="profil-meta">
        <div class="profil-meta-item"><i class="fa-solid fa-envelope"></i> {{ $user->email }}</div>
        <div class="profil-meta-item">
          <i class="fa-solid fa-phone"></i> {{ $pasien->no_hp ?? $user->no_hp ?? '-' }}
        </div>
        <div class="profil-meta-item">
          <i class="fa-solid fa-location-dot"></i> {{ $pasien->alamat ?? '-' }}
        </div>
      </div>
    </div>
  </div>

  <a href="{{ route('profile.edit') }}" class="btn-edit-profil">
    <i class="fa-solid fa-pen"></i> Edit Profil
  </a>
</div>

<div class="profil-grid">

  {{-- ===== KOLOM KIRI: INFORMASI PRIBADI ===== --}}
  <div class="card-user">
    <div class="card-title-row">
      <div class="info-icon-badge blue"><i class="fa-solid fa-user"></i></div>
      <h3>Informasi Pribadi</h3>
    </div>

    <div class="kv-list">
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-id-card"></i>
        <span class="kv-label">Nama Lengkap</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $pasien->nama_lengkap ?? $user->name }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-regular fa-calendar"></i>
        <span class="kv-label">Tanggal Lahir</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $tanggalLahirFormatted ?? '-' }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-venus-mars"></i>
        <span class="kv-label">Jenis Kelamin</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $jenisKelaminLabel ?? '-' }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-droplet"></i>
        <span class="kv-label">Golongan Darah</span><span class="kv-sep">:</span>
        <span class="kv-value">-</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-address-card"></i>
        <span class="kv-label">No. KTP</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $pasien->nik ?? '-' }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-phone"></i>
        <span class="kv-label">No. Telepon</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $pasien->no_hp ?? $user->no_hp ?? '-' }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-envelope"></i>
        <span class="kv-label">Email</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $user->email }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-location-dot"></i>
        <span class="kv-label">Alamat</span><span class="kv-sep">:</span>
        <span class="kv-value">{{ $pasien->alamat ?? '-' }}</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-briefcase"></i>
        <span class="kv-label">Pekerjaan</span><span class="kv-sep">:</span>
        <span class="kv-value">-</span>
      </div>
      <div class="kv-row">
        <i class="kv-icon fa-solid fa-heart"></i>
        <span class="kv-label">Status Pernikahan</span><span class="kv-sep">:</span>
        <span class="kv-value">-</span>
      </div>
    </div>
  </div>

  {{-- ===== KOLOM KANAN: INFORMASI KESEHATAN + KONTAK DARURAT ===== --}}
  <div>
    <div class="card-user">
      <div class="card-title-row">
        <div class="info-icon-badge green"><i class="fa-solid fa-heart-pulse"></i></div>
        <h3>Informasi Kesehatan</h3>
      </div>

      <div class="kesehatan-grid">
        <div class="kesehatan-box">
          <div class="ico blue"><i class="fa-solid fa-ruler-vertical"></i></div>
          <div>
            <div class="lbl">Tinggi Badan</div>
            <div class="val muted">-</div>
          </div>
        </div>
        <div class="kesehatan-box">
          <div class="ico orange"><i class="fa-solid fa-weight-scale"></i></div>
          <div>
            <div class="lbl">Berat Badan</div>
            <div class="val muted">-</div>
          </div>
        </div>
        <div class="kesehatan-box">
          <div class="ico yellow"><i class="fa-solid fa-chart-simple"></i></div>
          <div>
            <div class="lbl">IMT (BMI)</div>
            <div class="val muted">-</div>
          </div>
        </div>
        <div class="kesehatan-box">
          <div class="ico purple"><i class="fa-solid fa-hand-dots"></i></div>
          <div>
            <div class="lbl">Alergi</div>
            <div class="val muted">Tidak ada</div>
          </div>
        </div>
        <div class="kesehatan-box">
          <div class="ico red"><i class="fa-solid fa-notes-medical"></i></div>
          <div>
            <div class="lbl">Penyakit yang Diderita</div>
            <div class="val muted">Tidak ada</div>
          </div>
        </div>
        <div class="kesehatan-box">
          <div class="ico teal"><i class="fa-solid fa-pills"></i></div>
          <div>
            <div class="lbl">Obat yang Dikonsumsi</div>
            <div class="val muted">Tidak ada</div>
          </div>
        </div>
      </div>
    </div>

    <div class="card-user mt-gap">
      <div class="card-title-row">
        <div class="info-icon-badge orange"><i class="fa-solid fa-phone-volume"></i></div>
        <h3>Kontak Darurat</h3>
      </div>

      <div class="darurat-list">
        <div class="darurat-row">
          <span class="dl"><i class="fa-solid fa-user"></i> Nama</span>
          <span class="dv">-</span>
        </div>
        <div class="darurat-row">
          <span class="dl"><i class="fa-solid fa-phone"></i> No. Telepon</span>
          <span class="dv">-</span>
        </div>
        <div class="darurat-row">
          <span class="dl"><i class="fa-solid fa-people-arrows"></i> Hubungan</span>
          <span class="dv">-</span>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- ===== BANNER KEAMANAN DATA ===== --}}
<div class="keamanan-banner">
  <div class="keamanan-left">
    <div class="ic"><i class="fa-solid fa-shield-halved"></i></div>
    <div>
      <h4>Keamanan Data</h4>
      <p>Data pribadi Anda dilindungi dan hanya digunakan untuk keperluan pelayanan kesehatan di Klinik Sehat.</p>
    </div>
  </div>
  <a href="#" class="keamanan-link">Pelajari Kebijakan Privasi <i class="fa-solid fa-arrow-right"></i></a>
</div>

@if(!$pasien)
<div class="alert alert-error" style="margin-top:18px;">
  <i class="fa-solid fa-circle-exclamation"></i>
  Data pasien Anda belum lengkap. Silakan lengkapi lewat menu Pendaftaran Online terlebih dahulu.
</div>
@endif

@endsection
{{-- ============================================================
     resources/views/dokter/pasien/show.blade.php
     ============================================================ --}}
@extends('layouts.dokter')

@section('title', 'Detail Pasien')
@section('page-title', 'Detail Pasien')

@push('styles')
<style>
  .detail-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .detail-page .back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-size: 13.5px;
    font-weight: 600;
    color: #2563EB;
    text-decoration: none;
    width: fit-content;
  }

  .detail-page .back-link:hover {
    text-decoration: underline;
  }

  .detail-page .profile-header {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px;
    flex-wrap: wrap;
  }

  .detail-page .avatar-lg {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    background: #DBEAFE;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 22px;
    flex-shrink: 0;
  }

  .detail-page .profile-name {
    font-size: 19px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 2px;
  }

  .detail-page .profile-sub {
    font-size: 13.5px;
    color: #64748B;
    margin: 0;
  }

  .detail-page .profile-meta {
    margin-left: auto;
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
  }

  .detail-page .badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
  }

  .detail-page .badge.gender-l {
    background: #DBEAFE;
    color: #1D4ED8;
  }

  .detail-page .badge.gender-p {
    background: #FCE7F3;
    color: #DB2777;
  }

  .detail-page .badge.status-menunggu {
    background: #FEF3C7;
    color: #B45309;
  }

  .detail-page .badge.status-diperiksa {
    background: #DBEAFE;
    color: #1D4ED8;
  }

  .detail-page .badge.status-selesai {
    background: #DCFCE7;
    color: #15803D;
  }

  .detail-page .badge.pay-lunas {
    background: #DCFCE7;
    color: #15803D;
  }

  .detail-page .badge.pay-menunggu {
    background: #FEF3C7;
    color: #B45309;
  }

  .detail-page .badge.pay-ditolak {
    background: #FEE2E2;
    color: #B91C1C;
  }

  .detail-page .card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  }

  .detail-page .card-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .detail-page .card-title i {
    color: #2563EB;
    font-size: 14px;
  }

  .detail-page .detail-layout {
    display: grid;
    grid-template-columns: 1fr 300px;
    gap: 20px;
    align-items: start;
  }

  @media (max-width:1100px) {
    .detail-page .detail-layout {
      grid-template-columns: 1fr;
    }
  }

  .detail-page .info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 18px;
    padding: 20px;
  }

  @media (max-width:600px) {
    .detail-page .info-grid {
      grid-template-columns: 1fr;
    }
  }

  .detail-page .info-label {
    font-size: 12px;
    color: #94A3B8;
    text-transform: uppercase;
    letter-spacing: .03em;
    margin-bottom: 4px;
  }

  .detail-page .info-value {
    font-size: 14.5px;
    color: #0F172A;
    font-weight: 600;
  }

  .detail-page .keluhan-box {
    margin: 0 20px 20px;
    padding: 14px 16px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    font-size: 14px;
    color: #334155;
    line-height: 1.6;
  }

  .detail-page .aside-list {
    padding: 16px 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .detail-page .aside-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 13.5px;
  }

  .detail-page .aside-row span:first-child {
    color: #64748B;
  }

  .detail-page .aside-row span:last-child {
    color: #0F172A;
    font-weight: 600;
    text-align: right;
  }

  .detail-page .btn-primary {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #2563EB;
    color: #fff;
    border: none;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    width: 100%;
    box-sizing: border-box;
  }

  .detail-page .btn-primary:hover {
    background: #1D4ED8;
  }

  .detail-page .btn-outline {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    background: #fff;
    color: #334155;
    border: 1px solid #E2E8F0;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    width: 100%;
    box-sizing: border-box;
  }

  .detail-page .btn-outline:hover {
    background: #F8FAFC;
  }

  .detail-page .rekam-empty {
    padding: 32px 20px;
    text-align: center;
    color: #94A3B8;
  }

  .detail-page .rekam-empty i {
    font-size: 28px;
    margin-bottom: 10px;
    display: block;
    color: #CBD5E1;
  }

  .detail-page .bukti-img {
    max-width: 100%;
    border-radius: 10px;
    border: 1px solid #E2E8F0;
    margin-top: 10px;
    display: block;
  }
</style>
@endpush

@section('content')
<div class="detail-page">

  <a href="{{ route('dokter.pasien.index') }}" class="back-link">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Data Pasien
  </a>

  @php
  $pasien = $pendaftaran->pasien;
  $namaWords = preg_split('/\s+/', trim($pasien->nama_lengkap ?? 'P'));
  $inisial = strtoupper(substr($namaWords[0] ?? 'P',0,1).substr($namaWords[1] ?? '',0,1));
  @endphp

  {{-- Header Profil --}}
  <div class="card profile-header">
    <div class="avatar-lg">{{ $inisial }}</div>
    <div>
      <p class="profile-name">{{ $pasien->nama_lengkap }}</p>
      <p class="profile-sub">{{ $pasien->user->email ?? '-' }} &middot; NIK {{ $pasien->nik }}</p>
    </div>
    <div class="profile-meta">
      @if($pasien->jenis_kelamin === 'L')
      <span class="badge gender-l"><i class="fa-solid fa-mars"></i> Laki-laki</span>
      @else
      <span class="badge gender-p"><i class="fa-solid fa-venus"></i> Perempuan</span>
      @endif
      @php
      $labelKlinisDetail = match($pendaftaran->status_pendaftaran) {
          'menunggu'  => 'Menunggu Konfirmasi',
          'diperiksa' => $sedangDilayaniSekarang ? 'Sedang Diperiksa' : 'Menunggu Giliran',
          'selesai'   => 'Selesai Diperiksa',
          default     => $pendaftaran->status_label,
      };
      $kelasKlinisDetail = match($pendaftaran->status_pendaftaran) {
          'menunggu'  => 'menunggu',
          'diperiksa' => $sedangDilayaniSekarang ? 'diperiksa' : 'menunggu',
          'selesai'   => 'selesai',
          default     => $pendaftaran->status_pendaftaran,
      };
      @endphp
      <span class="badge status-{{ $kelasKlinisDetail }}">
        {{ $labelKlinisDetail }}
      </span>
    </div>
  </div>

  <div class="detail-layout">

    {{-- ══════════ KOLOM UTAMA ══════════ --}}
    <div style="display:flex; flex-direction:column; gap:20px;">

      {{-- Data Diri --}}
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-id-card"></i> Data Diri Pasien</div>
        <div class="info-grid">
          <div>
            <div class="info-label">Tempat, Tanggal Lahir</div>
            <div class="info-value">
              {{ $pasien->tempat_lahir ?? '-' }},
              {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d M Y') }}
              ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} Th)
            </div>
          </div>
          <div>
            <div class="info-label">No. HP</div>
            <div class="info-value">{{ $pasien->no_hp }}</div>
          </div>
          <div style="grid-column:1 / -1;">
            <div class="info-label">Alamat</div>
            <div class="info-value" style="font-weight:500;">{{ $pasien->alamat ?? '-' }}</div>
          </div>
        </div>
      </div>

      {{-- Info Kunjungan --}}
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-calendar-check"></i> Informasi Kunjungan</div>
        <div class="info-grid">
          <div>
            <div class="info-label">Tanggal Periksa</div>
            <div class="info-value">
              {{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('dddd, d MMMM Y') }}
            </div>
          </div>
          <div>
            <div class="info-label">Jadwal Praktik</div>
            <div class="info-value">
              {{ optional($pendaftaran->jadwal)->hari ?? '-' }}
              @if(optional($pendaftaran->jadwal)->jam_mulai)
              &middot; {{ $pendaftaran->jadwal->jam_mulai }} - {{ $pendaftaran->jadwal->jam_selesai ?? '' }}
              @endif
            </div>
          </div>
        </div>
        <div class="info-label" style="padding:0 20px;">Keluhan Awal</div>
        <div class="keluhan-box">
          {{ $pendaftaran->keluhan_awal ?: 'Tidak ada keluhan yang dicatat.' }}
        </div>
      </div>

      {{-- Rekam Medis --}}
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-file-medical"></i> Rekam Medis</div>
        @if($pendaftaran->rekamMedis)
        <div class="info-grid">
          <div style="grid-column:1 / -1;">
            <div class="info-label">Terakhir diperbarui</div>
            <div class="info-value">
              {{ \Carbon\Carbon::parse($pendaftaran->rekamMedis->updated_at)->translatedFormat('d M Y, H:i') }}
            </div>
          </div>
        </div>
        <div style="padding:0 20px 20px;">
          <a href="{{ route('dokter.rekam-medis.edit', $pendaftaran->rekamMedis->id) }}" class="btn-outline">
            <i class="fa-solid fa-pen"></i> Lihat / Edit Rekam Medis
          </a>
        </div>
        @else
        <div class="rekam-empty">
          <i class="fa-regular fa-file-lines"></i>
          Rekam medis untuk kunjungan ini belum dibuat.
        </div>
        <div style="padding:0 20px 20px;">
          <a href="{{ route('dokter.rekam-medis.create', $pendaftaran->id) }}" class="btn-primary">
            <i class="fa-solid fa-plus"></i> Buat Rekam Medis
          </a>
        </div>
        @endif
      </div>

    </div>

    {{-- ══════════ ASIDE KANAN ══════════ --}}
    <aside style="display:flex; flex-direction:column; gap:20px;">

      <div class="card">
        <div class="card-title"><i class="fa-solid fa-receipt"></i> Info Pendaftaran</div>
        <div class="aside-list">
          <div class="aside-row">
            <span>No. Invoice</span>
            <span>{{ $pendaftaran->no_invoice }}</span>
          </div>
          <div class="aside-row">
            <span>Metode Bayar</span>
            <span>{{ ucfirst($pendaftaran->metode_pembayaran) }}</span>
          </div>
          <div class="aside-row">
            <span>Status Bayar</span>
            <span>
              <span class="badge pay-{{ $pendaftaran->status_pembayaran }}">
                {{ ucfirst($pendaftaran->status_pembayaran) }}
              </span>
            </span>
          </div>
          <div class="aside-row">
            <span>Terdaftar Sejak</span>
            <span>{{ \Carbon\Carbon::parse($pendaftaran->created_at)->translatedFormat('d M Y') }}</span>
          </div>
        </div>

        @if($pendaftaran->bukti_pembayaran)
        <div style="padding:0 20px 20px;">
          <div class="info-label">Bukti Pembayaran</div>
          <img src="{{ asset('storage/'.$pendaftaran->bukti_pembayaran) }}" class="bukti-img" alt="Bukti Pembayaran">
        </div>
        @endif
      </div>

      @if($pendaftaran->catatan_admin)
      <div class="card">
        <div class="card-title"><i class="fa-solid fa-note-sticky"></i> Catatan Admin</div>
        <div class="keluhan-box" style="margin:16px 20px 20px;">
          {{ $pendaftaran->catatan_admin }}
        </div>
      </div>
      @endif

      <div class="card" style="padding:16px 20px; display:flex; flex-direction:column; gap:10px;">
        @if(!$pendaftaran->rekamMedis)
        <a href="{{ route('dokter.rekam-medis.create', $pendaftaran->id) }}" class="btn-primary">
          <i class="fa-solid fa-stethoscope"></i> Mulai Pemeriksaan
        </a>
        @endif
        <a href="{{ route('dokter.pasien.index') }}" class="btn-outline">
          <i class="fa-solid fa-list"></i> Kembali ke Daftar
        </a>
      </div>

    </aside>
  </div>

</div>
@endsection
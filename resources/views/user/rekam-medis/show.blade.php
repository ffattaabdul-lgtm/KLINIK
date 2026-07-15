{{-- ============================================================
     resources/views/user/rekam-medis/show.blade.php
     ============================================================ --}}
@extends('layouts.user')

@section('title', 'Detail Rekam Medis')
@section('page-title', 'Rekam Medis')

@push('styles')
<style>
  .rm-show {
    display: flex;
    flex-direction: column;
    gap: 20px;
    max-width: 820px;
    margin: 0 auto;
  }

  .rm-show .card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  }

  .rm-show .detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 22px;
    border-bottom: 1px solid #F1F5F9;
  }

  .rm-show .detail-header h3 {
    font-size: 16px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
  }

  .rm-show .btn-back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid #E2E8F0;
    color: #334155;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
  }

  .rm-show .btn-back:hover {
    background: #F8FAFC;
  }

  .rm-show .btn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid #93C5FD;
    color: #2563EB;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }

  .rm-show .btn-pdf:hover {
    background: #EFF6FF;
  }

  .rm-show .header-actions {
    display: flex;
    gap: 10px;
  }

  .rm-show .detail-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
    padding: 20px 22px;
  }

  .rm-show .info-label {
    font-size: 12px;
    color: #94A3B8;
    margin-bottom: 3px;
  }

  .rm-show .info-value {
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
  }

  .rm-show .detail-section {
    padding: 0 22px 20px;
  }

  .rm-show .detail-section-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .rm-show .detail-section-title i {
    color: #2563EB;
    font-size: 13px;
  }

  .rm-show .detail-section-body {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
    white-space: pre-line;
  }

  .rm-show .footer-note {
    text-align: right;
    font-size: 12.5px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
  }
</style>
@endpush

@section('content')
<div class="rm-show">

  <div class="card">
    <div class="detail-header">
      <h3>Detail Rekam Medis</h3>
      <div class="header-actions">
        <a href="{{ route('user.rekam-medis.index') }}" class="btn-back">
          <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn-pdf" onclick="window.print()">
          <i class="fa-solid fa-download"></i> Download PDF
        </button>
      </div>
    </div>

    <div class="detail-info-grid">
      <div>
        <div class="info-label">Tanggal Kunjungan</div>
        <div class="info-value">{{ \Carbon\Carbon::parse($rekamMedis->tanggal_periksa)->translatedFormat('d MMMM Y') }}</div>
      </div>
      <div>
        <div class="info-label">Dokter</div>
        <div class="info-value">{{ $rekamMedis->dokter->nama_lengkap ?? '-' }}</div>
      </div>
      <div>
        <div class="info-label">Waktu</div>
        <div class="info-value">{{ \Carbon\Carbon::parse($rekamMedis->tanggal_periksa)->format('H:i') }} WIB</div>
      </div>
      <div>
        <div class="info-label">Spesialisasi</div>
        <div class="info-value">{{ $rekamMedis->dokter->spesialisasi ?? '-' }}</div>
      </div>
    </div>

    <div class="detail-section">
      <div class="detail-section-title"><i class="fa-solid fa-comment-medical"></i> Keluhan Utama</div>
      <div class="detail-section-body">{{ $rekamMedis->keluhan ?: '-' }}</div>
    </div>

    <div class="detail-section">
      <div class="detail-section-title"><i class="fa-solid fa-stethoscope"></i> Diagnosis</div>
      <div class="detail-section-body">{{ $rekamMedis->diagnosa ?: '-' }}</div>
    </div>

    @if($rekamMedis->tindakan)
    <div class="detail-section">
      <div class="detail-section-title"><i class="fa-solid fa-kit-medical"></i> Tindakan</div>
      <div class="detail-section-body">{{ $rekamMedis->tindakan }}</div>
    </div>
    @endif

    @if($rekamMedis->resep_obat)
    <div class="detail-section">
      <div class="detail-section-title"><i class="fa-solid fa-pills"></i> Resep Obat</div>
      <div class="detail-section-body">{{ $rekamMedis->resep_obat }}</div>
    </div>
    @endif

    @if($rekamMedis->catatan_dokter)
    <div class="detail-section">
      <div class="detail-section-title"><i class="fa-solid fa-note-sticky"></i> Catatan Dokter</div>
      <div class="detail-section-body">{{ $rekamMedis->catatan_dokter }}</div>
    </div>
    @endif
  </div>

  <div class="footer-note"><i class="fa-solid fa-lock"></i> Data bersifat rahasia dan hanya untuk keperluan medis.</div>
</div>
@endsection
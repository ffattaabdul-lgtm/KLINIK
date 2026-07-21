@extends('layouts.admin')

@section('title', 'Detail Dokter')
@section('page-title', 'Data Dokter')

@section('breadcrumb')
<span class="bc-sep">/</span>
<a href="{{ route('admin.dokter.index') }}" class="bc-link">Data Dokter</a>
<span class="bc-sep">/</span>
<span class="bc-current">Detail Dokter</span>
@endsection

@section('content')
<div class="page-header">
  <div style="display:flex; align-items:center; gap:14px;">
    <img src="{{ $dokter->foto_profil_url }}" alt="Foto {{ $dokter->nama_lengkap }}"
         style="width:52px; height:52px; border-radius:50%; object-fit:cover; border:2px solid #BFDBFE; flex-shrink:0;">
    <div>
      <h2 class="page-title">{{ $dokter->nama_lengkap }}</h2>
      <p class="page-sub">{{ $dokter->spesialisasi }} - SIP {{ $dokter->sip }}</p>
    </div>
  </div>
  <div style="display:flex; gap:8px;">
    <a href="{{ route('admin.dokter.edit', $dokter->id) }}" class="btn-tambah"><i class="fa-solid fa-pen"></i> Edit</a>
    <a href="{{ route('admin.dokter.index') }}" class="btn-export"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
  </div>
</div>

<div class="detail-admin-grid">
  <div class="detail-card-admin">
    <h3>Informasi Dokter</h3>
    <div class="kv"><span>Nama</span><strong>{{ $dokter->nama_lengkap }}</strong></div>
    <div class="kv"><span>Email</span><strong>{{ $dokter->user->email ?? '-' }}</strong></div>
    <div class="kv"><span>No. HP</span><strong>{{ $dokter->no_hp }}</strong></div>
    <div class="kv"><span>Spesialisasi</span><strong>{{ $dokter->spesialisasi }}</strong></div>
    <div class="kv"><span>Tarif Konsultasi</span><strong>Rp {{ number_format($dokter->tarif_konsultasi, 0, ',', '.') }}</strong></div>
    <div class="kv"><span>Alamat</span><strong>{{ $dokter->alamat ?? '-' }}</strong></div>
  </div>
  <div class="detail-card-admin">
    <h3>Jadwal Praktik</h3>
    @forelse($dokter->jadwals as $jadwal)
    <div class="list-row">
      <strong>{{ $jadwal->hari }}</strong>
      <span>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }} | Kuota {{ $jadwal->kuota }}</span>
    </div>
    @empty
    <p class="empty-note">Belum ada jadwal praktik.</p>
    @endforelse
  </div>
</div>
@endsection

@push('styles')
<style>
  .detail-admin-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .detail-card-admin {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px;
  }

  .detail-card-admin h3 {
    font-size: 15px;
    margin-bottom: 14px;
    color: #0F172A;
  }

  .kv {
    display: grid;
    grid-template-columns: 130px 1fr;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #F1F5F9;
    font-size: 13px;
  }

  .kv span,
  .list-row span,
  .empty-note {
    color: #64748B;
  }

  .kv strong {
    color: #0F172A;
    font-weight: 600;
  }

  .list-row {
    padding: 10px 0;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    flex-direction: column;
    gap: 3px;
  }

  @media (max-width: 900px) {
    .detail-admin-grid {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush
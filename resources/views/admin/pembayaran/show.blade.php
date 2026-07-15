@extends('layouts.admin')

@section('title', 'Detail Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')

@section('content')
<div class="page-header">
  <div>
    <h2 class="page-title">{{ $pembayaran->no_invoice }}</h2>
    <p class="page-sub">Detail pembayaran pendaftaran online.</p>
  </div>
  <a href="{{ route('admin.pembayaran.index') }}" class="btn-export"><i class="fa-solid fa-arrow-left"></i> Kembali</a>
</div>

<div class="detail-card-admin">
  <div class="kv"><span>Pasien</span><strong>{{ $pembayaran->pasien->nama_lengkap ?? '-' }}</strong></div>
  <div class="kv"><span>Dokter</span><strong>dr. {{ $pembayaran->dokter->nama_lengkap ?? '-' }}</strong></div>
  <div class="kv"><span>Tanggal Kunjungan</span><strong>{{ \Carbon\Carbon::parse($pembayaran->tanggal_daftar)->isoFormat('D MMMM YYYY') }}</strong></div>
  <div class="kv"><span>Metode</span><strong>{{ ucfirst($pembayaran->metode_pembayaran) }}</strong></div>
  <div class="kv"><span>Status</span><strong>{{ ucfirst($pembayaran->status_pembayaran) }}</strong></div>
  <div class="kv"><span>Bukti</span>
    <strong>
      @if($pembayaran->bukti_pembayaran)
      <a class="link-blue" target="_blank" href="{{ asset('storage/'.$pembayaran->bukti_pembayaran) }}">Lihat bukti pembayaran</a>
      @else
      -
      @endif
    </strong>
  </div>
</div>

<form method="POST" action="{{ route('admin.pembayaran.verifikasi', $pembayaran->id) }}" class="detail-card-admin" style="margin-top:16px;">
  @csrf
  @method('PATCH')
  <h3>Verifikasi Pembayaran</h3>
  <div class="form-grid-admin">
    <div class="form-group">
      <label>Status Pembayaran</label>
      <select name="status_pembayaran" required>
        <option value="lunas">Lunas</option>
        <option value="ditolak">Ditolak</option>
      </select>
    </div>
    <div class="form-group">
      <label>Catatan</label>
      <input type="text" name="catatan_admin" value="{{ old('catatan_admin', $pembayaran->catatan_admin) }}">
    </div>
  </div>
  <div class="form-actions-admin">
    <button class="btn-primary-admin" type="submit">Simpan Verifikasi</button>
  </div>
</form>
@endsection

@push('styles')
<style>
  .detail-card-admin {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 18px;
  }

  .detail-card-admin h3 {
    font-size: 15px;
    margin-bottom: 14px;
  }

  .kv {
    display: grid;
    grid-template-columns: 160px 1fr;
    gap: 12px;
    padding: 10px 0;
    border-bottom: 1px solid #F1F5F9;
    font-size: 13px;
  }

  .kv span {
    color: #64748B;
  }

  .kv strong {
    color: #0F172A;
    font-weight: 600;
  }

  .form-grid-admin {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .form-group label {
    font-size: 13px;
    font-weight: 600;
  }

  .form-group input,
  .form-group select {
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 10px 12px;
  }

  .form-actions-admin {
    display: flex;
    justify-content: flex-end;
    margin-top: 16px;
  }

  .btn-primary-admin {
    background: #2563EB;
    color: #fff;
    border-radius: 8px;
    padding: 10px 16px;
    font-weight: 600;
  }
</style>
@endpush
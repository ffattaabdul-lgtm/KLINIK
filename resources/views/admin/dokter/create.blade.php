@extends('layouts.admin')

@section('title', 'Tambah Dokter')
@section('page-title', 'Data Dokter')

@section('breadcrumb')
<span class="bc-sep">/</span>
<a href="{{ route('admin.dokter.index') }}" class="bc-link">Data Dokter</a>
<span class="bc-sep">/</span>
<span class="bc-current">Tambah Dokter</span>
@endsection

@section('content')
<div class="page-header">
  <div>
    <h2 class="page-title">Tambah Dokter</h2>
    <p class="page-sub">Lengkapi data dokter dan akun login dokter.</p>
  </div>
  <a href="{{ route('admin.dokter.index') }}" class="btn-export">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('admin.dokter.store') }}" class="admin-form-card">
  @csrf
  <div class="form-grid-admin">
    <div class="form-group">
      <label>Nama Lengkap <span>*</span></label>
      <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
      @error('nama_lengkap') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group">
      <label>SIP <span>*</span></label>
      <input type="text" name="sip" value="{{ old('sip') }}" required>
      @error('sip') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group">
      <label>Poli / Spesialisasi <span>*</span></label>
      <select name="poli_id" required>
        <option value="">-- Pilih Poli --</option>
        @foreach($polis as $poli)
        <option value="{{ $poli->id }}" {{ old('poli_id') == $poli->id ? 'selected' : '' }}>
          {{ $poli->nama_poli }} (Rp {{ number_format($poli->tarif_konsultasi, 0, ',', '.') }})
        </option>
        @endforeach
      </select>
      <span class="form-hint">Belum ada poli yang sesuai? <a href="{{ route('admin.poli.create') }}" target="_blank">Tambah poli baru</a>.</span>
      @error('poli_id') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group">
      <label>No. HP <span>*</span></label>
      <input type="text" name="no_hp" value="{{ old('no_hp') }}" required>
      @error('no_hp') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group">
      <label>Email Login <span>*</span></label>
      <input type="email" name="email" value="{{ old('email') }}" required>
      @error('email') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group">
      <label>Password <span>*</span></label>
      <input type="password" name="password" required>
      @error('password') <small>{{ $message }}</small> @enderror
    </div>
    <div class="form-group full">
      <label>Alamat</label>
      <textarea name="alamat" rows="4">{{ old('alamat') }}</textarea>
    </div>
  </div>

  <div class="form-actions-admin">
    <a href="{{ route('admin.dokter.index') }}" class="btn-light">Batal</a>
    <button type="submit" class="btn-primary-admin"><i class="fa-solid fa-floppy-disk"></i> Simpan Dokter</button>
  </div>
</form>
@endsection

@push('styles')
<style>
  .admin-form-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 20px;
  }

  .form-grid-admin {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
  }

  .form-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .form-group.full {
    grid-column: 1 / -1;
  }

  .form-group label {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
  }

  .form-group label span,
  .form-group small {
    color: #DC2626;
  }

  .form-group input,
  .form-group textarea,
  .form-group select {
    border: 1px solid #E2E8F0;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 13px;
    outline: none;
  }

  .form-group input:focus,
  .form-group textarea:focus,
  .form-group select:focus {
    border-color: #3B82F6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .08);
  }

  .form-actions-admin {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 18px;
  }

  .btn-light,
  .btn-primary-admin {
    border-radius: 8px;
    padding: 10px 16px;
    font-weight: 600;
    font-size: 13px;
  }

  .btn-light {
    background: #fff;
    border: 1px solid #E2E8F0;
    color: #475569;
  }

  .btn-primary-admin {
    background: #2563EB;
    color: #fff;
    border: none;
  }

  @media (max-width: 900px) {
    .form-grid-admin {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush
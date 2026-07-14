@extends('layouts.admin')

@section('title', 'Tambah User')
@section('page-title', 'Kelola User')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.user.index') }}" class="bc-link">Kelola User</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Tambah User</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Tambah User Baru</h2>
    <p class="page-sub">Buat akun baru untuk admin, dokter, atau pasien.</p>
  </div>
  <a href="{{ route('admin.user.index') }}" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('admin.user.store') }}" class="form-pasien">
  @csrf

  <div class="form-grid">

    {{-- ── KOLOM KIRI: Data Akun ── --}}
    <div class="form-section">
      <div class="form-section-header">
        <div class="form-section-icon blue"><i class="fa-solid fa-id-card"></i></div>
        <div>
          <h3>Informasi Akun</h3>
          <p>Data dasar identitas user</p>
        </div>
      </div>

      <div class="form-body">

        <div class="form-group">
          <label class="form-label">Nama Lengkap <span class="required">*</span></label>
          <input type="text" name="name" value="{{ old('name') }}"
                 class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"
                 placeholder="Masukkan nama lengkap"/>
          @error('name')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Email <span class="required">*</span></label>
          <input type="email" name="email" value="{{ old('email') }}"
                 class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"
                 placeholder="nama@kliniksehat.com"/>
          @error('email')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">No. HP</label>
          <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                 class="form-input {{ $errors->has('no_hp') ? 'is-error' : '' }}"
                 placeholder="Contoh: 0812-3456-7890"/>
          @error('no_hp')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Role <span class="required">*</span></label>
          <select name="role" class="form-input {{ $errors->has('role') ? 'is-error' : '' }}">
            <option value="">-- Pilih Role --</option>
            <option value="admin"  {{ old('role') === 'admin'  ? 'selected' : '' }}>Admin</option>
            <option value="dokter" {{ old('role') === 'dokter' ? 'selected' : '' }}>Dokter</option>
            <option value="pasien" {{ old('role') === 'pasien' ? 'selected' : '' }}>Pasien</option>
          </select>
          @error('role')<span class="form-error">{{ $message }}</span>@enderror
          <span class="form-hint"><i class="fa-solid fa-circle-info"></i> Untuk role Dokter/Pasien, lengkapi data detailnya di menu Data Dokter / Data Pasien.</span>
        </div>

      </div>
    </div>

    {{-- ── KOLOM KANAN: Keamanan & Status ── --}}
    <div class="form-section">
      <div class="form-section-header">
        <div class="form-section-icon purple"><i class="fa-solid fa-lock"></i></div>
        <div>
          <h3>Keamanan &amp; Status</h3>
          <p>Password login dan status akun</p>
        </div>
      </div>

      <div class="form-body">

        <div class="form-group">
          <label class="form-label">Password <span class="required">*</span></label>
          <input type="password" name="password"
                 class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                 placeholder="Minimal 8 karakter"/>
          @error('password')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
          <input type="password" name="password_confirmation"
                 class="form-input" placeholder="Ulangi password"/>
        </div>

        <div class="form-group">
          <label class="form-label">Status Akun</label>
          <div class="radio-group">
            <label class="radio-option selected">
              <input type="radio" name="is_active" value="1" checked/> Aktif
            </label>
            <label class="radio-option">
              <input type="radio" name="is_active" value="0"/> Non Aktif
            </label>
          </div>
        </div>

        <div class="info-box">
          <i class="fa-solid fa-circle-info"></i>
          <div>
            <p class="info-title">Verifikasi Email</p>
            <p class="info-text">Akun yang dibuat oleh admin akan otomatis terverifikasi dan dapat langsung digunakan untuk login.</p>
          </div>
        </div>

      </div>
    </div>

  </div>

  <div class="form-actions">
    <a href="{{ route('admin.user.index') }}" class="btn-cancel">Batal</a>
    <button type="submit" class="btn-submit">
      <i class="fa-solid fa-floppy-disk"></i> Simpan User
    </button>
  </div>
</form>

@endsection

@push('scripts')
<script>
  document.querySelectorAll('input[name="is_active"]').forEach(radio => {
    radio.addEventListener('change', () => {
      document.querySelectorAll('input[name="is_active"]').forEach(r =>
        r.closest('.radio-option').classList.toggle('selected', r.checked));
    });
  });
</script>
@endpush
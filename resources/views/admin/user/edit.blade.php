@extends('layouts.admin')

@section('title', 'Edit User')
@section('page-title', 'Kelola User')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.user.index') }}" class="bc-link">Kelola User</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Edit User</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Edit User</h2>
    <p class="page-sub">Perbarui data akun {{ $user->name }}.</p>
  </div>
  <a href="{{ route('admin.user.index') }}" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('admin.user.update', $user->id) }}" class="form-pasien">
  @csrf
  @method('PUT')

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
          <input type="text" name="name" value="{{ old('name', $user->name) }}"
                 class="form-input {{ $errors->has('name') ? 'is-error' : '' }}"/>
          @error('name')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Email <span class="required">*</span></label>
          <input type="email" name="email" value="{{ old('email', $user->email) }}"
                 class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"/>
          @error('email')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">No. HP</label>
          <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                 class="form-input {{ $errors->has('no_hp') ? 'is-error' : '' }}"/>
          @error('no_hp')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Role <span class="required">*</span></label>
          <select name="role" class="form-input {{ $errors->has('role') ? 'is-error' : '' }}"
                  {{ $user->id === auth()->id() ? 'disabled' : '' }}>
            <option value="admin"  {{ old('role', $user->role) === 'admin'  ? 'selected' : '' }}>Admin</option>
            <option value="dokter" {{ old('role', $user->role) === 'dokter' ? 'selected' : '' }}>Dokter</option>
            <option value="pasien" {{ old('role', $user->role) === 'pasien' ? 'selected' : '' }}>Pasien</option>
          </select>
          @if($user->id === auth()->id())
            <input type="hidden" name="role" value="{{ $user->role }}">
            <span class="form-hint"><i class="fa-solid fa-circle-info"></i> Role akun Anda sendiri tidak dapat diubah.</span>
          @endif
          @error('role')<span class="form-error">{{ $message }}</span>@enderror
        </div>

      </div>
    </div>

    {{-- ── KOLOM KANAN: Keamanan & Status ── --}}
    <div class="form-section">
      <div class="form-section-header">
        <div class="form-section-icon purple"><i class="fa-solid fa-lock"></i></div>
        <div>
          <h3>Keamanan &amp; Status</h3>
          <p>Kosongkan password jika tidak ingin diubah</p>
        </div>
      </div>

      <div class="form-body">

        <div class="form-group">
          <label class="form-label">Password Baru</label>
          <input type="password" name="password"
                 class="form-input {{ $errors->has('password') ? 'is-error' : '' }}"
                 placeholder="Minimal 8 karakter (opsional)"/>
          @error('password')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Konfirmasi Password Baru</label>
          <input type="password" name="password_confirmation"
                 class="form-input" placeholder="Ulangi password baru"/>
        </div>

        <div class="form-group">
          <label class="form-label">Status Akun</label>
          <div class="radio-group">
            <label class="radio-option {{ old('is_active', $user->is_active) ? 'selected' : '' }}">
              <input type="radio" name="is_active" value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                     {{ $user->id === auth()->id() ? 'disabled' : '' }}/> Aktif
            </label>
            <label class="radio-option {{ ! old('is_active', $user->is_active) ? 'selected' : '' }}">
              <input type="radio" name="is_active" value="0" {{ ! old('is_active', $user->is_active) ? 'checked' : '' }}
                     {{ $user->id === auth()->id() ? 'disabled' : '' }}/> Non Aktif
            </label>
          </div>
          @if($user->id === auth()->id())
            <input type="hidden" name="is_active" value="1">
          @endif
        </div>

        <div class="summary-box">
          <p class="summary-title">Informasi Tambahan</p>
          <div class="summary-grid">
            <div class="summary-item">
              <span class="summary-label">Email Terverifikasi</span>
              <span class="summary-value {{ $user->email_verified_at ? 'blue' : '' }}">
                {{ $user->email_verified_at ? 'Ya' : 'Belum' }}
              </span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Terakhir Login</span>
              <span class="summary-value">
                {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->isoFormat('D MMM YYYY, HH:mm') : '-' }}
              </span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Terdaftar Sejak</span>
              <span class="summary-value">{{ \Carbon\Carbon::parse($user->created_at)->isoFormat('D MMM YYYY') }}</span>
            </div>
          </div>
        </div>

      </div>
    </div>

  </div>

  <div class="form-actions">
    <a href="{{ route('admin.user.index') }}" class="btn-cancel">Batal</a>
    <button type="submit" class="btn-submit">
      <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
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
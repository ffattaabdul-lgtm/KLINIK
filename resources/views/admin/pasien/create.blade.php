@extends('layouts.admin')

@section('title', 'Tambah Pasien')
@section('page-title', 'Data Pasien')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.pasien.index') }}" class="bc-link">Data Pasien</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Tambah Pasien</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Tambah Pasien Baru</h2>
    <p class="page-sub">Isi formulir berikut untuk mendaftarkan pasien baru.</p>
  </div>
  <a href="{{ route('admin.pasien.index') }}" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('admin.pasien.store') }}" class="form-pasien">
  @csrf

  <div class="form-grid">

    {{-- ── KOLOM KIRI: Data Diri ── --}}
    <div class="form-section">
      <div class="form-section-header">
        <div class="form-section-icon blue"><i class="fa-solid fa-user"></i></div>
        <div>
          <h3>Data Diri Pasien</h3>
          <p>Informasi pribadi pasien</p>
        </div>
      </div>

      <div class="form-body">

        <div class="form-group">
          <label class="form-label">Nama Lengkap <span class="required">*</span></label>
          <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}"
                 class="form-input {{ $errors->has('nama_lengkap') ? 'is-error' : '' }}"
                 placeholder="Masukkan nama lengkap pasien"/>
          @error('nama_lengkap')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">NIK (16 Digit) <span class="required">*</span></label>
          <input type="text" name="nik" value="{{ old('nik') }}"
                 class="form-input {{ $errors->has('nik') ? 'is-error' : '' }}"
                 placeholder="Contoh: 3175012606900001" maxlength="16"/>
          @error('nik')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                   class="form-input" placeholder="Kota tempat lahir"/>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Lahir <span class="required">*</span></label>
            <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                   class="form-input {{ $errors->has('tanggal_lahir') ? 'is-error' : '' }}"/>
            @error('tanggal_lahir')
              <span class="form-error">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
          <div class="radio-group">
            <label class="radio-option {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}">
              <input type="radio" name="jenis_kelamin" value="L"
                     {{ old('jenis_kelamin') === 'L' ? 'checked' : '' }}/>
              <i class="fa-solid fa-mars"></i> Laki-laki
            </label>
            <label class="radio-option {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}">
              <input type="radio" name="jenis_kelamin" value="P"
                     {{ old('jenis_kelamin') === 'P' ? 'checked' : '' }}/>
              <i class="fa-solid fa-venus"></i> Perempuan
            </label>
          </div>
          @error('jenis_kelamin')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">No. HP <span class="required">*</span></label>
          <div class="input-prefix-wrap">
            <span class="input-prefix">+62</span>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                   class="form-input with-prefix {{ $errors->has('no_hp') ? 'is-error' : '' }}"
                   placeholder="812-3456-7890"/>
          </div>
          @error('no_hp')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
          <textarea name="alamat" rows="3"
                    class="form-input form-textarea {{ $errors->has('alamat') ? 'is-error' : '' }}"
                    placeholder="Jl. nama jalan, No. rumah, Kelurahan, Kecamatan, Kota">{{ old('alamat') }}</textarea>
          @error('alamat')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

      </div>
    </div>

    {{-- ── KOLOM KANAN: Akun Login ── --}}
    <div class="form-section">
      <div class="form-section-header">
        <div class="form-section-icon purple"><i class="fa-solid fa-lock"></i></div>
        <div>
          <h3>Akun Login Pasien</h3>
          <p>Digunakan pasien untuk masuk ke sistem</p>
        </div>
      </div>

      <div class="form-body">

        <div class="form-group">
          <label class="form-label">Email <span class="required">*</span></label>
          <div class="input-icon-wrap">
            <i class="fa-solid fa-envelope input-icon"></i>
            <input type="email" name="email" value="{{ old('email') }}"
                   class="form-input with-icon {{ $errors->has('email') ? 'is-error' : '' }}"
                   placeholder="email@contoh.com"/>
          </div>
          @error('email')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Password <span class="required">*</span></label>
          <div class="input-icon-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" name="password" id="password"
                   class="form-input with-icon {{ $errors->has('password') ? 'is-error' : '' }}"
                   placeholder="Minimal 8 karakter"/>
            <button type="button" class="toggle-pass" onclick="togglePassword('password','eye1')">
              <i id="eye1" class="fa-solid fa-eye"></i>
            </button>
          </div>
          @error('password')
            <span class="form-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Konfirmasi Password <span class="required">*</span></label>
          <div class="input-icon-wrap">
            <i class="fa-solid fa-lock input-icon"></i>
            <input type="password" name="password_confirmation" id="password2"
                   class="form-input with-icon"
                   placeholder="Ulangi password"/>
            <button type="button" class="toggle-pass" onclick="togglePassword('password2','eye2')">
              <i id="eye2" class="fa-solid fa-eye"></i>
            </button>
          </div>
        </div>

        {{-- Info box --}}
        <div class="info-box">
          <i class="fa-solid fa-circle-info"></i>
          <div>
            <p class="info-title">Informasi Akun</p>
            <p class="info-text">Pasien dapat login menggunakan email dan password yang diisi di sini. Pastikan email valid dan mudah diingat oleh pasien.</p>
          </div>
        </div>

      </div>

      {{-- Tombol Submit --}}
      <div class="form-actions">
        <a href="{{ route('admin.pasien.index') }}" class="btn-cancel">
          <i class="fa-solid fa-xmark"></i> Batal
        </a>
        <button type="submit" class="btn-submit">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Pasien
        </button>
      </div>

    </div>
  </div>
</form>

@endsection

@push('scripts')
<script>
function togglePassword(id, eyeId) {
  const input = document.getElementById(id);
  const eye   = document.getElementById(eyeId);
  if (input.type === 'password') {
    input.type = 'text';
    eye.className = 'fa-solid fa-eye-slash';
  } else {
    input.type = 'password';
    eye.className = 'fa-solid fa-eye';
  }
}

// Radio option highlight
document.querySelectorAll('.radio-option input').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.radio-option').forEach(el => el.classList.remove('selected'));
    radio.parentElement.classList.add('selected');
  });
});
</script>
@endpush
@extends('layouts.admin')

@section('title', 'Edit Pasien')
@section('page-title', 'Data Pasien')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.pasien.index') }}" class="bc-link">Data Pasien</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Edit Pasien</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Edit Data Pasien</h2>
    <p class="page-sub">Perbarui informasi pasien <strong>{{ $pasien->nama_lengkap }}</strong>.</p>
  </div>
  <a href="{{ route('admin.pasien.index') }}" class="btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<form method="POST" action="{{ route('admin.pasien.update', $pasien->id) }}" class="form-pasien">
  @csrf
  @method('PUT')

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
          <input type="text" name="nama_lengkap"
                 value="{{ old('nama_lengkap', $pasien->nama_lengkap) }}"
                 class="form-input {{ $errors->has('nama_lengkap') ? 'is-error' : '' }}"
                 placeholder="Masukkan nama lengkap"/>
          @error('nama_lengkap')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">NIK (16 Digit) <span class="required">*</span></label>
          <input type="text" name="nik"
                 value="{{ old('nik', $pasien->nik) }}"
                 class="form-input {{ $errors->has('nik') ? 'is-error' : '' }}"
                 placeholder="Contoh: 3175012606900001" maxlength="16"/>
          @error('nik')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-row-2">
          <div class="form-group">
            <label class="form-label">Tempat Lahir</label>
            <input type="text" name="tempat_lahir"
                   value="{{ old('tempat_lahir', $pasien->tempat_lahir) }}"
                   class="form-input" placeholder="Kota tempat lahir"/>
          </div>
          <div class="form-group">
            <label class="form-label">Tanggal Lahir <span class="required">*</span></label>
            <input type="date" name="tanggal_lahir"
                   value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}"
                   class="form-input {{ $errors->has('tanggal_lahir') ? 'is-error' : '' }}"/>
            @error('tanggal_lahir')<span class="form-error">{{ $message }}</span>@enderror
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Jenis Kelamin <span class="required">*</span></label>
          <div class="radio-group">
            <label class="radio-option {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'L' ? 'selected' : '' }}">
              <input type="radio" name="jenis_kelamin" value="L"
                     {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'L' ? 'checked' : '' }}/>
              <i class="fa-solid fa-mars"></i> Laki-laki
            </label>
            <label class="radio-option {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'P' ? 'selected' : '' }}">
              <input type="radio" name="jenis_kelamin" value="P"
                     {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'P' ? 'checked' : '' }}/>
              <i class="fa-solid fa-venus"></i> Perempuan
            </label>
          </div>
          @error('jenis_kelamin')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">No. HP <span class="required">*</span></label>
          <div class="input-prefix-wrap">
            <span class="input-prefix">+62</span>
            <input type="text" name="no_hp"
                   value="{{ old('no_hp', $pasien->no_hp) }}"
                   class="form-input with-prefix {{ $errors->has('no_hp') ? 'is-error' : '' }}"
                   placeholder="812-3456-7890"/>
          </div>
          @error('no_hp')<span class="form-error">{{ $message }}</span>@enderror
        </div>

        <div class="form-group">
          <label class="form-label">Alamat Lengkap <span class="required">*</span></label>
          <textarea name="alamat" rows="3"
                    class="form-input form-textarea {{ $errors->has('alamat') ? 'is-error' : '' }}"
                    placeholder="Alamat lengkap pasien">{{ old('alamat', $pasien->alamat) }}</textarea>
          @error('alamat')<span class="form-error">{{ $message }}</span>@enderror
        </div>

      </div>
    </div>

    {{-- ── KOLOM KANAN: Info Akun + Ringkasan ── --}}
    <div class="form-section">

      {{-- Info Akun (read only) --}}
      <div class="form-section-header">
        <div class="form-section-icon purple"><i class="fa-solid fa-circle-user"></i></div>
        <div>
          <h3>Informasi Akun</h3>
          <p>Email login pasien</p>
        </div>
      </div>
      <div class="form-body">
        <div class="form-group">
          <label class="form-label">Email</label>
          <input type="email" value="{{ $pasien->user->email ?? '-' }}"
                 class="form-input" readonly style="background:#F8FAFC; color:#94A3B8;"/>
          <span class="form-hint">
            <i class="fa-solid fa-circle-info"></i>
            Email tidak dapat diubah di sini. Gunakan menu
            <a href="{{ route('admin.user.edit', $pasien->user_id) }}">Kelola User</a>.
          </span>
        </div>

        {{-- Ringkasan Data --}}
        <div class="summary-box">
          <h4 class="summary-title"><i class="fa-solid fa-chart-simple"></i> Ringkasan Aktivitas</h4>
          <div class="summary-grid">
            <div class="summary-item">
              <span class="summary-label">Total Pendaftaran</span>
              <span class="summary-value blue">{{ $pasien->pendaftaranOnline()->count() }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Rekam Medis</span>
              <span class="summary-value purple">{{ $pasien->rekamMedis()->count() }}</span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Terdaftar Sejak</span>
              <span class="summary-value">
                {{ \Carbon\Carbon::parse($pasien->created_at)->isoFormat('D MMM YYYY') }}
              </span>
            </div>
            <div class="summary-item">
              <span class="summary-label">Terakhir Diperbarui</span>
              <span class="summary-value">
                {{ \Carbon\Carbon::parse($pasien->updated_at)->isoFormat('D MMM YYYY') }}
              </span>
            </div>
          </div>
        </div>

      </div>

      <div class="form-actions">
        <a href="{{ route('admin.pasien.show', $pasien->id) }}" class="btn-cancel">
          <i class="fa-solid fa-eye"></i> Lihat Detail
        </a>
        <button type="submit" class="btn-submit">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
        </button>
      </div>

    </div>
  </div>
</form>

@endsection

@push('scripts')
<script>
document.querySelectorAll('.radio-option input').forEach(radio => {
  radio.addEventListener('change', () => {
    document.querySelectorAll('.radio-option').forEach(el => el.classList.remove('selected'));
    radio.parentElement.classList.add('selected');
  });
});
</script>
@endpush
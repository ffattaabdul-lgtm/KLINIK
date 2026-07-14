@extends('layouts.admin')

@section('title', 'Pengaturan Klinik')
@section('page-title', 'Pengaturan')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <span class="bc-current">Pengaturan</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Pengaturan Klinik</h2>
    <p class="page-sub">Kelola informasi umum dan logo klinik.</p>
  </div>
</div>

@if(session('success'))
  <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="form-grid">

  {{-- ── KOLOM KIRI: Informasi Klinik ── --}}
  <div class="form-section">
    <div class="form-section-header">
      <div class="form-section-icon blue"><i class="fa-solid fa-hospital"></i></div>
      <div>
        <h3>Informasi Klinik</h3>
        <p>Data ini akan tampil di halaman publik &amp; invoice</p>
      </div>
    </div>

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="form-body">
      @csrf
      @method('PUT')

      <div class="form-group">
        <label class="form-label">Nama Klinik <span class="required">*</span></label>
        <input type="text" name="nama_klinik" value="{{ old('nama_klinik', $pengaturan->nama_klinik) }}"
               class="form-input {{ $errors->has('nama_klinik') ? 'is-error' : '' }}"/>
        @error('nama_klinik')<span class="form-error">{{ $message }}</span>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Alamat <span class="required">*</span></label>
        <textarea name="alamat" rows="3"
                  class="form-input {{ $errors->has('alamat') ? 'is-error' : '' }}">{{ old('alamat', $pengaturan->alamat) }}</textarea>
        @error('alamat')<span class="form-error">{{ $message }}</span>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">No. Telepon <span class="required">*</span></label>
        <input type="text" name="no_telepon" value="{{ old('no_telepon', $pengaturan->no_telepon) }}"
               class="form-input {{ $errors->has('no_telepon') ? 'is-error' : '' }}"/>
        @error('no_telepon')<span class="form-error">{{ $message }}</span>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Email <span class="required">*</span></label>
        <input type="email" name="email" value="{{ old('email', $pengaturan->email) }}"
               class="form-input {{ $errors->has('email') ? 'is-error' : '' }}"/>
        @error('email')<span class="form-error">{{ $message }}</span>@enderror
      </div>

      <div class="form-group">
        <label class="form-label">Jam Operasional (Senin - Sabtu)</label>
        <input type="text" name="jam_senin_sabtu"
               value="{{ old('jam_senin_sabtu', $pengaturan->jam_operasional['Senin - Sabtu'] ?? '08:00 - 20:00') }}"
               class="form-input"/>
      </div>

      <div class="form-group">
        <label class="form-label">Jam Operasional (Minggu)</label>
        <input type="text" name="jam_minggu"
               value="{{ old('jam_minggu', $pengaturan->jam_operasional['Minggu'] ?? '09:00 - 14:00') }}"
               class="form-input"/>
        <input type="hidden" name="jam_operasional" value="1">
      </div>

      <div class="form-actions">
        <button type="submit" class="btn-submit">
          <i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan
        </button>
      </div>
    </form>
  </div>

  {{-- ── KOLOM KANAN: Logo Klinik ── --}}
  <div class="form-section">
    <div class="form-section-header">
      <div class="form-section-icon purple"><i class="fa-solid fa-image"></i></div>
      <div>
        <h3>Logo Klinik</h3>
        <p>Format JPG/PNG, maksimal 2MB</p>
      </div>
    </div>

    <div class="form-body">
      <div class="summary-box" style="text-align:center;">
        @if($pengaturan->logo)
          <img src="{{ asset('storage/'.$pengaturan->logo) }}" alt="Logo klinik"
               style="max-width:180px;max-height:180px;border-radius:8px;margin-bottom:16px;">
        @else
          <div style="padding:32px 0;color:#94a3b8;">
            <i class="fa-solid fa-image" style="font-size:40px;"></i>
            <p style="margin-top:8px;">Belum ada logo</p>
          </div>
        @endif
      </div>

      <form method="POST" action="{{ route('admin.pengaturan.logo') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
          <label class="form-label">Unggah Logo Baru</label>
          <input type="file" name="logo" accept="image/png,image/jpeg"
                 class="form-input {{ $errors->has('logo') ? 'is-error' : '' }}"/>
          @error('logo')<span class="form-error">{{ $message }}</span>@enderror
        </div>
        <div class="form-actions">
          <button type="submit" class="btn-submit">
            <i class="fa-solid fa-upload"></i> Unggah Logo
          </button>
        </div>
      </form>
    </div>
  </div>

</div>

@endsection

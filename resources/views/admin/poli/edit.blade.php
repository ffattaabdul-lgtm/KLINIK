@extends('layouts.admin')

@section('title', 'Edit Poli')
@section('page-title', 'Edit Poli')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.poli.index') }}">Poli</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Edit {{ $poli->nama_poli }}</span>
@endsection

@section('content')

@php
  $currentStatus = old('is_active', $poli->is_active ? '1' : '0');
@endphp

<div class="page-header">
  <div>
    <h2 class="page-title">Edit Poli</h2>
    <p class="page-sub">Perubahan tarif hanya berlaku untuk pendaftaran baru, tidak mengubah data pendaftaran yang sudah tercatat.</p>
  </div>
  <a href="{{ route('admin.poli.index') }}" class="pf-btn-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali
  </a>
</div>

<div class="poli-form-layout">

  {{-- ===== FORM ===== --}}
  <form method="POST" action="{{ route('admin.poli.update', $poli->id) }}" class="poli-form-card">
    @csrf
    @method('PUT')

    <div class="pf-group">
      <label>Nama Poli <span class="pf-required">*</span></label>
      <input type="text" id="namaPoli" name="nama_poli" value="{{ old('nama_poli', $poli->nama_poli) }}"
             placeholder="Contoh: Dokter Umum" required autocomplete="off">
      @error('nama_poli') <small class="pf-error">{{ $message }}</small> @enderror
    </div>

    <div class="pf-group">
      <label>Tarif Konsultasi <span class="pf-required">*</span></label>
      <div class="pf-rupiah">
        <span>Rp</span>
        <input type="text" id="tarifDisplay" placeholder="50.000" inputmode="numeric" autocomplete="off">
        <input type="hidden" id="tarifKonsultasi" name="tarif_konsultasi" value="{{ old('tarif_konsultasi', $poli->tarif_konsultasi) }}">
      </div>
      <span class="pf-hint">Tarif ini otomatis jadi biaya pendaftaran untuk semua dokter di poli ini.</span>
      @error('tarif_konsultasi') <small class="pf-error">{{ $message }}</small> @enderror
    </div>

    <div class="pf-group">
      <label>Status Poli</label>
      <div class="status-toggle">
        <input type="radio" name="is_active" value="1" id="statusAktif" {{ $currentStatus == '1' ? 'checked' : '' }}>
        <label for="statusAktif" class="st-btn st-aktif"><i class="fa-solid fa-circle-check"></i> Aktif</label>

        <input type="radio" name="is_active" value="0" id="statusNonaktif" {{ $currentStatus == '0' ? 'checked' : '' }}>
        <label for="statusNonaktif" class="st-btn st-nonaktif"><i class="fa-solid fa-circle-xmark"></i> Nonaktif</label>
      </div>
      <span class="pf-hint" id="statusHint">
        {{ $currentStatus == '1' ? 'Aktif — tampil di pendaftaran pasien' : 'Nonaktif — disembunyikan dari pendaftaran pasien' }}
      </span>
      @if($poli->dokters_count ?? 0)
        <span class="pf-hint">Poli ini punya {{ $poli->dokters_count }} dokter terdaftar. Menonaktifkan poli tidak menghapus data dokter, hanya menyembunyikannya dari pendaftaran baru.</span>
      @endif
      @error('is_active') <small class="pf-error">{{ $message }}</small> @enderror
    </div>

    <div class="pf-actions">
      <a href="{{ route('admin.poli.index') }}" class="pf-btn-cancel"><i class="fa-solid fa-xmark"></i> Batal</a>
      <button type="submit" class="pf-btn-save"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
    </div>
  </form>

  {{-- ===== LIVE PREVIEW ===== --}}
  <div class="poli-preview-wrap">
    <span class="pp-label">Pratinjau Kartu</span>
    <div class="poli-card pp-card">
      <div class="pc-icon" id="ppIcon" style="background:#EFF6FF; color:#3B82F6;">
        <i class="fa-solid fa-hospital"></i>
      </div>
      <h4 class="pc-name" id="ppName">{{ $poli->nama_poli }}</h4>
      <p class="pc-desc" id="ppDesc">{{ $poli->deskripsi ?? 'Deskripsi poli akan muncul di sini secara otomatis.' }}</p>
      <div class="pc-meta">
        <span class="pc-dokter"><i class="fa-solid fa-user"></i> {{ $poli->dokters_count ?? $poli->dokters()->count() }} Dokter</span>
        <span class="pc-badge {{ $currentStatus == '1' ? 'pc-badge-aktif' : 'pc-badge-nonaktif' }}" id="ppBadge">
          {{ $currentStatus == '1' ? 'Aktif' : 'Nonaktif' }}
        </span>
      </div>
      <span class="pc-link">Lihat Detail <i class="fa-solid fa-arrow-right"></i></span>
    </div>
    <p class="pp-note"><i class="fa-solid fa-circle-info"></i> Begini kira-kira tampilan kartu poli ini di halaman "Kelola Poli".</p>
  </div>

</div>

@endsection

@push('styles')
@include('admin.poli._form-styles')
@endpush

@push('scripts')
@include('admin.poli._form-script')
@endpush
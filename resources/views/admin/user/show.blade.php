@extends('layouts.admin')

@section('title', 'Detail User')
@section('page-title', 'Kelola User')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <a href="{{ route('admin.user.index') }}" class="bc-link">Kelola User</a>
  <span class="bc-sep">/</span>
  <span class="bc-current">Detail User</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Detail User</h2>
    <p class="page-sub">Informasi lengkap akun pengguna.</p>
  </div>
  <div style="display:flex; gap:10px;">
    <a href="{{ route('admin.user.index') }}" class="btn-back">
      <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn-edit-header">
      <i class="fa-solid fa-pen"></i> Edit User
    </a>
  </div>
</div>

<div class="detail-grid">

  {{-- ── KOLOM KIRI: Profil ── --}}
  <div>
    <div class="card-detail">
      <div class="profil-header">
        <div class="profil-avatar foto-pasien role-{{ $user->role }}" style="width:64px;height:64px;font-size:22px;">
          {{ $user->inisial }}
        </div>
        <div>
          <p class="profil-nama">{{ $user->name }}</p>
          <p class="profil-nik">{{ $user->email }}</p>
          <span class="badge-role {{ $user->role }}">{{ $user->role_label }}</span>
          <span class="badge-status-pasien {{ $user->is_active ? 'aktif' : 'nonaktif' }}">
            {{ $user->is_active ? 'Aktif' : 'Non Aktif' }}
          </span>
        </div>
      </div>

      <div class="detail-divider"></div>

      <div class="detail-info-list">
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-phone"></i> No. HP</span>
          <span class="detail-info-value">{{ $user->no_hp ?: '-' }}</span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-envelope-circle-check"></i> Email Terverifikasi</span>
          <span class="detail-info-value">
            @if($user->email_verified_at)
              <span class="badge-verif terverifikasi"><i class="fa-solid fa-circle-check"></i> Terverifikasi</span>
            @else
              <span class="badge-verif belum-verifikasi"><i class="fa-solid fa-circle-exclamation"></i> Belum Verifikasi</span>
            @endif
          </span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-regular fa-clock"></i> Terakhir Login</span>
          <span class="detail-info-value">
            {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->isoFormat('D MMMM YYYY, HH:mm') : 'Belum pernah login' }}
          </span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-regular fa-calendar"></i> Terdaftar Sejak</span>
          <span class="detail-info-value">{{ \Carbon\Carbon::parse($user->created_at)->isoFormat('D MMMM YYYY') }}</span>
        </div>
      </div>
    </div>
  </div>

  {{-- ── KOLOM KANAN: Data Terkait ── --}}
  <div>
    @if($user->role === 'pasien' && $user->pasien)
      <div class="card-detail">
        <p class="card-detail-title"><i class="fa-solid fa-user"></i> Data Pasien Terhubung</p>
        <div class="detail-info-list">
          <div class="detail-info-item">
            <span class="detail-info-label">Nama Lengkap</span>
            <span class="detail-info-value">{{ $user->pasien->nama_lengkap }}</span>
          </div>
          <div class="detail-info-item">
            <span class="detail-info-label">NIK</span>
            <span class="detail-info-value">{{ $user->pasien->nik }}</span>
          </div>
        </div>
        <a href="{{ route('admin.pasien.show', $user->pasien->id) }}" class="link-reset">Lihat detail pasien &rarr;</a>
      </div>
    @elseif($user->role === 'dokter' && $user->dokter)
      <div class="card-detail">
        <p class="card-detail-title"><i class="fa-solid fa-user-doctor"></i> Data Dokter Terhubung</p>
        <div class="detail-info-list">
          <div class="detail-info-item">
            <span class="detail-info-label">Nama Lengkap</span>
            <span class="detail-info-value">{{ $user->dokter->nama_lengkap }}</span>
          </div>
          <div class="detail-info-item">
            <span class="detail-info-label">Spesialisasi</span>
            <span class="detail-info-value">{{ $user->dokter->spesialisasi }}</span>
          </div>
        </div>
        <a href="{{ route('admin.dokter.show', $user->dokter->id) }}" class="link-reset">Lihat detail dokter &rarr;</a>
      </div>
    @else
      <div class="card-detail">
        <p class="card-detail-title"><i class="fa-solid fa-circle-info"></i> Data Terkait</p>
        <p style="font-size:13px; color:#94A3B8;">
          Belum ada data {{ $user->role === 'pasien' ? 'pasien' : ($user->role === 'dokter' ? 'dokter' : '') }}
          yang terhubung dengan akun ini.
        </p>
      </div>
    @endif

    <div class="card-detail">
      <p class="card-detail-title"><i class="fa-solid fa-gears"></i> Aksi Cepat</p>
      <div class="form-actions" style="justify-content:flex-start;">
        <form method="POST" action="{{ route('admin.user.toggle-status', $user->id) }}">
          @csrf
          @method('PATCH')
          <button type="submit" class="btn-cancel" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
            <i class="fa-solid fa-power-off"></i>
            {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
          </button>
        </form>
        <form method="POST" action="{{ route('admin.user.destroy', $user->id) }}"
              onsubmit="return confirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn-cancel" style="color:#DC2626;border-color:#FCA5A5;"
                  {{ $user->id === auth()->id() ? 'disabled' : '' }}>
            <i class="fa-solid fa-trash"></i> Hapus Akun
          </button>
        </form>
      </div>
    </div>
  </div>

</div>

@endsection
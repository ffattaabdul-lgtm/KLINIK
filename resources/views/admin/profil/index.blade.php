@extends('layouts.admin')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
    .profil-container {
        font-family: 'Inter', sans-serif;
        color: #1E293B;
        padding: 24px;
    }

    .page-header p {
        font-size: 13px;
        color: #64748B;
        margin: 4px 0 20px 0;
    }

    .profil-grid {
        display: grid;
        grid-template-columns: 340px 1fr;
        gap: 16px;
        margin-bottom: 16px;
        align-items: start;
    }

    @media (max-width: 992px) {
        .profil-grid {
            grid-template-columns: 1fr;
        }
    }

    .card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
    }

    /* Kartu kiri: foto profil */
    .profil-card-header {
        background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
        height: 90px;
        border-radius: 12px 12px 0 0;
    }

    .profil-card-body {
        padding: 0 24px 24px;
        text-align: center;
        margin-top: -55px;
    }

    .profil-avatar-wrap {
        position: relative;
        width: 110px;
        height: 110px;
        margin: 0 auto 12px;
    }

    .profil-avatar {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
    }

    .profil-avatar-edit {
        position: absolute;
        bottom: 4px;
        right: 4px;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: #0061FF;
        color: #fff;
        border: 2px solid #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 12px;
    }

    .profil-name {
        font-size: 18px;
        font-weight: 700;
        color: #0F172A;
        margin: 0;
    }

    .profil-role {
        font-size: 13px;
        color: #64748B;
        margin: 2px 0 8px;
    }

    .badge-active {
        display: inline-block;
        background: #DCFCE7;
        color: #15803D;
        font-size: 11px;
        font-weight: 600;
        padding: 3px 12px;
        border-radius: 20px;
        margin-bottom: 16px;
    }

    .profil-info-list {
        text-align: left;
        display: flex;
        flex-direction: column;
        gap: 14px;
        margin-bottom: 16px;
    }

    .profil-info-item {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
    }

    .profil-info-item .icon-box {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        background: #F1F5F9;
        color: #475569;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        flex-shrink: 0;
    }

    .profil-info-item span.label {
        display: block;
        color: #94A3B8;
        font-size: 11px;
    }

    .profil-info-item span.value {
        display: block;
        color: #334155;
        font-weight: 600;
    }

    .btn-outline-blue {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 600;
        color: #0061FF;
        background: #fff;
        cursor: pointer;
    }

    /* Kartu kanan: form info */
    .card-padded {
        padding: 24px;
    }

    .card-title {
        font-size: 15px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 2px;
    }

    .card-sub {
        font-size: 12.5px;
        color: #64748B;
        margin: 0 0 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px 20px;
    }

    @media (max-width: 640px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    .form-group label {
        display: block;
        font-size: 12.5px;
        font-weight: 600;
        color: #334155;
        margin-bottom: 6px;
    }

    .form-control {
        width: 100%;
        padding: 9px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #1E293B;
    }

    .form-control:disabled {
        background: #F8FAFC;
        color: #94A3B8;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: #0061FF;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        margin-top: 16px;
    }

    /* Preferensi & Aktivitas */
    .bottom-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    @media (max-width: 992px) {
        .bottom-grid {
            grid-template-columns: 1fr;
        }
    }

    .pref-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        padding: 14px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .pref-item:last-child {
        border-bottom: none;
    }

    .pref-left {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .pref-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #EFF6FF;
        color: #0061FF;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .pref-title {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
        margin: 0;
    }

    .pref-sub {
        font-size: 12px;
        color: #64748B;
        margin: 2px 0 0;
    }

    .pref-select {
        padding: 7px 10px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 12.5px;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 40px;
        height: 22px;
        flex-shrink: 0;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: #CBD5E1;
        border-radius: 22px;
        transition: .2s;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 16px;
        width: 16px;
        left: 3px;
        bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .2s;
    }

    input:checked+.slider {
        background: #0061FF;
    }

    input:checked+.slider:before {
        transform: translateX(18px);
    }

    .activity-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 12px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .activity-item:last-child {
        border-bottom: none;
    }

    .activity-icon {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 12px;
        flex-shrink: 0;
    }

    .activity-title {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
        margin: 0;
    }

    .activity-desc {
        font-size: 12px;
        color: #64748B;
        margin: 2px 0 0;
    }

    .activity-time {
        font-size: 11px;
        color: #94A3B8;
        white-space: nowrap;
    }

    .activity-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
    }
</style>
@endpush

@section('content')
<div class="profil-container">

    <p style="margin-top:-10px;">Kelola informasi profil dan preferensi akun Anda.</p>

    @if (session('status'))
    <div style="background:#DCFCE7; color:#15803D; padding:10px 16px; border-radius:8px; font-size:13px; margin-bottom:16px;">
        @if (session('status') === 'profil-updated') Profil berhasil diperbarui. @endif
        @if (session('status') === 'foto-updated') Foto profil berhasil diperbarui. @endif
        @if (session('status') === 'preferensi-updated') Preferensi berhasil disimpan. @endif
    </div>
    @endif

    <div class="profil-grid">
        {{-- KARTU KIRI: FOTO & INFO SINGKAT --}}
        <div class="card">
            <div class="profil-card-header"></div>
            <div class="profil-card-body">
                <div class="profil-avatar-wrap">
                    <img src="{{ $user->foto_profil_url }}" class="profil-avatar" alt="Foto Profil">
                    <label for="uploadFoto" class="profil-avatar-edit"><i class="fa-solid fa-camera"></i></label>
                </div>
                <form id="formFoto" action="{{ route('admin.profil.foto') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                    @csrf
                    <input type="file" name="foto" id="uploadFoto" accept="image/*" onchange="document.getElementById('formFoto').submit()">
                </form>

                <p class="profil-name">{{ $user->name }}</p>
                <p class="profil-role">{{ $user->role }}</p>
                <span class="badge-active">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span>

                <div class="profil-info-list">
                    <div class="profil-info-item">
                        <div class="icon-box"><i class="fa-solid fa-envelope"></i></div>
                        <div><span class="label">Email</span><span class="value">{{ $user->email }}</span></div>
                    </div>
                    <div class="profil-info-item">
                        <div class="icon-box"><i class="fa-solid fa-phone"></i></div>
                        <div><span class="label">No. Telepon</span><span class="value">{{ $user->no_hp ?? '-' }}</span></div>
                    </div>
                    <div class="profil-info-item">
                        <div class="icon-box"><i class="fa-solid fa-calendar-plus"></i></div>
                        <div><span class="label">Bergabung Sejak</span><span class="value">{{ $user->created_at->translatedFormat('d M Y H:i') }}</span></div>
                    </div>
                    <div class="profil-info-item">
                        <div class="icon-box"><i class="fa-solid fa-clock"></i></div>
                        <div><span class="label">Terakhir Aktif</span><span class="value">{{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->translatedFormat('d M Y H:i') : '-' }}</span></div>
                    </div>
                </div>

                <label for="uploadFoto" class="btn-outline-blue" style="cursor:pointer;">
                    <i class="fa-solid fa-camera"></i> Edit Foto Profil
                </label>
            </div>
        </div>

        {{-- KARTU KANAN: FORM INFORMASI PRIBADI --}}
        <div class="card card-padded">
            <p class="card-title">Informasi Pribadi</p>
            <p class="card-sub">Informasi dasar akun Anda.</p>

            <form action="{{ route('admin.profil.update') }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="form-grid">
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}">
                        @error('name') <small style="color:#DC2626;">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>Jabatan / Role</label>
                        <input type="text" name="role" class="form-control" value="{{ old('role', $user->role) }}">
                        @error('role') <small style="color:#DC2626;">{{ $message }}</small> @enderror
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}">
                        @error('email') <small style="color:#DC2626;">{{ $message }}</small> @enderror
                    </div>
                    <div class="form-group">
                        <label>No. Telepon</label>
                        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $user->no_hp) }}">
                    </div>

                    <div class="form-group">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-control">
                            <option value="">- Pilih -</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $user->tanggal_lahir?->format('Y-m-d')) }}">
                    </div>

                    <div class="form-group full">
                        <label>Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2">{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                </div>

                <button type="submit" class="btn-save"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
            </form>
        </div>
    </div>

    {{-- BARIS BAWAH: PREFERENSI & AKTIVITAS --}}
    <div class="bottom-grid">
        <div class="card card-padded">
            <p class="card-title">Preferensi Akun</p>
            <p class="card-sub">Atur preferensi tampilan dan notifikasi akun Anda.</p>

            <form action="{{ route('admin.profil.preferensi') }}" method="POST" onchange="this.submit()">
                @csrf
                @method('PATCH')

                <div class="pref-item">
                    <div class="pref-left">
                        <div class="pref-icon"><i class="fa-solid fa-moon"></i></div>
                        <div>
                            <p class="pref-title">Mode Tampilan</p>
                            <p class="pref-sub">Pilih mode tampilan yang nyaman untuk Anda.</p>
                        </div>
                    </div>
                    <select name="tema" class="pref-select">
                        <option value="Terang" {{ $user->tema == 'Terang' ? 'selected' : '' }}>Terang</option>
                        <option value="Gelap" {{ $user->tema == 'Gelap' ? 'selected' : '' }}>Gelap</option>
                    </select>
                </div>

                <div class="pref-item">
                    <div class="pref-left">
                        <div class="pref-icon"><i class="fa-solid fa-bell"></i></div>
                        <div>
                            <p class="pref-title">Notifikasi Email</p>
                            <p class="pref-sub">Terima notifikasi terkait aktivitas sistem melalui email.</p>
                        </div>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="notif_email" value="1" {{ $user->notif_email ? 'checked' : '' }}>
                        <span class="slider"></span>
                    </label>
                    <input type="hidden" name="notif_email" value="0" style="display:none;" {{-- fallback kalau unchecked --}}>
                </div>
            </form>
        </div>

        <div class="card card-padded">
            <p class="card-title">Aktivitas Terakhir</p>
            <p class="card-sub">Riwayat aktivitas terakhir pada akun Anda.</p>

            @forelse($aktivitas as $log)
            <div class="activity-item">
                <div class="activity-icon" style="background:{{ match($log->warna) {
                        'green' => '#10B981', 'orange' => '#F97316', 'purple' => '#8B5CF6', default => '#0061FF'
                    } }}">
                    <i class="fa-solid {{ $log->icon }}"></i>
                </div>
                <div style="flex:1;">
                    <div class="activity-row">
                        <div>
                            <p class="activity-title">{{ $log->aktivitas }}</p>
                            <p class="activity-desc">{{ $log->deskripsi }}</p>
                        </div>
                        <span class="activity-time">{{ $log->created_at->translatedFormat('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
            @empty
            <p style="font-size:13px; color:#94A3B8; text-align:center; padding:20px 0;">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </div>

</div>
@endsection
@extends('layouts.user')

@section('title', 'Lengkapi Data Pasien')
@section('page-title', 'Lengkapi Data Pasien')

@section('content')
<div class="card-pasien" style="max-width:980px;">
    <div style="margin-bottom:22px;">
        <h2 style="font-size:22px; font-weight:800; color:#0F172A; margin:0 0 6px;">Data Pasien</h2>
        <p style="font-size:13px; color:#64748B; margin:0;">Lengkapi data berikut satu kali agar pendaftaran online bisa digunakan.</p>
    </div>

    <form method="POST" action="{{ route('user.pendaftaran.profil-pasien.store') }}">
        @csrf

        <div style="display:grid; grid-template-columns:repeat(2, minmax(0,1fr)); gap:16px;">
            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->name) }}" required
                       style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px;">
                @error('nama_lengkap') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">NIK</label>
                <input type="text" name="nik" value="{{ old('nik') }}" required maxlength="20"
                       style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px;">
                @error('nik') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                       style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px;">
                @error('tempat_lahir') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                       style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px;">
                @error('tanggal_lahir') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">Jenis Kelamin</label>
                <select name="jenis_kelamin" required
                        style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px; background:#fff;">
                    <option value="">Pilih jenis kelamin</option>
                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp') }}" required maxlength="20"
                       style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px;">
                @error('no_hp') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>

            <div style="grid-column:1 / -1; display:flex; flex-direction:column; gap:6px;">
                <label style="font-size:13px; font-weight:600; color:#374151;">Alamat</label>
                <textarea name="alamat" rows="4" required
                          style="width:100%; padding:11px 12px; border:1px solid #E2E8F0; border-radius:8px; resize:vertical;">{{ old('alamat') }}</textarea>
                @error('alamat') <span style="font-size:12px; color:#DC2626;">{{ $message }}</span> @enderror
            </div>
        </div>

        <div style="display:flex; justify-content:flex-end; margin-top:22px;">
            <button type="submit" class="btn-daftar" style="border:none; cursor:pointer;">
                <i class="fa-solid fa-circle-check"></i> Simpan dan Lanjut Daftar
            </button>
        </div>
    </form>
</div>
@endsection

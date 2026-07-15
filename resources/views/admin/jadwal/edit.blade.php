@extends('layouts.admin')

@section('title', 'Edit Jadwal Dokter')
@section('page-title', 'Edit Jadwal Dokter')

@push('styles')
<style>
    .form-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 28px;
        max-width: 560px;
    }

    .form-group {
        margin-bottom: 18px;
    }

    .form-group label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
    }

    .form-group input,
    .form-group select {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #0F172A;
        outline: none;
    }

    .form-group input:focus,
    .form-group select:focus {
        border-color: #3B82F6;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-error {
        color: #DC2626;
        font-size: 12px;
        margin-top: 4px;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-submit {
        padding: 10px 22px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-submit:hover {
        background: #1D4ED8;
    }

    .btn-cancel {
        padding: 10px 22px;
        background: #fff;
        color: #374151;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background: #F8FAFC;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h2>Edit Jadwal Dokter</h2>
    <p>Perbarui jadwal praktik dokter.</p>
</div>

<div class="form-card">
    <form method="POST" action="{{ route('admin.jadwal.update', $jadwal->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="dokter_id">Dokter</label>
            <select name="dokter_id" id="dokter_id" required>
                <option value="">-- Pilih Dokter --</option>
                @foreach($dokters as $dokter)
                <option value="{{ $dokter->id }}" {{ old('dokter_id', $jadwal->dokter_id) == $dokter->id ? 'selected' : '' }}>
                    dr. {{ $dokter->nama_lengkap }} &mdash; {{ $dokter->spesialisasi }}
                </option>
                @endforeach
            </select>
            @error('dokter_id')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="hari">Hari Praktik</label>
            <select name="hari" id="hari" required>
                <option value="">-- Pilih Hari --</option>
                @foreach($hariList as $hari)
                <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                @endforeach
            </select>
            @error('hari')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="jam_mulai">Jam Mulai</label>
                <input type="time" name="jam_mulai" id="jam_mulai"
                    value="{{ old('jam_mulai', \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i')) }}" required>
                @error('jam_mulai')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="jam_selesai">Jam Selesai</label>
                <input type="time" name="jam_selesai" id="jam_selesai"
                    value="{{ old('jam_selesai', \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i')) }}" required>
                @error('jam_selesai')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kuota">Kuota Pasien</label>
                <input type="number" name="kuota" id="kuota" min="1" max="100" value="{{ old('kuota', $jadwal->kuota) }}" required>
                @error('kuota')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="status">Status</label>
                <select name="status" id="status" required>
                    <option value="aktif" {{ old('status', $jadwal->status) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status', $jadwal->status) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                @error('status')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Simpan Perubahan</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn-cancel">Batal</a>
        </div>
    </form>
</div>
@endsection
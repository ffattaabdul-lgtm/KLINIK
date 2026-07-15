@extends('layouts.admin')

@section('title', 'Detail Jadwal Dokter')
@section('page-title', 'Detail Jadwal Dokter')

@push('styles')
<style>
    .detail-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 28px;
        max-width: 560px;
    }

    .detail-row {
        display: flex;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #F1F5F9;
    }

    .detail-row:last-child {
        border-bottom: none;
    }

    .detail-label {
        font-size: 13px;
        color: #64748B;
    }

    .detail-value {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .btn-cancel {
        display: inline-block;
        margin-top: 20px;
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

    .badge-status {
        display: inline-flex;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .badge-aktif {
        background: #DCFCE7;
        color: #15803D;
    }

    .badge-nonaktif {
        background: #FEE2E2;
        color: #B91C1C;
    }
</style>
@endpush

@section('content')
<div class="page-header">
    <h2>Detail Jadwal Dokter</h2>
    <p>Informasi lengkap jadwal praktik.</p>
</div>

<div class="detail-card">
    <div class="detail-row">
        <span class="detail-label">Dokter</span>
        <span class="detail-value">dr. {{ $jadwal->dokter->nama_lengkap }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Spesialisasi</span>
        <span class="detail-value">{{ $jadwal->dokter->spesialisasi }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Hari Praktik</span>
        <span class="detail-value">{{ $jadwal->hari }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Jam Praktik</span>
        <span class="detail-value">{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Kuota Pasien</span>
        <span class="detail-value">{{ $jadwal->kuota }} pasien</span>
    </div>
    <div class="detail-row">
        <span class="detail-label">Status</span>
        <span class="badge-status {{ $jadwal->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
            {{ ucfirst($jadwal->status) }}
        </span>
    </div>

    <a href="{{ route('admin.jadwal.index') }}" class="btn-cancel">&larr; Kembali ke Daftar</a>
</div>
@endsection
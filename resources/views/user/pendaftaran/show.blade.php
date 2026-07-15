@extends('layouts.user')

@section('title', 'Detail Pendaftaran')
@section('page-title', 'Detail Pendaftaran')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 20px;
    }

    .page-header h2 {
        font-size: 20px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 4px;
    }

    .page-header .sub {
        font-size: 13px;
        color: #64748B;
        margin: 0;
    }

    .link-blue-user {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        color: #2563EB;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
        padding: 8px 14px;
        border: 1px solid #DBEAFE;
        border-radius: 9px;
        background: #EFF6FF;
        transition: background .15s;
    }

    .link-blue-user:hover {
        background: #DBEAFE;
        text-decoration: none;
    }

    /* ===== CARD ===== */
    .table-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 22px;
    }

    .card-section-title {
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin: 0 0 14px;
        display: flex;
        align-items: center;
        gap: 7px;
    }

    .card-section-title i {
        color: #94A3B8;
        font-size: 12px;
    }

    .card-divider {
        height: 1px;
        background: #F1F5F9;
        margin: 22px 0;
    }

    /* ===== INFO GRID ===== */
    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 16px 24px;
    }

    .detail-kv {
        display: flex;
        flex-direction: column;
        gap: 4px;
        padding: 12px 14px;
        background: #F8FAFC;
        border-radius: 10px;
    }

    .kv-label {
        font-size: 11px;
        color: #94A3B8;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .kv-value {
        font-size: 14px;
        color: #0F172A;
        font-weight: 600;
    }

    /* ===== BADGE ===== */
    .badge-pendaftaran {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge-pendaftaran.menunggu {
        background: #FFF7ED;
        color: #C2410C;
        border-color: #FED7AA;
    }

    .badge-pendaftaran.dikonfirmasi {
        background: #F0FDF4;
        color: #15803D;
        border-color: #BBF7D0;
    }

    .badge-pendaftaran.dibatalkan {
        background: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .badge-pembayaran {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge-pembayaran.lunas {
        background: #F0FDF4;
        color: #15803D;
        border-color: #BBF7D0;
    }

    .badge-pembayaran.ditolak {
        background: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .badge-pembayaran.menunggu {
        background: #F8FAFC;
        color: #475569;
        border-color: #E2E8F0;
    }

    .bukti-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        font-weight: 600;
    }

    .bukti-status.ada {
        color: #15803D;
    }

    .bukti-status.belum {
        color: #94A3B8;
    }

    /* ===== KELUHAN AWAL ===== */
    .keluhan-box {
        background: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
        padding: 16px;
        font-size: 13px;
        color: #374151;
        line-height: 1.65;
    }

    /* ===== ALERT CATATAN ADMIN ===== */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 13px;
        line-height: 1.55;
    }

    .alert i {
        font-size: 15px;
        margin-top: 1px;
        flex-shrink: 0;
    }

    .alert-success {
        background: #F0FDF4;
        color: #166534;
        border: 1px solid #BBF7D0;
    }

    .alert-title {
        font-weight: 700;
        margin-bottom: 2px;
        display: block;
    }

    @media (max-width: 640px) {
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
        }
    }

    /* ===== KARTU ANTRIAN ===== */
    .kartu-antrian-wrap {
        margin-bottom: 20px;
    }

    .kartu-antrian {
        position: relative;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
        border-radius: 16px;
        padding: 24px 26px;
        color: #fff;
        box-shadow: 0 10px 25px -8px rgba(37, 99, 235, .45);
        overflow: hidden;
    }

    .kartu-antrian::before,
    .kartu-antrian::after {
        content: "";
        position: absolute;
        width: 26px;
        height: 26px;
        background: #F8FAFC;
        border-radius: 50%;
        top: 50%;
        transform: translateY(-50%);
    }

    .kartu-antrian::before {
        left: -13px;
    }

    .kartu-antrian::after {
        right: -13px;
    }

    .ka-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        flex-wrap: wrap;
    }

    .ka-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        opacity: .85;
        margin: 0 0 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ka-nomor {
        font-size: 44px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: .5px;
        margin: 0;
    }

    .ka-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(255, 255, 255, .18);
        border: 1px solid rgba(255, 255, 255, .35);
        padding: 6px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ka-divider {
        border-top: 2px dashed rgba(255, 255, 255, .35);
        margin: 18px 0 16px;
    }

    .ka-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
    }

    .ka-item .ka-item-label {
        font-size: 10.5px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .4px;
        opacity: .8;
        margin: 0 0 3px;
    }

    .ka-item .ka-item-value {
        font-size: 14px;
        font-weight: 700;
        margin: 0;
    }

    .ka-note {
        margin-top: 16px;
        padding-top: 14px;
        border-top: 1px solid rgba(255, 255, 255, .25);
        font-size: 11.5px;
        opacity: .85;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    @media (max-width: 640px) {
        .ka-grid {
            grid-template-columns: 1fr 1fr;
        }

        .ka-nomor {
            font-size: 34px;
        }
    }
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div>
        <h2>{{ $pendaftaran->no_pendaftaran }}</h2>
        <p class="sub">Detail pendaftaran dan pembayaran Anda.</p>
    </div>
    <a href="{{ route('user.pendaftaran.index') }}" class="link-blue-user">
        <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
</div>

{{-- ══════════ KARTU ANTRIAN — otomatis muncul begitu pembayaran dikonfirmasi lunas ══════════ --}}
@if($pendaftaran->status_pembayaran === 'lunas' && $pendaftaran->nomor_antrian)
<div class="kartu-antrian-wrap">
    <div class="kartu-antrian">
        <div class="ka-top">
            <div>
                <p class="ka-label"><i class="fa-solid fa-ticket"></i> Nomor Antrean Anda</p>
                <p class="ka-nomor">{{ $pendaftaran->nomor_antrian }}</p>
            </div>
            <span class="ka-status"><i class="fa-solid fa-circle-check"></i> Terkonfirmasi</span>
        </div>

        <div class="ka-divider"></div>

        <div class="ka-grid">
            <div class="ka-item">
                <p class="ka-item-label">Nama Pasien</p>
                <p class="ka-item-value">{{ $pendaftaran->pasien->nama_lengkap ?? '-' }}</p>
            </div>
            <div class="ka-item">
                <p class="ka-item-label">Dokter</p>
                <p class="ka-item-value">dr. {{ $pendaftaran->dokter->nama_lengkap ?? '-' }}</p>
            </div>
            <div class="ka-item">
                <p class="ka-item-label">Tanggal Kunjungan</p>
                <p class="ka-item-value">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->locale('id')->isoFormat('D MMM YYYY') }}</p>
            </div>
        </div>

        <div class="ka-note">
            <i class="fa-solid fa-circle-info"></i>
            Tunjukkan nomor antrean ini ke petugas saat tiba di klinik.
        </div>
    </div>
</div>
@endif

<div class="table-card">

    {{-- INFORMASI PENDAFTARAN --}}
    <p class="card-section-title"><i class="fa-solid fa-clipboard-list"></i> Informasi Pendaftaran</p>
    <div class="detail-grid">
        <div class="detail-kv">
            <span class="kv-label">Tanggal Kunjungan</span>
            <span class="kv-value">{{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->locale('id')->isoFormat('D MMMM YYYY') }}</span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Status Pendaftaran</span>
            <span class="kv-value">
                <span class="badge-pendaftaran {{ $pendaftaran->status_badge_class }}">{{ $pendaftaran->status_label }}</span>
            </span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Dokter</span>
            <span class="kv-value">dr. {{ $pendaftaran->dokter->nama_lengkap ?? '-' }}</span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Poli</span>
            <span class="kv-value">{{ $pendaftaran->dokter->spesialisasi ?? '-' }}</span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Jadwal</span>
            <span class="kv-value">
                {{ $pendaftaran->jadwal->hari ?? '-' }}
                @if($pendaftaran->jadwal)
                , {{ $pendaftaran->jadwal->jam_mulai }} - {{ $pendaftaran->jadwal->jam_selesai }}
                @endif
            </span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Nomor Antrean</span>
            <span class="kv-value">{{ $pendaftaran->nomor_antrian ?: '-' }}</span>
        </div>
    </div>

    <div class="card-divider"></div>

    {{-- INFORMASI PEMBAYARAN --}}
    <p class="card-section-title"><i class="fa-solid fa-credit-card"></i> Informasi Pembayaran</p>
    <div class="detail-grid">
        <div class="detail-kv">
            <span class="kv-label">Metode Pembayaran</span>
            <span class="kv-value">{{ ucfirst($pendaftaran->metode_pembayaran) }}</span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Status Pembayaran</span>
            <span class="kv-value">
                <span class="badge-pembayaran {{ $pendaftaran->status_pembayaran }}">{{ ucfirst($pendaftaran->status_pembayaran) }}</span>
            </span>
        </div>
        <div class="detail-kv">
            <span class="kv-label">Bukti Pembayaran</span>
            <span class="kv-value">
                @if($pendaftaran->bukti_pembayaran)
                <span class="bukti-status ada"><i class="fa-solid fa-circle-check"></i> Sudah diupload</span>
                @else
                <span class="bukti-status belum"><i class="fa-regular fa-circle"></i> Belum diupload</span>
                @endif
            </span>
        </div>
    </div>

    <div class="card-divider"></div>

    {{-- KELUHAN AWAL --}}
    <p class="card-section-title"><i class="fa-solid fa-notes-medical"></i> Keluhan Awal</p>
    <div class="keluhan-box">{{ $pendaftaran->keluhan_awal }}</div>

    {{-- CATATAN ADMIN --}}
    @if($pendaftaran->catatan_admin)
    <div class="alert alert-success" style="margin-top:18px;">
        <i class="fa-solid fa-circle-info"></i>
        <div>
            <span class="alert-title">Catatan Admin</span>
            {{ $pendaftaran->catatan_admin }}
        </div>
    </div>
    @endif

</div>

@endsection
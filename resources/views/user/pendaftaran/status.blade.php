@extends('layouts.user')

@section('title', 'Status Pembayaran')
@section('page-title', 'Status Pembayaran')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    /* ===== PAGE HEADER ===== */
    .page-header {
        margin-bottom: 20px;
    }

    .page-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 6px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #64748B;
    }

    .breadcrumb a {
        color: #3B82F6;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb .sep {
        color: #CBD5E1;
    }

    /* ===== INFO BANNER ===== */
    .info-banner {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 10px;
        padding: 14px 18px;
        font-size: 13px;
        color: #1D4ED8;
        margin-bottom: 20px;
    }

    .info-banner i {
        font-size: 16px;
        color: #3B82F6;
        flex-shrink: 0;
    }

    /* ===== CARD WRAPPER ===== */
    .table-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 18px;
    }

    /* ===== LIST STATUS PEMBAYARAN ===== */
    .status-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .status-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 18px;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        transition: box-shadow .15s, border-color .15s;
    }

    .status-item:hover {
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
        border-color: #BFDBFE;
    }

    .status-item-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
    }

    .dokter-avatar-placeholder {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: #DBEAFE;
        color: #1D4ED8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        flex-shrink: 0;
        border: 2px solid #BFDBFE;
    }

    .status-no {
        font-weight: 700;
        color: #0F172A;
        font-size: 14px;
    }

    .status-sub {
        font-size: 12.5px;
        color: #64748B;
        margin-top: 2px;
    }

    .status-sub .dot {
        margin: 0 6px;
        color: #CBD5E1;
    }

    .status-poli {
        font-size: 11.5px;
        color: #94A3B8;
        margin-top: 2px;
    }

    .status-item-right {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 6px;
        flex-shrink: 0;
    }

    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge-lunas {
        background: #F0FDF4;
        color: #15803D;
        border-color: #BBF7D0;
    }

    .badge-ditolak {
        background: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .badge-pw-menunggu {
        background: #F8FAFC;
        color: #475569;
        border-color: #E2E8F0;
    }

    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 12.5px;
        font-weight: 600;
        color: #2563EB;
        text-decoration: none;
        padding: 6px 4px;
    }

    .btn-detail:hover {
        text-decoration: underline;
    }

    .btn-detail i {
        font-size: 11px;
    }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 10px;
        padding: 48px 20px;
        color: #94A3B8;
        text-align: center;
    }

    .empty-state i {
        font-size: 34px;
        color: #CBD5E1;
    }

    .empty-state p {
        font-size: 14px;
        margin: 0;
    }

    .btn-daftar {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #2563EB;
        color: #fff;
        text-decoration: none;
        padding: 9px 18px;
        border-radius: 9px;
        font-size: 13px;
        font-weight: 600;
        margin-top: 4px;
        transition: background .15s;
    }

    .btn-daftar:hover {
        background: #1D4ED8;
    }

    @media (max-width: 640px) {
        .status-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .status-item-right {
            align-items: flex-start;
            width: 100%;
        }
    }
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="breadcrumb">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <span>Status Pembayaran</span>
    </div>
</div>

{{-- INFO BANNER --}}
<div class="info-banner">
    <i class="fa-solid fa-circle-info"></i>
    Pantau status verifikasi pembayaran dari setiap pendaftaran online Anda.
</div>

{{-- LIST STATUS PEMBAYARAN --}}
<div class="table-card">
    <div class="status-list">
        @forelse($pendaftarans as $p)
        @php
        $bayarLabel = [
        'lunas' => ['text' => 'Lunas', 'class' => 'badge-lunas'],
        'ditolak' => ['text' => 'Ditolak', 'class' => 'badge-ditolak'],
        'menunggu' => ['text' => 'Menunggu', 'class' => 'badge-pw-menunggu'],
        ];
        $bp = $bayarLabel[$p->status_pembayaran] ?? ['text' => '-', 'class' => 'badge-pw-menunggu'];

        // Poli dari spesialisasi dokter (konsisten dengan halaman Riwayat Pendaftaran)
        $poli = $p->dokter->spesialisasi ?? '-';
        $poliLabel = 'Poli ' . str_replace(['Spesialis ', 'Dokter '], '', $poli);
        @endphp
        <div class="status-item">
            <div class="status-item-left">
                @if($p->dokter?->punya_foto)
                    <img src="{{ $p->dokter->foto_profil_url }}" alt="dr. {{ $p->dokter->nama_lengkap }}" class="dokter-avatar-placeholder" style="object-fit:cover;">
                @else
                    <div class="dokter-avatar-placeholder">
                        {{ strtoupper(substr($p->dokter->nama_lengkap ?? 'DK', 0, 2)) }}
                    </div>
                @endif
                <div>
                    <div class="status-no">{{ $p->no_pendaftaran }}</div>
                    <div class="status-sub">
                        {{ \Carbon\Carbon::parse($p->tanggal_daftar)->locale('id')->isoFormat('D MMM YYYY') }}
                        <span class="dot">&bull;</span>
                        dr. {{ $p->dokter->nama_lengkap ?? '-' }}
                    </div>
                    <div class="status-poli">{{ $poliLabel }}</div>
                </div>
            </div>
            <div class="status-item-right">
                <span class="badge {{ $bp['class'] }}">{{ $bp['text'] }}</span>
                <a href="{{ route('user.pendaftaran.show', $p->id) }}" class="btn-detail">
                    Lihat Detail <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
        </div>
        @empty
        <div class="empty-state">
            <i class="fa-solid fa-file-invoice"></i>
            <p>Belum ada data pembayaran.</p>
            <a href="{{ route('user.pendaftaran.create') }}" class="btn-daftar">
                <i class="fa-solid fa-plus"></i> Daftar Sekarang
            </a>
        </div>
        @endforelse
    </div>
</div>

@endsection
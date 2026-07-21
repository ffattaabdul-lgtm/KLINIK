@extends('layouts.user')

@section('title', 'Riwayat Pendaftaran')
@section('page-title', 'Riwayat Pendaftaran')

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

    /* ===== INFO BOX ===== */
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

    /* ===== TABLE CARD ===== */
    .table-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .riwayat-table-wrap {
        overflow-x: auto;
    }

    .riwayat-table {
        width: 100%;
        min-width: 900px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .riwayat-table thead tr {
        background: #F8FAFC;
    }

    .riwayat-table th {
        padding: 13px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }

    .riwayat-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background .12s;
    }

    .riwayat-table tbody tr:last-child {
        border-bottom: none;
    }

    .riwayat-table tbody tr:hover {
        background: #F8FAFC;
    }

    .riwayat-table td {
        padding: 14px 16px;
        color: #1E293B;
        vertical-align: middle;
    }

    /* Kolom No */
    .td-no {
        color: #94A3B8;
        font-weight: 500;
        text-align: center;
        width: 52px;
    }

    /* Kolom Tanggal */
    .td-tanggal .tgl {
        font-weight: 600;
        color: #0F172A;
    }

    .td-tanggal .jam {
        font-size: 12px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Kolom Dokter */
    .dokter-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dokter-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #E2E8F0;
        flex-shrink: 0;
    }

    .dokter-avatar-placeholder {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #DBEAFE;
        color: #1D4ED8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        border: 2px solid #BFDBFE;
    }

    .dokter-nama {
        font-weight: 600;
        color: #0F172A;
    }

    .dokter-spes {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 1px;
    }

    /* Kolom Poli */
    .td-poli {
        font-size: 13px;
        color: #374151;
        font-weight: 500;
    }

    /* Kolom Nomor Antrian */
    .antrian-badge {
        font-size: 14px;
        font-weight: 700;
        color: #2563EB;
        letter-spacing: .5px;
    }

    .antrian-kosong {
        color: #CBD5E1;
        font-size: 13px;
    }

    /* Badge Status Pendaftaran */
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

    .badge-menunggu {
        background: #FFF7ED;
        color: #C2410C;
        border-color: #FED7AA;
    }

    .badge-diperiksa {
        background: #EFF6FF;
        color: #1D4ED8;
        border-color: #BFDBFE;
    }

    .badge-selesai {
        background: #F0FDF4;
        color: #15803D;
        border-color: #BBF7D0;
    }

    .badge-dibatalkan {
        background: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    /* Badge Status Pembayaran */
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

    /* Tombol Detail */
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 14px;
        border: 1px solid #BFDBFE;
        border-radius: 7px;
        background: #fff;
        color: #2563EB;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all .15s;
        white-space: nowrap;
    }

    .btn-detail:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94A3B8;
    }

    .empty-state i {
        font-size: 36px;
        margin-bottom: 12px;
        display: block;
        color: #CBD5E1;
    }

    .empty-state p {
        font-size: 14px;
        margin-bottom: 16px;
    }

    .btn-daftar {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        background: #2563EB;
        color: #fff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
    }

    .btn-daftar:hover {
        background: #1D4ED8;
    }

    /* ===== FOOTER PAGINATION ===== */
    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-top: 1px solid #E2E8F0;
        flex-wrap: wrap;
        gap: 10px;
    }

    .table-info {
        font-size: 12px;
        color: #64748B;
    }

    .pagination {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .page-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #E2E8F0;
        color: #374151;
        text-decoration: none;
        background: #fff;
        transition: all .15s;
    }

    .page-btn.active {
        background: #2563EB;
        color: #fff;
        border-color: #2563EB;
    }

    .page-btn:hover:not(.active) {
        background: #F1F5F9;
    }

    .page-btn.arrow {
        color: #94A3B8;
    }

    .page-btn.arrow[disabled] {
        opacity: .4;
        cursor: not-allowed;
        pointer-events: none;
    }
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="breadcrumb">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <span>Riwayat Pendaftaran</span>
    </div>
</div>

{{-- INFO BANNER --}}
<div class="info-banner">
    <i class="fa-solid fa-circle-info"></i>
    Berikut adalah riwayat pendaftaran Anda di Klinik Sehat.
</div>

{{-- TABLE --}}
<div class="table-card">
    <div class="riwayat-table-wrap">
        <table class="riwayat-table">
            <thead>
                <tr>
                    <th style="text-align:center;">No</th>
                    <th>Tanggal Daftar</th>
                    <th>Dokter</th>
                    <th>Poli</th>
                    <th>Nomor Antrean</th>
                    <th>Status Pendaftaran</th>
                    <th>Status Pembayaran</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $i => $p)
                @php
                // Label status pendaftaran
                $spLabel = [
                'menunggu' => ['text' => 'Menunggu', 'class' => 'badge-menunggu'],
                'diperiksa' => ['text' => 'Diperiksa', 'class' => 'badge-diperiksa'],
                'selesai' => ['text' => 'Selesai', 'class' => 'badge-selesai'],
                'dibatalkan' => ['text' => 'Dibatalkan', 'class' => 'badge-dibatalkan'],
                ];
                $sp = $spLabel[$p->status_pendaftaran] ?? ['text' => '-', 'class' => 'badge-menunggu'];

                // Label status pembayaran
                $bayarLabel = [
                'lunas' => ['text' => 'Lunas', 'class' => 'badge-lunas'],
                'ditolak' => ['text' => 'Ditolak', 'class' => 'badge-ditolak'],
                'menunggu' => ['text' => 'Menunggu', 'class' => 'badge-pw-menunggu'],
                ];
                $bp = $bayarLabel[$p->status_pembayaran] ?? ['text' => '-', 'class' => 'badge-pw-menunggu'];

                // Poli dari spesialisasi dokter
                $poli = $p->dokter->spesialisasi ?? '-';
                // Format "Spesialis Penyakit Dalam" → "Poli Penyakit Dalam"
                $poliLabel = str_replace(['Spesialis ', 'Dokter '], '', $poli);
                $poliLabel = 'Poli ' . $poliLabel;
                @endphp
                <tr>
                    <td class="td-no">{{ ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() + $i + 1 }}</td>

                    <td class="td-tanggal">
                        <div class="tgl">
                            {{ \Carbon\Carbon::parse($p->tanggal_daftar)->locale('id')->isoFormat('D MMMM YYYY') }}
                        </div>
                        <div class="jam">
                            {{ $p->jadwal->jam_mulai ?? '-' }}
                        </div>
                    </td>

                    <td>
                        <div class="dokter-cell">
                            @if($p->dokter?->punya_foto)
                                <img src="{{ $p->dokter->foto_profil_url }}" alt="dr. {{ $p->dokter->nama_lengkap }}" class="dokter-avatar-placeholder" style="object-fit:cover;">
                            @else
                                <div class="dokter-avatar-placeholder">
                                    {{ strtoupper(substr($p->dokter->nama_lengkap ?? 'DK', 0, 2)) }}
                                </div>
                            @endif
                            <div>
                                <div class="dokter-nama">dr. {{ $p->dokter->nama_lengkap ?? '-' }}</div>
                                <div class="dokter-spes">{{ $p->dokter->spesialisasi ?? '-' }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="td-poli">{{ $poliLabel }}</td>

                    <td>
                        @if($p->nomor_antrian)
                        <span class="antrian-badge">{{ $p->nomor_antrian }}</span>
                        @else
                        <span class="antrian-kosong">-</span>
                        @endif
                    </td>

                    <td>
                        <span class="badge {{ $sp['class'] }}">{{ $sp['text'] }}</span>
                    </td>

                    <td>
                        <span class="badge {{ $bp['class'] }}">{{ $bp['text'] }}</span>
                    </td>

                    <td style="text-align:center;">
                        <a href="{{ route('user.pendaftaran.show', $p->id) }}" class="btn-detail">
                            <i class="fa-solid fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fa-solid fa-calendar-xmark"></i>
                            <p>Belum ada riwayat pendaftaran.</p>
                            <a href="{{ route('user.pendaftaran.create') }}" class="btn-daftar">
                                <i class="fa-solid fa-plus"></i> Daftar Sekarang
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- FOOTER --}}
    <div class="table-footer">
        <span class="table-info">
            @if($pendaftarans->total() > 0)
            Menampilkan {{ $pendaftarans->firstItem() }} sampai {{ $pendaftarans->lastItem() }}
            dari {{ $pendaftarans->total() }} data
            @else
            Tidak ada data
            @endif
        </span>

        @if($pendaftarans->hasPages())
        <div class="pagination">
            @if($pendaftarans->onFirstPage())
            <span class="page-btn arrow" disabled><i class="fa-solid fa-chevron-left"></i></span>
            @else
            <a href="{{ $pendaftarans->previousPageUrl() }}" class="page-btn arrow">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            @endif

            @foreach($pendaftarans->getUrlRange(1, $pendaftarans->lastPage()) as $page => $url)
            @if($page == 1 || $page == $pendaftarans->lastPage() || abs($page - $pendaftarans->currentPage()) <= 1)
                <a href="{{ $url }}" class="page-btn {{ $page == $pendaftarans->currentPage() ? 'active' : '' }}">
                {{ $page }}
                </a>
                @elseif(abs($page - $pendaftarans->currentPage()) == 2)
                <span class="page-btn" style="border:none; cursor:default; color:#94A3B8;">...</span>
                @endif
                @endforeach

                @if($pendaftarans->hasMorePages())
                <a href="{{ $pendaftarans->nextPageUrl() }}" class="page-btn arrow">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
                @else
                <span class="page-btn arrow" disabled><i class="fa-solid fa-chevron-right"></i></span>
                @endif
        </div>
        @endif
    </div>
</div>

@endsection
@extends('layouts.admin')

@section('title', 'Detail Rekam Medis')
@section('page-title', 'Detail Rekam Medis')

@push('styles')
<style>
    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748B;
        margin-bottom: 18px;
    }

    .breadcrumb a {
        color: #3B82F6;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb i {
        font-size: 10px;
        color: #CBD5E1;
    }

    .page-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 22px;
        flex-wrap: wrap;
        gap: 12px;
    }

    .page-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 4px;
    }

    .page-header p {
        font-size: 13px;
        color: #64748B;
    }

    .page-header-actions {
        display: flex;
        gap: 10px;
    }

    .btn-back,
    .btn-print,
    .btn-pdf {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 9px 18px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        border: none;
    }

    .btn-back {
        background: #fff;
        border: 1px solid #E2E8F0;
        color: #374151;
    }

    .btn-back:hover {
        background: #F1F5F9;
    }

    .btn-print {
        background: #fff;
        border: 1px solid #93C5FD;
        color: #2563EB;
    }

    .btn-print:hover {
        background: #EFF6FF;
    }

    .btn-pdf {
        background: linear-gradient(135deg, #2563EB, #1D4ED8);
        color: #fff;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .25);
    }

    .btn-pdf:hover {
        background: linear-gradient(135deg, #1D4ED8, #1E40AF);
    }

    /* ── Layout 2 kolom ── */
    .rm-layout {
        display: grid;
        grid-template-columns: 2.1fr 1fr;
        gap: 20px;
        align-items: start;
    }

    @media (max-width: 992px) {
        .rm-layout {
            grid-template-columns: 1fr;
        }
    }

    /* ── Kartu utama ── */
    .detail-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 16px;
        overflow: hidden;
    }

    .rm-header {
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 24px 26px;
        color: #fff;
        background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 55%, #1E3A8A 100%);
    }

    .rm-header::before {
        content: '';
        position: absolute;
        right: -40px;
        top: -40px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, .08);
        border-radius: 50%;
    }

    .rm-header::after {
        content: '';
        position: absolute;
        right: 60px;
        bottom: -60px;
        width: 120px;
        height: 120px;
        background: rgba(255, 255, 255, .06);
        border-radius: 50%;
    }

    .rm-header-left {
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        z-index: 1;
    }

    .rm-header .avatar {
        width: 58px;
        height: 58px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .18);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        font-weight: 700;
        border: 2px solid rgba(255, 255, 255, .35);
        flex-shrink: 0;
    }

    .rm-header h3 {
        font-size: 17px;
        font-weight: 700;
    }

    .rm-header .rm-badges {
        display: flex;
        gap: 8px;
        margin-top: 6px;
        flex-wrap: wrap;
    }

    .rm-chip {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        font-size: 11.5px;
        font-weight: 600;
        background: rgba(255, 255, 255, .16);
        padding: 3px 10px;
        border-radius: 20px;
    }

    .rm-header-date {
        text-align: right;
        font-size: 12px;
        opacity: .95;
        position: relative;
        z-index: 1;
    }

    .rm-header-date .badge-selesai {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        background: #22C55E;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        margin-bottom: 8px;
    }

    .rm-header-date strong {
        display: block;
        font-size: 15px;
        margin-top: 2px;
    }

    .detail-body {
        padding: 26px;
    }

    .dg-section {
        margin-bottom: 24px;
    }

    .dg-section:last-child {
        margin-bottom: 0;
    }

    .dg-section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13.5px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 12px;
    }

    .dg-section-title .ic {
        width: 30px;
        height: 30px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .ic.blue {
        background: #EFF6FF;
        color: #2563EB;
    }

    .ic.red {
        background: #FEF2F2;
        color: #DC2626;
    }

    .ic.green {
        background: #F0FDF4;
        color: #16A34A;
    }

    .ic.purple {
        background: #F5F3FF;
        color: #7C3AED;
    }

    .ic.amber {
        background: #FFFBEB;
        color: #D97706;
    }

    .dg-content {
        font-size: 13.5px;
        color: #334155;
        line-height: 1.7;
        white-space: pre-line;
        padding-left: 40px;
    }

    .diagnosa-box {
        margin-left: 40px;
        background: linear-gradient(135deg, #EFF6FF, #DBEAFE);
        border: 1px solid #BFDBFE;
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 14.5px;
        font-weight: 700;
        color: #1D4ED8;
    }

    .dg-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
        padding-left: 40px;
    }

    .dg-item-label {
        font-size: 11px;
        color: #94A3B8;
        margin-bottom: 3px;
    }

    .dg-item-value {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .resep-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        padding-left: 40px;
    }

    .resep-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px 14px;
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        border-radius: 9px;
    }

    .resep-item i {
        color: #15803D;
    }

    .resep-item span {
        font-size: 13px;
        color: #14532D;
        font-weight: 500;
    }

    .detail-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        padding: 18px 26px;
        border-top: 1px solid #E2E8F0;
        background: #F8FAFC;
    }

    /* ── Sidebar ── */
    .rm-sidebar {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .side-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 14px;
        padding: 18px 20px;
    }

    .side-card h4 {
        font-size: 12.5px;
        font-weight: 700;
        color: #64748B;
        text-transform: uppercase;
        letter-spacing: .03em;
        margin-bottom: 14px;
    }

    .side-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 14px;
    }

    .side-row:last-child {
        margin-bottom: 0;
    }

    .side-row .si {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        flex-shrink: 0;
    }

    .side-row .st {
        flex: 1;
    }

    .side-row .st .lbl {
        font-size: 11px;
        color: #94A3B8;
        margin-bottom: 2px;
    }

    .side-row .st .val {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .dokter-mini {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .dokter-mini .av {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: #EFF6FF;
        color: #2563EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 15px;
        flex-shrink: 0;
    }

    .dokter-mini .nm {
        font-size: 13.5px;
        font-weight: 700;
        color: #0F172A;
    }

    .dokter-mini .sp {
        font-size: 12px;
        color: #64748B;
    }

    @media print {

        .page-header-actions,
        .breadcrumb,
        .detail-actions,
        .rm-sidebar {
            display: none !important;
        }

        .rm-layout {
            display: block;
        }

        body {
            background: #fff;
        }
    }
</style>
@endpush

@section('content')

<div class="breadcrumb">
    <a href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-house"></i> Dashboard</a>
    <i class="fa-solid fa-chevron-right"></i>
    <a href="{{ route('admin.rekam-medis.index') }}">Rekam Medis</a>
    <i class="fa-solid fa-chevron-right"></i>
    <span>Detail Kunjungan</span>
</div>

<div class="page-header">
    <div>
        <h2>Detail Rekam Medis</h2>
        <p>Detail lengkap satu kunjungan pasien.</p>
    </div>
    <div class="page-header-actions">
        <a href="{{ route('admin.rekam-medis.index', ['pasien_id' => $rekam->pasien_id]) }}" class="btn-back">
            <i class="fa-solid fa-arrow-left"></i> Kembali
        </a>
        <button type="button" class="btn-print" onclick="window.print()">
            <i class="fa-solid fa-print"></i> Cetak
        </button>
        <a href="{{ route('admin.rekam-medis.pdf', $rekam->id) }}" class="btn-pdf" target="_blank">
            <i class="fa-solid fa-file-pdf"></i> Download PDF
        </a>
    </div>
</div>

<div class="rm-layout">

    {{-- ══════ KOLOM KIRI: DETAIL UTAMA ══════ --}}
    <div class="detail-card">
        <div class="rm-header">
            <div class="rm-header-left">
                <div class="avatar">
                    {{ strtoupper(substr($rekam->pasien->nama_lengkap ?? 'PS', 0, 2)) }}
                </div>
                <div>
                    <h3>{{ $rekam->pasien->nama_lengkap ?? '-' }}</h3>
                    <div class="rm-badges">
                        <span class="rm-chip"><i class="fa-solid fa-id-card"></i> RM.{{ str_pad($rekam->pasien->id ?? 0, 4, '0', STR_PAD_LEFT) }}</span>
                        <span class="rm-chip"><i class="fa-solid fa-user-doctor"></i> dr. {{ $rekam->dokter->nama_lengkap ?? '-' }}</span>
                        <span class="rm-chip"><i class="fa-solid fa-stethoscope"></i> {{ $rekam->dokter->spesialisasi ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <div class="rm-header-date">
                <span class="badge-selesai"><i class="fa-solid fa-circle-check"></i> Selesai</span>
                <strong>{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->locale('id')->isoFormat('D MMMM YYYY') }}</strong>
                {{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->format('H:i') }} WIB
            </div>
        </div>

        <div class="detail-body">

            <div class="dg-section">
                <div class="dg-section-title"><span class="ic red"><i class="fa-solid fa-comment-medical"></i></span> Keluhan Utama</div>
                <div class="dg-content">{{ $rekam->keluhan ?? '-' }}</div>
            </div>

            <div class="dg-section">
                <div class="dg-section-title"><span class="ic blue"><i class="fa-solid fa-stethoscope"></i></span> Diagnosa</div>
                <div class="diagnosa-box">{{ $rekam->diagnosa ?? '-' }}</div>
            </div>

            <div class="dg-section">
                <div class="dg-section-title"><span class="ic amber"><i class="fa-solid fa-hand-holding-medical"></i></span> Tindakan</div>
                <div class="dg-content">{{ $rekam->tindakan ?? '-' }}</div>
            </div>

            <div class="dg-section">
                <div class="dg-section-title"><span class="ic green"><i class="fa-solid fa-prescription-bottle-medical"></i></span> Resep Obat</div>
                @if($rekam->resep_obat)
                <div class="resep-list">
                    @foreach(array_filter(preg_split('/[,\n]/', $rekam->resep_obat)) as $obat)
                    <div class="resep-item">
                        <i class="fa-solid fa-pills"></i>
                        <span>{{ trim($obat) }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="dg-content">Tidak ada resep.</div>
                @endif
            </div>

            @if($rekam->catatan_dokter)
            <div class="dg-section">
                <div class="dg-section-title"><span class="ic purple"><i class="fa-solid fa-note-sticky"></i></span> Catatan Dokter</div>
                <div class="dg-content">{{ $rekam->catatan_dokter }}</div>
            </div>
            @endif

            @if($rekam->pendaftaran)
            <div class="dg-section">
                <div class="dg-section-title"><span class="ic blue"><i class="fa-solid fa-clipboard-list"></i></span> Informasi Pendaftaran</div>
                <div class="dg-grid">
                    <div>
                        <div class="dg-item-label">Tanggal Daftar</div>
                        <div class="dg-item-value">
                            {{ \Carbon\Carbon::parse($rekam->pendaftaran->tanggal_daftar ?? $rekam->tanggal_periksa)->locale('id')->isoFormat('D MMM YYYY') }}
                        </div>
                    </div>
                    <div>
                        <div class="dg-item-label">Metode Pembayaran</div>
                        <div class="dg-item-value">{{ ucfirst($rekam->pendaftaran->metode_pembayaran ?? '-') }}</div>
                    </div>
                </div>
            </div>
            @endif

        </div>

        <div class="detail-actions">
            <a href="{{ route('admin.rekam-medis.index', ['pasien_id' => $rekam->pasien_id]) }}" class="btn-back">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>
            <a href="{{ route('admin.rekam-medis.pdf', $rekam->id) }}" class="btn-pdf" target="_blank">
                <i class="fa-solid fa-file-pdf"></i> Download PDF
            </a>
        </div>
    </div>

    {{-- ══════ KOLOM KANAN: RINGKASAN ══════ --}}
    <div class="rm-sidebar">

        <div class="side-card">
            <h4>Info Pasien</h4>
            <div class="side-row">
                <div class="si" style="background:#EFF6FF;color:#2563EB;"><i class="fa-solid fa-id-card-clip"></i></div>
                <div class="st">
                    <div class="lbl">No. Rekam Medis</div>
                    <div class="val">RM.{{ str_pad($rekam->pasien->id ?? 0, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
            <div class="side-row">
                <div class="si" style="background:#F0FDF4;color:#16A34A;"><i class="fa-solid fa-venus-mars"></i></div>
                <div class="st">
                    <div class="lbl">Jenis Kelamin</div>
                    <div class="val">{{ $rekam->pasien->jenis_kelamin ?? '-' }}</div>
                </div>
            </div>
            <div class="side-row">
                <div class="si" style="background:#FFFBEB;color:#D97706;"><i class="fa-solid fa-phone"></i></div>
                <div class="st">
                    <div class="lbl">No. HP</div>
                    <div class="val">{{ $rekam->pasien->no_hp ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="side-card">
            <h4>Dokter Pemeriksa</h4>
            <div class="dokter-mini">
                <div class="av">{{ strtoupper(substr($rekam->dokter->nama_lengkap ?? 'DR', 0, 1)) }}</div>
                <div>
                    <div class="nm">dr. {{ $rekam->dokter->nama_lengkap ?? '-' }}</div>
                    <div class="sp">{{ $rekam->dokter->spesialisasi ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="side-card">
            <h4>Waktu Kunjungan</h4>
            <div class="side-row">
                <div class="si" style="background:#F5F3FF;color:#7C3AED;"><i class="fa-solid fa-calendar-day"></i></div>
                <div class="st">
                    <div class="lbl">Tanggal</div>
                    <div class="val">{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->locale('id')->isoFormat('D MMMM YYYY') }}</div>
                </div>
            </div>
            <div class="side-row">
                <div class="si" style="background:#EFF6FF;color:#2563EB;"><i class="fa-solid fa-clock"></i></div>
                <div class="st">
                    <div class="lbl">Jam</div>
                    <div class="val">{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->format('H:i') }} WIB</div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
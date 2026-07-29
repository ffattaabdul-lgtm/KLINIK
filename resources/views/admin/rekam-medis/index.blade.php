@extends('layouts.admin')

@section('title', 'Rekam Medis')
@section('page-title', 'Rekam Medis')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    .page-header {
        margin-bottom: 20px;
        max-width: 100%;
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

    /* TOOLBAR */
    .toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 220px;
    }

    .search-wrap input {
        width: 100%;
        padding: 9px 14px 9px 38px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #0F172A;
        background: #fff;
        outline: none;
    }

    .search-wrap input:focus {
        border-color: #3B82F6;
    }

    .search-wrap i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 14px;
    }

    .toolbar-select {
        padding: 9px 32px 9px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #374151;
        background: #fff;
        appearance: none;
        outline: none;
        cursor: pointer;
        min-width: 150px;
    }

    .toolbar-date {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: #fff;
        font-size: 13px;
        color: #374151;
    }

    .toolbar-date input[type=date] {
        border: none;
        outline: none;
        font-size: 13px;
        color: #374151;
        background: transparent;
    }

    .btn-filter {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        font-weight: 500;
    }

    .btn-filter:hover {
        background: #1D4ED8;
    }

    .toolbar-right {
        margin-left: auto;
    }

    .btn-export {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #374151;
        cursor: pointer;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-export:hover {
        background: #F8FAFC;
    }

    /* LAYOUT 2 KOLOM */
    .rm-layout {
        display: grid;
        grid-template-columns: 330px minmax(0, 1fr);
        gap: 16px;
        align-items: start;
    }

    /* PANEL PASIEN (KIRI) */
    .pasien-panel {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .pasien-panel-header {
        padding: 14px 16px;
        border-bottom: 1px solid #E2E8F0;
    }

    .pasien-panel-header h3 {
        font-size: 14px;
        font-weight: 600;
        color: #0F172A;
    }

    .pasien-list {
        max-height: 640px;
        overflow-y: auto;
    }

    .pasien-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-bottom: 1px solid #F1F5F9;
        text-decoration: none;
        cursor: pointer;
        transition: background .15s;
    }

    .pasien-item:hover {
        background: #F8FAFC;
    }

    .pasien-item.active {
        background: #EFF6FF;
        border-left: 3px solid #2563EB;
        padding-left: 13px;
    }

    .pasien-avatar{
    width:50px;
    height:50px;
    border-radius:50%;
    overflow:hidden;
    flex-shrink:0;
    background:#DBEAFE;
    display:flex;
    align-items:center;
    justify-content:center;
}

.pasien-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
}

    .pasien-info {
        flex: 1;
        min-width: 0;
    }

    .pasien-nama {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .pasien-item.active .pasien-nama {
        color: #2563EB;
    }

    .pasien-rm {
        font-size: 11px;
        color: #94A3B8;
    }

    .pasien-kunjungan {
        text-align: right;
        font-size: 10px;
        color: #94A3B8;
        white-space: nowrap;
    }

    .pasien-kunjungan strong {
        display: block;
        font-size: 10px;
        color: #64748B;
        font-weight: 500;
    }

    .pasien-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 16px;
        border-top: 1px solid #E2E8F0;
    }

    .pasien-footer-info {
        font-size: 11px;
        color: #64748B;
    }

    .pasien-pagination {
        display: flex;
        gap: 4px;
    }

    .pp-btn {
        width: 26px;
        height: 26px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        font-size: 11px;
        border: 1px solid #E2E8F0;
        color: #374151;
        text-decoration: none;
        background: #fff;
    }

    .pp-btn.active {
        background: #2563EB;
        color: #fff;
        border-color: #2563EB;
    }

    .pp-btn:hover:not(.active) {
        background: #F1F5F9;
    }

    /* PANEL DETAIL (KANAN) */
    .detail-panel {
        display: flex;
        flex-direction: column;
        gap: 16px;
        min-width: 0;
    }

    .pasien-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        min-width: 0;
    }

    .pasien-card-foto {
        width: 64px;
        height: 64px;
        border-radius: 12px;
        background: #DBEAFE;
        color: #1D4ED8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        font-weight: 700;
        flex-shrink: 0;
        overflow: hidden;
    }

    .pasien-card-foto img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .pasien-card-main {
        flex: 1 1 280px;
        min-width: 0;
    }

    .pasien-card-nama-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 4px;
    }

    .pasien-card-nama {
        font-size: 17px;
        font-weight: 700;
        color: #0F172A;
    }

    .badge-aktif-pasien {
        padding: 2px 10px;
        background: #DCFCE7;
        color: #15803D;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .pasien-card-meta {
        font-size: 12px;
        color: #64748B;
    }

    .pasien-card-meta span {
        margin-right: 6px;
    }

    .pasien-card-meta .sep {
        color: #CBD5E1;
        margin: 0 6px;
    }

    .pasien-card-detail {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px 32px;
        margin-top: 14px;
        padding-top: 14px;
        border-top: 1px solid #F1F5F9;
    }

    .pcd-row {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
    }

    .pcd-row i {
        color: #3B82F6;
        width: 16px;
        text-align: center;
    }

    .pcd-label {
        color: #94A3B8;
        min-width: 90px;
    }

    .pcd-value {
        color: #1E293B;
        font-weight: 500;
    }

    .btn-lihat-profil {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        background: #fff;
        border: 1px solid #BFDBFE;
        color: #2563EB;
        border-radius: 8px;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .btn-lihat-profil:hover {
        background: #EFF6FF;
    }

    /* TABS */
    .rm-tabs-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        min-width: 0;
    }

    .rm-tabs {
        display: flex;
        border-bottom: 1px solid #E2E8F0;
        padding: 0 16px;
    }

    .rm-tab {
        padding: 14px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #64748B;
        cursor: pointer;
        border-bottom: 2px solid transparent;
        transition: all .15s;
        background: none;
        border-top: none;
        border-left: none;
        border-right: none;
    }

    .rm-tab.active {
        color: #2563EB;
        border-bottom-color: #2563EB;
        font-weight: 600;
    }

    .rm-tab:hover:not(.active) {
        color: #374151;
    }

    .rm-table-wrap {
        overflow-x: auto;
        max-width: 100%;
        -webkit-overflow-scrolling: touch;
    }

    .rm-table {
        min-width: 900px;
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .rm-table thead tr {
        background: #F8FAFC;
    }

    .rm-table th {
        padding: 12px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        white-space: nowrap;
        border-bottom: 1px solid #E2E8F0;
    }

    .rm-table td {
        padding: 14px 16px;
        color: #1E293B;
        vertical-align: top;
        border-bottom: 1px solid #F1F5F9;
    }

    .rm-table tbody tr:last-child td {
        border-bottom: none;
    }

    .rm-table tbody tr:hover {
        background: #F8FAFC;
    }

    .rm-tanggal {
        font-weight: 600;
        color: #0F172A;
    }

    .rm-jam {
        font-size: 11px;
        color: #94A3B8;
    }

    .rm-dokter-nama {
        font-weight: 500;
        color: #0F172A;
    }

    .rm-dokter-spes {
        font-size: 11px;
        color: #94A3B8;
    }

    .rm-diagnosa {
        font-weight: 600;
        color: #0F172A;
    }

    .badge-resep {
        display: inline-flex;
        padding: 2px 9px;
        background: #F0FDF4;
        color: #15803D;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .btn-lihat-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border: 1px solid #BFDBFE;
        background: #fff;
        color: #2563EB;
        border-radius: 7px;
        font-size: 12px;
        font-weight: 500;
        text-decoration: none;
        white-space: nowrap;
    }

    .btn-lihat-detail:hover {
        background: #EFF6FF;
    }

    /* RINGKASAN */
    .ringkasan-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
    }

    @media (max-width: 1100px) {
        .rm-layout {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 700px) {
        .ringkasan-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    .ringkasan-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
        overflow: hidden;
    }

    .ring-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .ring-icon.blue {
        background: #3B82F6;
        color: #fff;
    }

    .ring-icon.green {
        background: #22C55E;
        color: #fff;
    }

    .ring-icon.orange {
        background: #F97316;
        color: #fff;
    }

    .ring-icon.purple {
        background: #A855F7;
        color: #fff;
    }

    .ring-text {
        min-width: 0;
        overflow: hidden;
    }

    .ring-label {
        font-size: 11px;
        color: #64748B;
        display: block;
        margin-bottom: 2px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ring-value {
        font-size: 18px;
        font-weight: 700;
        color: #0F172A;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94A3B8;
    }

    .empty-state i {
        font-size: 32px;
        margin-bottom: 10px;
        display: block;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h2>Rekam Medis</h2>
    <p>Kelola seluruh data rekam medis pasien di klinik.</p>
</div>

{{-- TOOLBAR --}}
<form method="GET" action="{{ route('admin.rekam-medis.index') }}" id="filterForm">
    @if($pasienAktif)
    <input type="hidden" name="pasien_id" value="{{ $pasienAktif->id }}" id="pasienIdInput" />
    @endif
    <div class="toolbar">
        <div class="search-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" name="search" placeholder="Cari pasien (nama, NIK, no. RM)..." value="{{ request('search') }}" />
        </div>

        <select class="toolbar-select" name="dokter_id">
            <option value="">Semua Dokter</option>
            @foreach($dokterList as $d)
            <option value="{{ $d->id }}" {{ request('dokter_id') == $d->id ? 'selected' : '' }}>
                dr. {{ $d->nama_lengkap }}
            </option>
            @endforeach
        </select>

        <div class="toolbar-date">
            <i class="fa-regular fa-calendar" style="color:#94A3B8;"></i>
            <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" />
            –
            <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" />
        </div>

        <select class="toolbar-select" name="diagnosa">
            <option value="">Semua Diagnosa</option>
            @foreach($diagnosaList as $dg)
            <option value="{{ $dg }}" {{ request('diagnosa') == $dg ? 'selected' : '' }}>{{ $dg }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-filter">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        <div class="toolbar-right">
            <a href="{{ route('admin.rekam-medis.index', array_merge(request()->query(), ['export'=>'1'])) }}" class="btn-export">
                <i class="fa-solid fa-download"></i> Export
            </a>
        </div>
    </div>
</form>

<div class="rm-layout">

    {{-- ===== PANEL KIRI: DAFTAR PASIEN ===== --}}
    <div class="pasien-panel">
        <div class="pasien-panel-header">
            <h3>Daftar Pasien</h3>
        </div>
        <div class="pasien-list">
            @forelse($pasiens as $p)
            <a href="{{ route('admin.rekam-medis.index', array_merge(request()->except('pasien_id', 'page'), ['pasien_id' => $p->id])) }}"
                class="pasien-item {{ $pasienAktif && $pasienAktif->id == $p->id ? 'active' : '' }}">
                <div class="pasien-avatar">
                    <img
                        src="{{ optional($p->user)->foto_profil_url ?? 'https://ui-avatars.com/api/?name='.urlencode($p->nama_lengkap) }}"
                        alt="{{ $p->nama_lengkap }}">
                </div>
                <div class="pasien-info">
                    <div class="pasien-nama">{{ $p->nama_lengkap }}</div>
                    <div class="pasien-rm">RM.{{ str_pad($p->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="pasien-kunjungan">
                    <strong>Kunjungan Terakhir</strong>
                    {{ $p->kunjungan_terakhir ? \Carbon\Carbon::parse($p->kunjungan_terakhir)->locale('id')->isoFormat('D MMM YYYY') : '-' }}
                </div>
            </a>
            @empty
            <div class="empty-state">
                <i class="fa-solid fa-user-slash"></i>
                Tidak ada data pasien.
            </div>
            @endforelse
        </div>

        @if($pasiens->total() > 0)
        <div class="pasien-footer">
            <span class="pasien-footer-info">
                Menampilkan {{ $pasiens->firstItem() }}–{{ $pasiens->lastItem() }} dari {{ $pasiens->total() }} data
            </span>
            <div class="pasien-pagination">
                @if($pasiens->onFirstPage())
                <span class="pp-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-left"></i></span>
                @else
                <a href="{{ $pasiens->previousPageUrl() }}" class="pp-btn"><i class="fa-solid fa-chevron-left"></i></a>
                @endif

                @foreach($pasiens->getUrlRange(1, min(3, $pasiens->lastPage())) as $page => $url)
                <a href="{{ $url }}" class="pp-btn {{ $page == $pasiens->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                @endforeach

                @if($pasiens->hasMorePages())
                <a href="{{ $pasiens->nextPageUrl() }}" class="pp-btn"><i class="fa-solid fa-chevron-right"></i></a>
                @else
                <span class="pp-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-right"></i></span>
                @endif
            </div>
        </div>
        @endif
    </div>

    {{-- ===== PANEL KANAN: DETAIL ===== --}}
    <div class="detail-panel">

        @if($pasienAktif)

        {{-- KARTU INFO PASIEN --}}
        <div class="pasien-card">
            <div class="pasien-card-foto">
                {{ strtoupper(substr($pasienAktif->nama_lengkap, 0, 2)) }}
            </div>
            <div class="pasien-card-main">
                <div class="pasien-card-nama-row">
                    <span class="pasien-card-nama">{{ $pasienAktif->nama_lengkap }}</span>
                    <span class="badge-aktif-pasien">Pasien Aktif</span>
                </div>
                <div class="pasien-card-meta">
                    <span>RM.{{ str_pad($pasienAktif->id, 4, '0', STR_PAD_LEFT) }}</span>
                    <span class="sep">|</span>
                    <span>{{ $pasienAktif->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                    <span class="sep">|</span>
                    <span>
                        {{ \Carbon\Carbon::parse($pasienAktif->tanggal_lahir)->age }} Tahun
                        ({{ \Carbon\Carbon::parse($pasienAktif->tanggal_lahir)->locale('id')->isoFormat('D MMM YYYY') }})
                    </span>
                </div>

                <div class="pasien-card-detail">
                    <div class="pcd-row">
                        <i class="fa-solid fa-id-card"></i>
                        <span class="pcd-label">NIK</span>
                        <span class="pcd-value">{{ $pasienAktif->nik }}</span>
                    </div>
                    <div class="pcd-row">
                        <i class="fa-solid fa-droplet"></i>
                        <span class="pcd-label">Golongan Darah</span>
                        {{-- Kolom golongan_darah belum ada di migration pasiens --}}
                        <span class="pcd-value">{{ $pasienAktif->golongan_darah ?? '-' }}</span>
                    </div>
                    <div class="pcd-row">
                        <i class="fa-solid fa-phone"></i>
                        <span class="pcd-label">No. HP</span>
                        <span class="pcd-value">{{ $pasienAktif->no_hp }}</span>
                    </div>
                    <div class="pcd-row">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span class="pcd-label">Alergi</span>
                        {{-- Kolom alergi belum ada di migration pasiens --}}
                        <span class="pcd-value">{{ $pasienAktif->alergi ?? 'Tidak ada' }}</span>
                    </div>
                    <div class="pcd-row">
                        <i class="fa-solid fa-location-dot"></i>
                        <span class="pcd-label">Alamat</span>
                        <span class="pcd-value">{{ $pasienAktif->alamat }}</span>
                    </div>
                    <div class="pcd-row">
                        <i class="fa-solid fa-phone-volume"></i>
                        <span class="pcd-label">Kontak Darurat</span>
                        {{-- Kolom kontak_darurat belum ada di migration pasiens --}}
                        <span class="pcd-value">{{ $pasienAktif->kontak_darurat ?? '-' }}</span>
                    </div>
                </div>
            </div>
            <a href="{{ route('admin.pasien.show', $pasienAktif->id) }}" class="btn-lihat-profil">
                <i class="fa-solid fa-user"></i> Lihat Profil Pasien
            </a>
        </div>

        {{-- TAB RIWAYAT KUNJUNGAN --}}
        <div class="rm-tabs-card">
            <div class="rm-tabs">
                <button type="button" class="rm-tab active">Riwayat Kunjungan</button>
                <button type="button" class="rm-tab" disabled title="Belum tersedia">Detail Rekam Medis</button>
                <button type="button" class="rm-tab" disabled title="Belum tersedia">Resep Obat</button>
                <button type="button" class="rm-tab" disabled title="Belum tersedia">Tindakan</button>
                <button type="button" class="rm-tab" disabled title="Belum tersedia">Lampiran</button>
            </div>

            <div class="rm-table-wrap">
                <table class="rm-table">
                    <thead>
                        <tr>
                            <th>Tanggal Kunjungan</th>
                            <th>Dokter</th>
                            <th>Keluhan Utama</th>
                            <th>Diagnosa</th>
                            <th>Tindakan</th>
                            <th>Resep</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($riwayat as $r)
                        <tr>
                            <td>
                                <div class="rm-tanggal">{{ \Carbon\Carbon::parse($r->tanggal_periksa)->locale('id')->isoFormat('D MMM YYYY') }}</div>
                                <div class="rm-jam">{{ \Carbon\Carbon::parse($r->tanggal_periksa)->format('H:i') }}</div>
                            </td>
                            <td>
                                <div class="rm-dokter-nama">dr. {{ $r->dokter->nama_lengkap ?? '-' }}</div>
                                <div class="rm-dokter-spes">{{ $r->dokter->spesialisasi ?? '-' }}</div>
                            </td>
                            <td>{{ $r->keluhan ?? '-' }}</td>
                            <td><span class="rm-diagnosa">{{ $r->diagnosa ?? '-' }}</span></td>
                            <td>{{ $r->tindakan ?? '-' }}</td>
                            <td>
                                @php
                                $jumlahObat = $r->resep_obat ? count(array_filter(preg_split('/[,\n]/', $r->resep_obat))) : 0;
                                @endphp
                                <span class="badge-resep">{{ $jumlahObat }} Obat</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.rekam-medis.show', $r->id) }}" class="btn-lihat-detail">
                                    <i class="fa-solid fa-eye"></i> Lihat Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                <i class="fa-solid fa-file-medical"></i>
                                Belum ada riwayat kunjungan untuk pasien ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- RINGKASAN REKAM MEDIS --}}
        <div class="ringkasan-grid">
            <div class="ringkasan-card">
                <div class="ring-icon blue"><i class="fa-solid fa-briefcase-medical"></i></div>
                <div class="ring-text">
                    <span class="ring-label">Total Kunjungan</span>
                    <span class="ring-value">{{ $ringkasan['total_kunjungan'] }} Kali</span>
                </div>
            </div>
            <div class="ringkasan-card">
                <div class="ring-icon green"><i class="fa-solid fa-prescription-bottle-medical"></i></div>
                <div class="ring-text">
                    <span class="ring-label">Total Resep</span>
                    <span class="ring-value">{{ $ringkasan['total_resep'] }} Resep</span>
                </div>
            </div>
            <div class="ringkasan-card">
                <div class="ring-icon orange"><i class="fa-solid fa-syringe"></i></div>
                <div class="ring-text">
                    <span class="ring-label">Total Tindakan</span>
                    <span class="ring-value">{{ $ringkasan['total_tindakan'] }} Tindakan</span>
                </div>
            </div>
            <div class="ringkasan-card">
                <div class="ring-icon purple"><i class="fa-solid fa-flask"></i></div>
                <div class="ring-text">
                    <span class="ring-label">Total Pemeriksaan Lab</span>
                    <span class="ring-value">{{ $ringkasan['total_lab'] }} Kali</span>
                </div>
            </div>
        </div>

        @else
        <div class="pasien-card" style="justify-content:center;">
            <div class="empty-state" style="padding:40px 0;">
                <i class="fa-solid fa-user-doctor"></i>
                Pilih pasien dari daftar di sebelah kiri untuk melihat rekam medisnya.
            </div>
        </div>
        @endif

    </div>
</div>

@endsection

@push('scripts')
<script>
    // Filter form: pastikan pasien_id ikut terkirim saat submit filter
    document.getElementById('filterForm')?.addEventListener('submit', function() {
        // pasien_id sudah ada via hidden input jika pasienAktif ada
    });
</script>
@endpush
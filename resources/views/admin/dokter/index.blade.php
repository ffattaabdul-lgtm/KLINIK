@extends('layouts.admin')

@section('title', 'Data Dokter')
@section('page-title', 'Data Dokter')

@push('styles')
<style>
    .page-header {
        margin-bottom: 24px;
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

    .dokter-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .dokter-stat-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .dsc-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .dsc-icon.blue {
        background: #3B82F6;
        color: #fff;
    }

    .dsc-icon.green {
        background: #22C55E;
        color: #fff;
    }

    .dsc-icon.orange {
        background: #F97316;
        color: #fff;
    }

    .dsc-icon.purple {
        background: #A855F7;
        color: #fff;
    }

    .dsc-label {
        font-size: 12px;
        color: #64748B;
        font-weight: 500;
        display: block;
        margin-bottom: 4px;
    }

    .dsc-value {
        font-size: 28px;
        font-weight: 700;
        color: #0F172A;
        line-height: 1;
        display: block;
    }

    .dsc-sub {
        font-size: 11px;
        color: #94A3B8;
        display: block;
        margin-top: 2px;
    }

    .toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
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
        transition: border-color .2s;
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
        min-width: 180px;
    }

    .btn-filter {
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
    }

    .btn-filter:hover {
        background: #F8FAFC;
    }

    .btn-filter i {
        color: #3B82F6;
    }

    .toolbar-right {
        margin-left: auto;
        display: flex;
        gap: 8px;
    }

    .btn-tambah {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 18px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s;
    }

    .btn-tambah:hover {
        background: #1D4ED8;
        color: #fff;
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

    .table-wrap {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .dokter-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .dokter-table thead tr {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
    }

    .dokter-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        white-space: nowrap;
    }

    .td-nowrap {
    white-space: nowrap;
    }

    .dokter-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background .1s;
        min-width: 1100px;
    }

    .dokter-table tbody tr:last-child {
        border-bottom: none;
    }

    .dokter-table tbody tr:hover {
        background: #F8FAFC;
    }

    .dokter-table td {
        padding: 12px 14px;
        color: #1E293B;
        vertical-align: middle;
    }

    .foto-placeholder {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #DBEAFE;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        color: #1D4ED8;
        border: 2px solid #BFDBFE;
        flex-shrink: 0;
    }

    .nama-dokter {
        font-weight: 600;
        color: #0F172A;
    }

    .badge-aktif {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        background: #DCFCE7;
        color: #15803D;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
    }

    .aksi-group {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-aksi {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #E2E8F0;
        cursor: pointer;
        transition: opacity .15s;
        text-decoration: none;
        font-size: 13px;
        background: none;
    }

    .btn-aksi.view {
        color: #3B82F6;
        background: #EFF6FF;
        border-color: #BFDBFE;
    }

    .btn-aksi.edit {
        color: #2563EB;
        background: #EFF6FF;
        border-color: #BFDBFE;
    }

    .btn-aksi.del {
        color: #DC2626;
        background: #FEF2F2;
        border-color: #FECACA;
    }

    .btn-aksi:hover {
        opacity: .75;
    }

    .jadwal-text {
        font-size: 12px;
        color: #374151;
        line-height: 1.6;
    }

    .table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-top: 1px solid #E2E8F0;
        background: #fff;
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
        transition: all .15s;
        background: #fff;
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

    .table-scroll {
        overflow-x: auto;
    }

    .jadwal-today-dot {
    display: inline-block;
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #22C55E;
    margin-right: 6px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h2>Data Dokter</h2>
    <p>Kelola seluruh data dokter yang terdaftar di klinik.</p>
</div>

{{-- STAT CARDS --}}
<div class="dokter-stat-grid">
    <div class="dokter-stat-card">
        <div class="dsc-icon blue"><i class="fa-solid fa-user-doctor"></i></div>
        <div class="dsc-body">
            <span class="dsc-label">Total Dokter</span>
            <span class="dsc-value">{{ $totalDokter }}</span>
            <span class="dsc-sub">Dokter</span>
        </div>
    </div>
    <div class="dokter-stat-card">
        <div class="dsc-icon green"><i class="fa-solid fa-circle-check"></i></div>
        <div class="dsc-body">
            <span class="dsc-label">Dokter Aktif</span>
            <span class="dsc-value">{{ $dokterAktif }}</span>
            <span class="dsc-sub">Dokter</span>
        </div>
    </div>
    <div class="dokter-stat-card">
        <div class="dsc-icon orange"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="dsc-body">
            <span class="dsc-label">Dokter Non Aktif</span>
            <span class="dsc-value">{{ $dokterNonAktif }}</span>
            <span class="dsc-sub">Dokter</span>
        </div>
    </div>
    <div class="dokter-stat-card">
        <div class="dsc-icon purple"><i class="fa-solid fa-star"></i></div>
        <div class="dsc-body">
            <span class="dsc-label">Total Spesialisasi</span>
            <span class="dsc-value">{{ $totalSpesialisasi }}</span>
            <span class="dsc-sub">Spesialisasi</span>
        </div>
    </div>
</div>

{{-- TOOLBAR --}}
<div class="toolbar">
    <div class="search-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input type="text"
            id="searchInput"
            placeholder="Cari dokter (nama, spesialisasi, no. HP, SIP)..."
            value="{{ request('search') }}" />
    </div>

    <select class="toolbar-select" id="filterSpesialisasi">
        <option value="">Semua Spesialisasi</option>
        @foreach($spesialisasiList as $sp)
        <option value="{{ $sp->id }}" {{ request('spesialisasi') == $sp->id ? 'selected' : '' }}>
            {{ $sp->nama_poli }}
        </option>
        @endforeach
    </select>

    <button class="btn-filter" onclick="applyFilter()">
        <i class="fa-solid fa-filter"></i> Filter
    </button>

    <div class="toolbar-right">
        <a href="{{ route('admin.dokter.create') }}" class="btn-tambah">
            <i class="fa-solid fa-plus"></i> Tambah Dokter
        </a>
        <a href="{{ route('admin.dokter.index', array_merge(request()->query(), ['export'=>'1'])) }}"
            class="btn-export">
            <i class="fa-solid fa-download"></i> Export
        </a>
    </div>
</div>

{{-- TABLE --}}
<div class="table-wrap">
    <div class="table-scroll">
        <table class="dokter-table">
            <thead>
                <tr>
                    <th style="width:48px;">No</th>
                    <th style="width:56px;">Foto</th>
                    <th>Nama Dokter ⇅</th>
                    <th>Spesialisasi ⇅</th>
                    <th>No. SIP</th>
                    <th>No. HP</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Jadwal Praktek</th>
                    <th style="width:100px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokters as $i => $dokter)
                <tr>
                    <td>{{ ($dokters->currentPage() - 1) * $dokters->perPage() + $i + 1 }}</td>
                    <td>
                        @if($dokter->punya_foto)
                            <img src="{{ $dokter->foto_profil_url }}" alt="Foto {{ $dokter->nama_lengkap }}"
                                 style="width:38px; height:38px; border-radius:50%; object-fit:cover; border:2px solid #BFDBFE;">
                        @else
                            <div class="foto-placeholder">
                                {{ strtoupper(substr($dokter->nama_lengkap, 0, 2)) }}
                            </div>
                        @endif
                    </td>
                    <td class="nama-dokter">dr. {{ $dokter->nama_lengkap }}</td>
                    <td>{{ $dokter->spesialisasi }}</td>
                    <td class="td-nowrap">{{ $dokter->sip ?? '-' }}</td>
                    <td>{{ $dokter->no_hp ?? '-' }}</td>
                    <td>{{ $dokter->user->email ?? '-' }}</td>
                    <td><span class="badge-aktif">Aktif</span></td>

                    <td>
                        <div class="jadwal-text">
                            @php
                                $urutanHari = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
                                $hariIni = \Carbon\Carbon::now()->locale('id')->isoFormat('dddd');
                                $jadwalHariIni = ($dokter->jadwals ?? collect())
                                    ->first(fn($j) => $j->hari === $hariIni);
                            @endphp

                            @if($jadwalHariIni)
                                <div class="jadwal-line">
                                    <span class="jadwal-today-dot"></span>
                                    {{ \Carbon\Carbon::parse($jadwalHariIni->jam_mulai)->format('H:i') }}–{{ \Carbon\Carbon::parse($jadwalHariIni->jam_selesai)->format('H:i') }}
                                </div>
                            @else
                                <span style="color:#94A3B8;">Tidak praktik hari ini</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        <div class="aksi-group">
                            <a href="{{ route('admin.dokter.show', $dokter->id) }}"
                                class="btn-aksi view" title="Detail">
                                <i class="fa-solid fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.dokter.edit', $dokter->id) }}"
                                class="btn-aksi edit" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form method="POST"
                                action="{{ route('admin.dokter.destroy', $dokter->id) }}"
                                style="display:inline;"
                                onsubmit="return confirm('Yakin hapus dokter ini? Akun user terkait juga akan dihapus.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-aksi del" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:48px; color:#94A3B8;">
                        <i class="fa-solid fa-inbox fa-2x" style="display:block; margin-bottom:10px;"></i>
                        Tidak ada data dokter ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="table-footer">
        <span class="table-info">
            @if($dokters->total() > 0)
            Menampilkan {{ $dokters->firstItem() }}–{{ $dokters->lastItem() }}
            dari {{ $dokters->total() }} data
            @else
            Tidak ada data
            @endif
        </span>

        @if($dokters->hasPages())
        <div class="pagination">
            @if($dokters->onFirstPage())
            <span class="page-btn arrow" style="opacity:.4; cursor:default;">
                <i class="fa-solid fa-chevron-left"></i>
            </span>
            @else
            <a href="{{ $dokters->previousPageUrl() }}" class="page-btn arrow">
                <i class="fa-solid fa-chevron-left"></i>
            </a>
            @endif

            @foreach($dokters->getUrlRange(1, $dokters->lastPage()) as $page => $url)
            <a href="{{ $url }}"
                class="page-btn {{ $page == $dokters->currentPage() ? 'active' : '' }}">
                {{ $page }}
            </a>
            @endforeach

            @if($dokters->hasMorePages())
            <a href="{{ $dokters->nextPageUrl() }}" class="page-btn arrow">
                <i class="fa-solid fa-chevron-right"></i>
            </a>
            @else
            <span class="page-btn arrow" style="opacity:.4; cursor:default;">
                <i class="fa-solid fa-chevron-right"></i>
            </span>
            @endif
        </div>
        @endif
    </div>
</div>

@endsection

@push('scripts')
<script>
    function applyFilter() {
        const search = document.getElementById('searchInput').value;
        const sp = document.getElementById('filterSpesialisasi').value;
        const params = new URLSearchParams();
        if (search) params.set('search', search);
        if (sp) params.set('spesialisasi', sp);
        window.location.href = '{{ route("admin.dokter.index") }}?' + params.toString();
    }

    document.getElementById('searchInput').addEventListener('keydown', function(e) {
        if (e.key === 'Enter') applyFilter();
    });
</script>
@endpush
@extends('layouts.admin')

@section('title', 'Jadwal Dokter')
@section('page-title', 'Jadwal Dokter')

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

    .jadwal-stat-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 16px;
        margin-bottom: 24px;
    }

    .jadwal-stat-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .jsc-icon {
        width: 52px;
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
    }

    .jsc-icon.blue {
        background: #3B82F6;
        color: #fff;
    }

    .jsc-icon.green {
        background: #22C55E;
        color: #fff;
    }

    .jsc-icon.orange {
        background: #F97316;
        color: #fff;
    }

    .jsc-icon.purple {
        background: #A855F7;
        color: #fff;
    }

    .jsc-label {
        font-size: 12px;
        color: #64748B;
        font-weight: 500;
        display: block;
        margin-bottom: 4px;
    }

    .jsc-value {
        font-size: 28px;
        font-weight: 700;
        color: #0F172A;
        line-height: 1;
        display: block;
    }

    .jsc-sub {
        font-size: 11px;
        color: #94A3B8;
        display: block;
        margin-top: 2px;
    }

    .jadwal-layout {
        display: grid;
        grid-template-columns: 1.7fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
        flex-wrap: wrap;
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
        min-width: 160px;
    }

    .search-wrap {
        position: relative;
        flex: 1;
        min-width: 180px;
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

    .jadwal-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .jadwal-table thead tr {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
    }

    .jadwal-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        white-space: nowrap;
    }

    .jadwal-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
    }

    .jadwal-table tbody tr:last-child {
        border-bottom: none;
    }

    .jadwal-table tbody tr:hover {
        background: #F8FAFC;
    }

    .jadwal-table td {
        padding: 12px 14px;
        color: #1E293B;
        vertical-align: middle;
    }

    .foto-placeholder {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: #DBEAFE;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        color: #1D4ED8;
        border: 2px solid #BFDBFE;
        flex-shrink: 0;
    }

    .nama-dokter-wrap {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nama-dokter {
        font-weight: 600;
        color: #0F172A;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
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

    /* ---------- Sidebar: Kalender ---------- */
    .side-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .side-card-header {
        padding: 14px 16px;
        border-bottom: 1px solid #E2E8F0;
        font-size: 14px;
        font-weight: 700;
        color: #0F172A;
    }

    .calendar-nav {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px 8px;
    }

    .calendar-nav a {
        color: #64748B;
        font-size: 14px;
        text-decoration: none;
    }

    .calendar-nav a:hover {
        color: #2563EB;
    }

    .calendar-month-label {
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 2px;
        text-align: center;
        padding: 0 12px 14px;
    }

    .cal-dow {
        font-size: 10px;
        font-weight: 700;
        color: #94A3B8;
        padding: 4px 0;
    }

    .cal-day {
        position: relative;
        aspect-ratio: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 12px;
        color: #374151;
        text-decoration: none;
    }

    .cal-day:hover {
        background: #F1F5F9;
    }

    .cal-day.muted {
        color: #CBD5E1;
        pointer-events: none;
    }

    .cal-day.selected {
        background: #2563EB;
        color: #fff;
        font-weight: 700;
    }

    .cal-day .dot {
        position: absolute;
        bottom: 3px;
        width: 4px;
        height: 4px;
        border-radius: 50%;
        background: #2563EB;
    }

    .cal-day.selected .dot {
        background: #fff;
    }

    .jadwal-hari-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 16px;
        border-bottom: 1px solid #F1F5F9;
    }

    .jadwal-hari-item:last-child {
        border-bottom: none;
    }

    .jhi-main {
        flex: 1;
        min-width: 0;
    }

    .jhi-dokter {
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
    }

    .jhi-spesialis {
        font-size: 11px;
        color: #64748B;
        margin-top: 1px;
    }

    .jhi-side {
        text-align: right;
    }

    .jhi-kuota {
        font-size: 10px;
        color: #94A3B8;
    }

    .jhi-badge {
        font-size: 10px;
        font-weight: 700;
        background: #DCFCE7;
        color: #15803D;
        padding: 2px 8px;
        border-radius: 20px;
        display: inline-block;
        margin-top: 2px;
    }

    .jhi-empty {
        padding: 20px 16px;
        text-align: center;
        color: #94A3B8;
        font-size: 12px;
    }
</style>
@endpush

@section('content')

<div class="page-header">
    <h2>Jadwal Dokter</h2>
    <p>Kelola jadwal praktik dokter di klinik.</p>
</div>

{{-- STAT CARDS --}}
<div class="jadwal-stat-grid">
    <div class="jadwal-stat-card">
        <div class="jsc-icon blue"><i class="fa-solid fa-calendar-days"></i></div>
        <div>
            <span class="jsc-label">Total Jadwal</span>
            <span class="jsc-value">{{ $stats['total_jadwal'] }}</span>
            <span class="jsc-sub">Jadwal</span>
        </div>
    </div>
    <div class="jadwal-stat-card">
        <div class="jsc-icon green"><i class="fa-solid fa-user-check"></i></div>
        <div>
            <span class="jsc-label">Dokter Aktif</span>
            <span class="jsc-value">{{ $stats['dokter_aktif'] }}</span>
            <span class="jsc-sub">Dokter</span>
        </div>
    </div>
    <div class="jadwal-stat-card">
        <div class="jsc-icon orange"><i class="fa-solid fa-calendar-day"></i></div>
        <div>
            <span class="jsc-label">Hari Ini</span>
            <span class="jsc-value">{{ $stats['jadwal_hari_ini'] }}</span>
            <span class="jsc-sub">Jadwal</span>
        </div>
    </div>
    <div class="jadwal-stat-card">
        <div class="jsc-icon purple"><i class="fa-solid fa-clock-rotate-left"></i></div>
        <div>
            <span class="jsc-label">Jadwal Minggu Ini</span>
            <span class="jsc-value">{{ $stats['jadwal_minggu_ini'] }}</span>
            <span class="jsc-sub">Jadwal</span>
        </div>
    </div>
</div>

<div class="jadwal-layout">
    {{-- ============ KOLOM KIRI: FILTER + TABEL ============ --}}
    <div>
        <form method="GET" action="{{ route('admin.jadwal.index') }}" class="toolbar">
            <select name="dokter_id" class="toolbar-select" onchange="this.form.submit()">
                <option value="">Semua Dokter</option>
                @foreach($dokters as $dokter)
                <option value="{{ $dokter->id }}" {{ request('dokter_id') == $dokter->id ? 'selected' : '' }}>
                    dr. {{ $dokter->nama_lengkap }}
                </option>
                @endforeach
            </select>

            <select name="hari" class="toolbar-select" onchange="this.form.submit()">
                <option value="">Semua Hari</option>
                @foreach($hariList as $hari)
                <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                @endforeach
            </select>

            <div class="search-wrap">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari nama dokter..." value="{{ request('search') }}">
            </div>

            <button type="submit" class="btn-filter">
                <i class="fa-solid fa-filter"></i> Filter
            </button>

            <div class="toolbar-right">
                <a href="{{ route('admin.jadwal.create') }}" class="btn-tambah">
                    <i class="fa-solid fa-plus"></i> Tambah Jadwal
                </a>
                <a href="{{ route('admin.jadwal.index', array_merge(request()->query(), ['export' => '1'])) }}" class="btn-export">
                    <i class="fa-solid fa-download"></i> Export
                </a>
            </div>
        </form>

        <div class="table-wrap">
            <table class="jadwal-table">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Dokter</th>
                        <th>Spesialisasi</th>
                        <th>Hari</th>
                        <th>Jam</th>
                        <th>Kuota</th>
                        <th>Status</th>
                        <th style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $i => $jadwal)
                    <tr>
                        <td>{{ ($jadwals->currentPage() - 1) * $jadwals->perPage() + $i + 1 }}</td>
                        <td>
                            <div class="nama-dokter-wrap">
                                <div class="foto-placeholder">{{ strtoupper(substr($jadwal->dokter->nama_lengkap, 0, 2)) }}</div>
                                <span class="nama-dokter">dr. {{ $jadwal->dokter->nama_lengkap }}</span>
                            </div>
                        </td>
                        <td>{{ $jadwal->dokter->spesialisasi }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</td>
                        <td>{{ $jadwal->kuota }}</td>
                        <td>
                            <span class="badge-status {{ $jadwal->status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif' }}">
                                {{ ucfirst($jadwal->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="aksi-group">
                                <a href="{{ route('admin.jadwal.show', $jadwal->id) }}" class="btn-aksi view" title="Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.jadwal.edit', $jadwal->id) }}" class="btn-aksi edit" title="Edit">
                                    <i class="fa-solid fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('admin.jadwal.destroy', $jadwal->id) }}" style="display:inline;"
                                    onsubmit="return confirm('Yakin hapus jadwal ini?')">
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
                        <td colspan="8" style="text-align:center; padding:48px; color:#94A3B8;">
                            <i class="fa-solid fa-inbox fa-2x" style="display:block; margin-bottom:10px;"></i>
                            Tidak ada data jadwal ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="table-footer">
                <span class="table-info">
                    @if($jadwals->total() > 0)
                    Menampilkan {{ $jadwals->firstItem() }}-{{ $jadwals->lastItem() }} dari {{ $jadwals->total() }} data
                    @else
                    Tidak ada data
                    @endif
                </span>

                @if($jadwals->hasPages())
                <div class="pagination">
                    @if($jadwals->onFirstPage())
                    <span class="page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                    <a href="{{ $jadwals->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @foreach($jadwals->getUrlRange(1, $jadwals->lastPage()) as $page => $url)
                    <a href="{{ $url }}" class="page-btn {{ $page == $jadwals->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach

                    @if($jadwals->hasMorePages())
                    <a href="{{ $jadwals->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                    <span class="page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ============ KOLOM KANAN: KALENDER + JADWAL HARI INI ============ --}}
    <div>
        <div class="side-card">
            <div class="side-card-header">Kalender Jadwal</div>
            <div class="calendar-nav">
                <a href="{{ route('admin.jadwal.index', array_merge(request()->query(), ['bulan_kalender' => $bulanKalender->copy()->subMonth()->format('Y-m')])) }}">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <span class="calendar-month-label">{{ $bulanKalender->translatedFormat('F Y') }}</span>
                <a href="{{ route('admin.jadwal.index', array_merge(request()->query(), ['bulan_kalender' => $bulanKalender->copy()->addMonth()->format('Y-m')])) }}">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
            <div class="calendar-grid">
                @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $dow)
                <div class="cal-dow">{{ $dow }}</div>
                @endforeach

                @php
                $startOffset = $bulanKalender->copy()->startOfMonth()->dayOfWeek; // 0 = Minggu
                $daysInMonth = $bulanKalender->daysInMonth;
                @endphp

                @for($i = 0; $i < $startOffset; $i++)
                    <span class="cal-day muted"></span>
                    @endfor

                    @for($day = 1; $day <= $daysInMonth; $day++)
                        @php
                        $thisDate=$bulanKalender->copy()->day($day);
                        $thisDateStr = $thisDate->format('Y-m-d');
                        $isSelected = $thisDateStr === $tanggalDipilih->format('Y-m-d');
                        $hasJadwal = in_array($thisDateStr, $tanggalBertanda);
                        @endphp
                        <a href="{{ route('admin.jadwal.index', array_merge(request()->query(), ['tanggal' => $thisDateStr])) }}"
                            class="cal-day {{ $isSelected ? 'selected' : '' }}">
                            {{ $day }}
                            @if($hasJadwal)<span class="dot"></span>@endif
                        </a>
                        @endfor
            </div>
        </div>

        <div class="side-card">
            <div class="side-card-header">Jadwal {{ $tanggalDipilih->translatedFormat('d F Y') }}</div>
            @forelse($jadwalHariIni as $j)
            <div class="jadwal-hari-item">
                <div class="jhi-main">
                    <div class="jhi-dokter">dr. {{ $j->dokter->nama_lengkap }}</div>
                    <div class="jhi-spesialis">{{ $j->dokter->spesialisasi }} &middot; {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}-{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</div>
                </div>
                <div class="jhi-side">
                    <div class="jhi-kuota">Kuota: {{ $j->kuota }}</div>
                    <span class="jhi-badge">{{ $j->terisi }} Terisi</span>
                </div>
            </div>
            @empty
            <div class="jhi-empty">Tidak ada jadwal pada tanggal ini.</div>
            @endforelse
        </div>
    </div>
</div>

@endsection
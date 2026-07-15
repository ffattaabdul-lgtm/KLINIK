@extends('layouts.admin')

@section('title', 'Laporan Pasien')
@section('page-title', 'Laporan Pasien')

@push('styles')
<style>
    .report-container {
        font-family: 'Inter', sans-serif;
        color: #1E293B;
    }

    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .page-header-left h2 {
        font-size: 22px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 4px 0;
    }

    .page-header-left p {
        font-size: 13px;
        color: #64748B;
        margin: 0;
    }

    /* Filters Toolbar */
    .toolbar {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .filter-input-group {
        position: relative;
    }

    .filter-input-group i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #64748B;
        font-size: 14px;
    }

    .filter-date-input {
        padding: 9px 12px 9px 36px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        min-width: 200px;
        color: #334155;
        font-weight: 500;
    }

    .toolbar-select {
        padding: 9px 32px 9px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
        background: #fff;
        min-width: 160px;
        font-weight: 500;
    }

    .btn-filter {
        display: flex;
        align-items: center;
        gap: 6px;
        padding: 9px 16px;
        background: #0061FF;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        font-weight: 500;
    }

    .btn-filter:hover {
        background: #0052D4;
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
        color: #334155;
        cursor: pointer;
        font-weight: 500;
        text-decoration: none;
    }

    .btn-export:hover {
        background: #F8FAFC;
    }

    /* Dashboard Cards Grid (5 Columns) */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }

    .stat-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        position: relative;
    }

    .sc-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        flex-shrink: 0;
    }

    .sc-icon.blue {
        background: #EFF6FF;
        color: #0061FF;
    }

    .sc-icon.green {
        background: #ECFDF5;
        color: #10B981;
    }

    .sc-icon.orange {
        background: #FFF7ED;
        color: #F97316;
    }

    .sc-icon.purple {
        background: #F5F3FF;
        color: #8B5CF6;
    }

    .sc-icon.teal {
        background: #F0FDFA;
        color: #14B8A6;
    }

    .sc-label {
        font-size: 11px;
        color: #64748B;
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .sc-value {
        font-size: 24px;
        font-weight: 700;
        color: #0F172A;
        display: block;
        line-height: 1.2;
    }

    .sc-sub {
        font-size: 11px;
        color: #64748B;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sc-trend-up {
        color: #10B981;
        font-weight: 600;
    }

    /* Charts Layout Grid */
    .charts-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 16px;
        margin-bottom: 20px;
    }

    .chart-box {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 16px;
    }

    .chart-title {
        font-size: 14px;
        font-weight: 700;
        color: #0F172A;
    }

    .chart-select {
        padding: 4px 8px;
        border: 1px solid #E2E8F0;
        border-radius: 6px;
        font-size: 12px;
        color: #475569;
        background: #fff;
    }

    /* Custom Donut Chart Legend Styling */
    .donut-container {
        display: flex;
        align-items: center;
        gap: 20px;
        height: 180px;
    }

    .donut-canvas-wrap {
        width: 160px;
        height: 160px;
        position: relative;
    }

    .donut-legend-wrap {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
    }

    .legend-label-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
    }

    .legend-dot.blue {
        background: #0061FF;
    }

    .legend-dot.green {
        background: #10B981;
    }

    .legend-name {
        color: #475569;
        font-weight: 500;
    }

    .legend-values {
        font-weight: 600;
        color: #0F172A;
    }

    .legend-pct {
        color: #64748B;
        font-weight: 400;
        margin-left: 6px;
    }

    .donut-total-row {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid #F1F5F9;
        display: flex;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
    }

    /* Table Section Styling */
    .table-section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 12px;
    }

    .table-title {
        font-size: 14px;
        font-weight: 700;
        color: #0F172A;
    }

    .btn-link-detail {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 12px;
        color: #0061FF;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid #E2E8F0;
        padding: 6px 12px;
        border-radius: 6px;
        background: #fff;
    }

    .btn-link-detail:hover {
        background: #F8FAFC;
    }

    .table-wrap {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .patient-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .patient-table thead tr {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
    }

    .patient-table th {
        padding: 14px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        white-space: nowrap;
    }

    .patient-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background .1s;
    }

    .patient-table tbody tr:last-child {
        border-bottom: none;
    }

    .patient-table tbody tr:hover {
        background: #F8FAFC;
    }

    .patient-table td {
        padding: 12px 16px;
        color: #334155;
        vertical-align: middle;
    }

    .patient-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .patient-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        object-fit: cover;
    }

    .patient-name {
        font-weight: 600;
        color: #0F172A;
    }

    .badge-status {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        background: #DCFCE7;
        color: #15803D;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-action-view {
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #E2E8F0;
        color: #0061FF;
        background: #fff;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-action-view:hover {
        background: #EFF6FF;
        border-color: #BFDBFE;
    }

    /* Table Footer & Custom Pagination Match */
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

    /* Customizing Laravel's default Tailwind Pagination into simpler layout matching the target UI */
    .table-footer nav {
        display: flex;
        align-items: center;
    }

    .table-footer svg {
        width: 16px;
        height: 16px;
    }
</style>
@endpush

@section('content')
<div class="report-container">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Laporan Pasien</h2>
            <p>Laporan data pasien yang terdaftar dan kunjungan pasien di klinik.</p>
        </div>
    </div>

    {{-- FILTERS TOOLBAR --}}
    <div class="toolbar">
        <div class="filter-input-group">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="text" class="filter-date-input" id="filterPeriode" value="{{ request('periode', '01/06/2024 - 30/06/2024') }}">
        </div>

        <select class="toolbar-select" id="filterDokter">
            <option value="">Semua Dokter</option>
            @foreach($dokterList ?? [] as $dokter)
            <option value="{{ $dokter->id }}" {{ request('dokter_id') == $dokter->id ? 'selected' : '' }}>
                dr. {{ $dokter->nama_lengkap }}
            </option>
            @endforeach
        </select>

        <select class="toolbar-select" id="filterGender">
            <option value="">Semua Jenis Kelamin</option>
            <option value="L" {{ request('gender') == 'L' ? 'selected' : '' }}>Laki-laki</option>
            <option value="P" {{ request('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
        </select>

        <select class="toolbar-select" id="filterUsia">
            <option value="">Semua Kelompok Usia</option>
            <option value="anak" {{ request('usia') == 'anak' ? 'selected' : '' }}>Anak-anak</option>
            <option value="dewasa" {{ request('usia') == 'dewasa' ? 'selected' : '' }}>Dewasa</option>
            <option value="lansia" {{ request('usia') == 'lansia' ? 'selected' : '' }}>Lansia</option>
        </select>

        <button class="btn-filter" onclick="applyReportFilter()">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        <div class="toolbar-right">
            <a href="{{ route('admin.laporan.pasien', array_merge(request()->query(), ['export'=>'1'])) }}" class="btn-export">
                <i class="fa-solid fa-download"></i> Export
            </a>
        </div>
    </div>

    {{-- STATISTIC CARDS (5 COLUMNS DINAMIS) --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="sc-icon blue"><i class="fa-solid fa-users"></i></div>
            <div class="sc-body">
                <span class="sc-label">Total Pasien Terdaftar</span>
                <span class="sc-value">{{ number_format($totalPasien ?? 0, 0, ',', '.') }}</span>
                <span class="sc-sub">Semua pasien</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon green"><i class="fa-solid fa-user-plus"></i></div>
            <div class="sc-body">
                <span class="sc-label">Pasien Baru</span>
                <span class="sc-value">{{ number_format($pasienBaru ?? 0, 0, ',', '.') }}</span>
                <span class="sc-sub"><span class="sc-trend-up">▲ {{ $trenPasienBaru }}</span> dari periode lalu</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon orange"><i class="fa-solid fa-user-clock"></i></div>
            <div class="sc-body">
                <span class="sc-label">Pasien Lama</span>
                <span class="sc-value">{{ number_format($pasienLama ?? 0, 0, ',', '.') }}</span>
                <span class="sc-sub"><span class="sc-trend-up">▲ {{ $trenPasienLama }}</span> dari periode lalu</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon purple"><i class="fa-solid fa-calendar-check"></i></div>
            <div class="sc-body">
                <span class="sc-label">Total Kunjungan</span>
                <span class="sc-value">{{ number_format($totalKunjungan ?? 0, 0, ',', '.') }}</span>
                <span class="sc-sub">
                    <span class="sc-trend-up">▲ {{ $trenKunjunganPersen ?? '0%' }}</span>
                    dari periode lalu
                </span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon teal"><i class="fa-solid fa-chart-simple"></i></div>
            <div class="sc-body">
                <span class="sc-label">Rata-rata Kunjungan / Pasien</span>
                <span class="sc-value">{{ number_format($rataKunjungan ?? 0, 2, ',', '.') }}</span>
                <span class="sc-sub">kali</span>
            </div>
        </div>
    </div>

    {{-- CHARTS SECTION --}}
    <div class="charts-grid">
        {{-- LINE CHART --}}
        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Trend Kunjungan Pasien</span>
                <select class="chart-select" id="chartFormat">
                    <option value="harian">Harian</option>
                    <option value="bulanan">Bulanan</option>
                </select>
            </div>
            <div style="height: 200px; position: relative;">
                <canvas id="trendKunjunganChart"></canvas>
            </div>
        </div>

        {{-- DONUT CHART --}}
        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Distribusi Pasien Berdasarkan Jenis Kelamin</span>
            </div>
            <div class="donut-container">
                <div class="donut-canvas-wrap">
                    <canvas id="genderDonutChart"></canvas>
                </div>
                <div class="donut-legend-wrap">
                    <div class="legend-item">
                        <div class="legend-label-group">
                            <div class="legend-dot blue"></div>
                            <span class="legend-name">Laki-laki</span>
                        </div>
                        <span class="legend-values">
                            {{ number_format($jumlahLaki ?? 0, 0, ',', '.') }}
                            <span class="legend-pct">({{ $pctLaki ?? 0 }}%)</span>
                        </span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-label-group">
                            <div class="legend-dot green"></div>
                            <span class="legend-name">Perempuan</span>
                        </div>
                        <span class="legend-values">
                            {{ number_format($jumlahPerempuan ?? 0, 0, ',', '.') }}
                            <span class="legend-pct">({{ $pctPerempuan ?? 0 }}%)</span>
                        </span>
                    </div>
                    <div class="donut-total-row">
                        <span>Total</span>
                        <span>{{ number_format(($jumlahLaki ?? 0) + ($jumlahPerempuan ?? 0), 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- PATIENT TABLE DATA --}}
    <div class="table-section-header" style="margin-top: 24px;">
        <span class="table-title">Data Pasien</span>
        <a href="{{ route('admin.pasien.index') }}" class="btn-link-detail"><i class="fa-solid fa-eye"></i> Lihat Detail</a>
    </div>

    <div class="table-wrap" style="width: 100%; overflow-x: auto; background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; margin-bottom: 20px;">
        <table class="patient-table" style="width: 100%; border-collapse: collapse; min-width: 1000px; font-size: 13px;">
            <thead>
                <tr style="background: #F8FAFC; border-bottom: 1px solid #E2E8F0;">
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B; width: 60px;">No.</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">Pasien</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">No. RM</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">Jenis Kelamin</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">Tanggal Lahir</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">No. HP</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">Total Kunjungan</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B;">Kunjungan Terakhir</th>
                    <th style="padding: 14px 16px; text-align: left; font-weight: 600; color: #64748B; width: 120px;">Status Pasien</th>
                    <th style="padding: 14px 16px; text-align: center; font-weight: 600; color: #64748B; width: 80px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasienList ?? [] as $i => $pasien)
                <tr style="border-bottom: 1px solid #F1F5F9;">
                    <td style="padding: 12px 16px;">{{ ($pasienList->currentPage() - 1) * $pasienList->perPage() + $i + 1 }}</td>
                    <td style="padding: 12px 16px;">
                        <div class="patient-profile" style="display: flex; align-items: center; gap: 10px;">
                            <img src="{{ $pasien->foto ? asset('storage/'.$pasien->foto) : 'https://ui-avatars.com/api/?name='.urlencode($pasien->nama_lengkap).'&background=DBEAFE&color=1D4ED8' }}" class="patient-avatar" style="width: 32px; height: 32px; border-radius: 50%; object-fit: cover;" alt="Avatar">
                            <span class="patient-name" style="font-weight: 600; color: #0F172A;">{{ $pasien->nama_lengkap }}</span>
                        </div>
                    </td>
                    <td style="padding: 12px 16px;">{{ $pasien->no_rm }}</td>
                    <td style="padding: 12px 16px;">{{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                    <td style="padding: 12px 16px;">
                        {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d M Y') }}
                        ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} th)
                    </td>
                    <td style="padding: 12px 16px;">{{ $pasien->no_hp ?? '-' }}</td>
                    <td style="padding: 12px 16px; text-align: center;">{{ $pasien->kunjungan_count ?? 0 }}</td>
                    <td style="padding: 12px 16px;">{{ $pasien->kunjungan_terakhir ? \Carbon\Carbon::parse($pasien->kunjungan_terakhir)->translatedFormat('d M Y') : '-' }}</td>
                    <td style="padding: 12px 16px;"><span class="badge-status" style="display: inline-flex; padding: 4px 12px; background: #DCFCE7; color: #15803D; border-radius: 6px; font-size: 12px; font-weight: 600;">Aktif</span></td>
                    <td style="padding: 12px 16px;" align="center">
                        <a href="{{ route('admin.pasien.show', $pasien->id) }}" class="btn-action-view" style="width: 32px; height: 32px; border-radius: 6px; display: flex; align-items: center; justify-content: center; border: 1px solid #E2E8F0; color: #0061FF; background: #fff; text-decoration: none;" title="Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="10" style="text-align:center; padding:48px; color:#94A3B8;">
                        <i class="fa-solid fa-inbox fa-2x" style="display:block; margin-bottom:10px;"></i>
                        Tidak ada data laporan pasien dalam periode ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>

        {{-- TABLE FOOTER PAGINATION --}}
        <div class="table-footer" style="display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-top: 1px solid #E2E8F0; background: #fff;">
            <span class="table-info" style="font-size: 12px; color: #64748B;">
                @if(isset($pasienList) && $pasienList->total() > 0)
                Menampilkan {{ $pasienList->firstItem() }} - {{ $pasienList->lastItem() }} dari {{ $pasienList->total() }} data
                @else
                Tidak ada data
                @endif
            </span>
            @if(isset($pasienList) && $pasienList->hasPages())
            <div class="pagination-wrapper">
                {{ $pasienList->appends(request()->query())->links() }}
            </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const lineCanvas = document.getElementById('trendKunjunganChart');
        if (lineCanvas && window.Chart) {
            new Chart(lineCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: @json($chartLabels),
                    datasets: [
                        {
                            label: 'Kunjungan',
                            data: @json($chartDataKunjungan),
                            borderColor: '#0061FF',
                            backgroundColor: 'rgba(0, 97, 255, 0.08)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.35,
                            pointRadius: 3
                        },
                        {
                            label: 'Pasien Baru',
                            data: @json($chartDataPasienBaru),
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.08)',
                            borderWidth: 2,
                            tension: 0.35,
                            pointRadius: 3
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: { mode: 'index', intersect: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: '#94A3B8', font: { size: 11 } },
                            grid: { color: '#F1F5F9' }
                        },
                        x: {
                            ticks: { color: '#475569', font: { size: 11 }, maxRotation: 0, autoSkip: true },
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const donutCanvas = document.getElementById('genderDonutChart');
        if (donutCanvas && window.Chart) {
            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [@json($jumlahLaki ?? 0), @json($jumlahPerempuan ?? 0)],
                        backgroundColor: ['#0061FF', '#10B981'],
                        borderWidth: 0,
                        cutout: '70%'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }
    });

    function applyReportFilter() {
        const periode = document.getElementById('filterPeriode')?.value;
        const dokter = document.getElementById('filterDokter')?.value;
        const gender = document.getElementById('filterGender')?.value;
        const usia = document.getElementById('filterUsia')?.value;

        const params = new URLSearchParams();
        if (periode) params.set('periode', periode);
        if (dokter) params.set('dokter_id', dokter);
        if (gender) params.set('gender', gender);
        if (usia) params.set('usia', usia);

        window.location.href = '{{ route("admin.laporan.pasien") }}?' + params.toString();
    }
</script>
@endpush

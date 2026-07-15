@extends('layouts.admin')

@section('title', 'Laporan Rekam Medis')
@section('page-title', 'Laporan Rekam Medis')

@push('styles')
<style>
    .report-container {
        font-family: 'Inter', sans-serif;
        color: #1E293B;
        padding: 24px;
        max-width: 100%;
        overflow-x: hidden;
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

    /* Toolbar Filters */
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

    /* Stats Cards Grid */
    /* Stats Cards Grid - Dipaksa 5 Kolom Sejajar */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        /* Mengunci pas menjadi 5 kolom sejajar */
        gap: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 1200px) {
        .stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
            /* Layar sedang jadi 3 kolom */
        }
    }

    @media (max-width: 768px) {
        .stat-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr));
            /* Layar HP jadi 1 kolom memanjang */
        }
    }

    .stat-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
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

    .sc-icon.purple {
        background: #F5F3FF;
        color: #8B5CF6;
    }

    .sc-icon.green {
        background: #ECFDF5;
        color: #10B981;
    }

    .sc-icon.orange {
        background: #FFF7ED;
        color: #F97316;
    }

    .sc-icon.blue {
        background: #EFF6FF;
        color: #0061FF;
    }

    .sc-icon.pink {
        background: #FDF2F8;
        color: #EC4899;
    }

    .sc-label {
        font-size: 11px;
        color: #64748B;
        font-weight: 600;
        display: block;
        margin-bottom: 6px;
        text-transform: uppercase;
    }

    .sc-value {
        font-size: 24px;
        font-weight: 700;
        color: #0F172A;
        display: block;
    }

    .sc-sub {
        font-size: 11px;
        color: #64748B;
        margin-top: 4px;
        display: block;
    }

    .sc-trend-up {
        color: #10B981;
        font-weight: 600;
    }

    /* Charts Layout Grid */
    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 16px;
        margin-bottom: 20px;
    }

    @media (min-width: 992px) {
        .charts-grid {
            grid-template-columns: 2fr 1fr;
        }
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

    /* Custom Donut Legend */
    .donut-container {
        display: flex;
        align-items: center;
        gap: 20px;
        min-height: 180px;
        flex-wrap: wrap;
    }

    .donut-canvas-wrap {
        width: 140px;
        height: 140px;
        position: relative;
        flex-shrink: 0;
    }

    .donut-legend-wrap {
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 8px;
        min-width: 150px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12px;
    }

    .legend-dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    /* Table Wrapper Responsive */
    .table-wrap {
        width: 100%;
        overflow-x: auto;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .patient-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
        min-width: 1100px;
    }

    .patient-table th {
        padding: 14px 16px;
        text-align: left;
        background: #F8FAFC;
        font-weight: 600;
        color: #64748B;
        border-bottom: 1px solid #E2E8F0;
    }

    .patient-table td {
        padding: 12px 16px;
        color: #334155;
        border-bottom: 1px solid #F1F5F9;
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

    .badge-status-done {
        display: inline-flex;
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
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #E2E8F0;
        color: #0061FF;
        background: #fff;
        text-decoration: none;
    }
</style>
@endpush

@section('content')
<div class="report-container">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Laporan Rekam Medis</h2>
            <p>Laporan data rekam medis pasien berdasarkan periode, dokter, dan jenis layanan.</p>
        </div>
    </div>

    {{-- FILTERS TOOLBAR --}}
    <div class="toolbar">
        <div class="filter-input-group">
            <i class="fa-solid fa-calendar-days"></i>
            <input type="text" class="filter-date-input" id="filterPeriode" value="{{ $periode }}">
        </div>

        <select class="toolbar-select" id="filterDokter">
            <option value="">Semua Dokter</option>
            @foreach($dokterList as $doc)
            <option value="{{ $doc->id }}" {{ request('dokter_id') == $doc->id ? 'selected' : '' }}>dr. {{ $doc->nama_lengkap }}</option>
            @endforeach
        </select>

        <select class="toolbar-select" id="filterLayanan">
            <option value="">Semua Jenis Layanan</option>
            <option value="Umum" {{ request('layanan') == 'Umum' ? 'selected' : '' }}>Pemeriksaan Umum</option>
            <option value="Gigi" {{ request('layanan') == 'Gigi' ? 'selected' : '' }}>Pemeriksaan Gigi</option>
            <option value="Spesialis" {{ request('layanan') == 'Spesialis' ? 'selected' : '' }}>Konsultasi Spesialis</option>
        </select>

        <input type="text" class="filter-date-input" id="filterDiagnosa" placeholder="Semua Diagnosis..." value="{{ request('diagnosa') }}" style="padding-left:12px;">

        <button class="btn-filter" onclick="applyMedisFilter()">
            <i class="fa-solid fa-filter"></i> Filter
        </button>

        <div class="toolbar-right">
            <button class="btn-export"><i class="fa-solid fa-download"></i> Export</button>
        </div>
    </div>

    {{-- METRIC CARDS --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="sc-icon purple"><i class="fa-solid fa-file-medical"></i></div>
            <div>
                <span class="sc-label">Total Rekam Medis</span>
                <span class="sc-value">{{ number_format($totalRekamMedis, 0, ',', '.') }}</span>
                <span class="sc-sub">Semua rekam medis</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon green"><i class="fa-solid fa-folder-plus"></i></div>
            <div>
                <span class="sc-label">Rekam Medis Baru</span>
                <span class="sc-value">{{ number_format($pasienBaru, 0, ',', '.') }}</span>
                <span class="sc-sub"><span class="sc-trend-up">▲ 12.8%</span> dari periode lalu</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon orange"><i class="fa-solid fa-folder-open"></i></div>
            <div>
                <span class="sc-label">Rekam Medis Lama</span>
                <span class="sc-value">{{ number_format($pasienLama, 0, ',', '.') }}</span>
                <span class="sc-sub"><span class="sc-trend-up">▲ 8.7%</span> dari periode lalu</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon blue"><i class="fa-solid fa-user-md"></i></div>
            <div>
                <span class="sc-label">Rata-rata Pemeriksaan / Hari</span>
                <span class="sc-value">{{ number_format($rataPemeriksaan, 1, ',', '.') }}</span>
                <span class="sc-sub">dari total periode</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon pink"><i class="fa-solid fa-notes-medical"></i></div>
            <div>
                <span class="sc-label">Total Tindakan</span>
                <span class="sc-value">{{ number_format($totalTindakan, 0, ',', '.') }}</span>
                <span class="sc-sub">Semua tindakan medis</span>
            </div>
        </div>
    </div>

    {{-- CHARTS GRID --}}
    <div class="charts-grid">
        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Trend Rekam Medis</span>
            </div>
            <div style="height: 220px; position: relative;">
                <canvas id="trendMedisChart" data-labels="{{ json_encode($chartLabels) }}" data-values="{{ json_encode($chartDataKunjungan) }}"></canvas>
            </div>
        </div>

        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Distribusi Berdasarkan Layanan</span>
            </div>
            <div class="donut-container">
                <div class="donut-canvas-wrap">
                    <canvas id="layananDonutChart"></canvas>
                </div>
                <div class="donut-legend-wrap">
                    @foreach($distribusiLayanan as $index => $res)
                    <div class="legend-item">
                        <span><span class="legend-dot" style="background-color: {{ $index == 0 ? '#0061FF' : ($index == 1 ? '#10B981' : '#F59E0B') }};"></span>{{ $res->nama_layanan }}</span>
                        <strong>{{ $res->jumlah }}</strong>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- DATA TABLE REKAM MEDIS --}}
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <span style="font-size:14px; font-weight:700; color:#0F172A;">Data Rekam Medis</span>
    </div>

    <div class="table-wrap">
        <table class="patient-table">
            <thead>
                <tr>
                    <th style="width: 50px;">No.</th>
                    <th>No. RM</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Tanggal</th>
                    <th>Diagnosa</th>
                    <th>Tindakan</th>
                    <th>Status</th>
                    <th style="text-align:center; width:60px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rekamMedisList as $idx => $rm)
                <tr>
                    <td>{{ ($rekamMedisList->currentPage() - 1) * $rekamMedisList->perPage() + $idx + 1 }}</td>
                    <td style="font-weight:600; color:#0061FF;">{{ $rm->pasien->no_rm ?? '-' }}</td>
                    <td>
                        <div class="patient-profile">
                            <span style="font-weight:600; color:#0F172A;">{{ $rm->pasien->nama_lengkap ?? '-' }}</span>
                        </div>
                    </td>
                    <td><strong>dr. {{ $rm->dokter->nama_lengkap ?? '-' }}</strong></td>
                    <td>{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->translatedFormat('d M Y H:i') }}</td>
                    <td><span style="background:#F1F5F9; padding:4px 8px; border-radius:4px;">{{ $rm->diagnosa }}</span></td>
                    <td>{{ $rm->tindakan ?? '-' }}</td>
                    <td><span class="badge-status-done">Selesai</span></td>
                    <td align="center">
                        <a href="{{ route('admin.rekam-medis.show', $rm->id) }}" class="btn-action-view" title="Lihat Detail Rekam Medis">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" style="text-align:center; padding:40px; color:#94A3B8;">Tidak ada data rekam medis.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div style="display:flex; justify-content:space-between; padding:14px 16px; background:#fff; border-top:1px solid #E2E8F0; font-size:12px; color:#64748B;">
            <span>Menampilkan {{ $rekamMedisList->firstItem() }} - {{ $rekamMedisList->lastItem() }} dari {{ $rekamMedisList->total() }} data</span>
            <div>{{ $rekamMedisList->appends(request()->query())->links() }}</div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // 1. Line Chart Trend (Kunjungan Rekam Medis)
        const lineCanvas = document.getElementById('trendMedisChart');
        if (lineCanvas) {
            // Ambil data dari HTML attributes dengan aman
            const lineLabels = JSON.parse(lineCanvas.dataset.labels || '[]');
            const lineData = JSON.parse(lineCanvas.dataset.values || '[]');

            new Chart(lineCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: lineLabels,
                    datasets: [{
                        label: 'Rekam Medis',
                        data: lineData,
                        borderColor: '#0061FF',
                        backgroundColor: 'rgba(0, 97, 255, 0.1)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // 2. DONUT CHART (DISTRIBUSI LAYANAN)
        const donutCanvas = document.getElementById('layananDonutChart');
        if (donutCanvas) {
            let donutLabels = JSON.parse(donutCanvas.dataset.labels || '[]');
            let donutData = JSON.parse(donutCanvas.dataset.values || '[]').map(Number);

            const colors = ['#0061FF', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6'];

            if (donutData.length === 0 || donutData.reduce((a, b) => a + b, 0) === 0) {
                donutLabels = donutLabels.length > 0 ? donutLabels : ['Belum Ada Data'];
                donutData = [1];
            }

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: donutLabels,
                    datasets: [{
                        data: donutData,
                        backgroundColor: colors,
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });

            const legendWrap = document.getElementById('js-custom-legend');
            if (legendWrap && donutLabels.length > 0) {
                legendWrap.innerHTML = donutLabels.map((label, index) => {
                    const value = donutData[index] || 0;
                    const color = colors[index % colors.length];
                    return `
                    <div class="legend-item">
                        <div style="display: flex; align-items: center;">
                            <span class="legend-dot" style="background: ${color}"></span>
                            <span style="color: #475569; font-weight: 500;">${label}</span>
                        </div>
                        <span style="font-weight: 700; color: #0F172A;">${value}</span>
                    </div>
                `;
                }).join('');
            }
        }

    });

    function applyMedisFilter() {
        const periode = document.getElementById('filterPeriode').value;
        const dokter = document.getElementById('filterDokter').value;
        const layanan = document.getElementById('filterLayanan').value;
        const diagnosa = document.getElementById('filterDiagnosa').value;

        const params = new URLSearchParams();
        if (periode) params.set('periode', periode);
        if (dokter) params.set('dokter_id', dokter);
        if (layanan) params.set('layanan', layanan);
        if (diagnosa) params.set('diagnosa', diagnosa);

        window.location.href = '?' + params.toString();
    }
</script>
@endpush
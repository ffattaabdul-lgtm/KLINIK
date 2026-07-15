@extends('layouts.admin')

@section('title', 'Laporan Pembayaran')
@section('page-title', 'Laporan Pembayaran')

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
        min-width: 210px;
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

    /* Stats Cards Grid — 5 kolom sejajar */
    .stat-grid {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    @media (max-width: 1200px) {
        .stat-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 768px) {
        .stat-grid {
            grid-template-columns: repeat(1, minmax(0, 1fr));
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

    .sc-icon.red {
        background: #FEF2F2;
        color: #EF4444;
    }

    .sc-icon.teal {
        background: #F0FDFA;
        color: #0D9488;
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
        font-size: 22px;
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

    .chart-period-select {
        padding: 6px 28px 6px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 7px;
        font-size: 12.5px;
        color: #334155;
        background: #fff;
    }

    /* Custom Donut Legend */
    .donut-container {
        display: flex;
        flex-direction: column;
        gap: 18px;
    }

    .donut-canvas-wrap {
        width: 150px;
        height: 150px;
        position: relative;
        margin: 0 auto;
    }

    .donut-legend-wrap {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 12.5px;
    }

    .legend-item .li-left {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #334155;
        font-weight: 500;
    }

    .legend-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
        flex-shrink: 0;
    }

    .legend-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 12px;
        border-top: 1px solid #F1F5F9;
        font-size: 13px;
    }

    .legend-total strong {
        font-size: 14px;
        color: #0F172A;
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

    .tw-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 16px;
        border-bottom: 1px solid #E2E8F0;
        gap: 12px;
        flex-wrap: wrap;
    }

    .tw-title {
        font-size: 14px;
        font-weight: 700;
        color: #0F172A;
    }

    .tw-search {
        position: relative;
    }

    .tw-search i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 13px;
    }

    .tw-search input {
        padding: 8px 12px 8px 34px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        min-width: 260px;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
        min-width: 1200px;
    }

    .payment-table th {
        padding: 12px 14px;
        text-align: left;
        background: #F8FAFC;
        font-weight: 600;
        color: #64748B;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }

    .payment-table td {
        padding: 11px 14px;
        color: #334155;
        border-bottom: 1px solid #F1F5F9;
        vertical-align: middle;
        white-space: nowrap;
    }

    .patient-profile {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .patient-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
    }

    .pt-sub {
        font-size: 11px;
        color: #94A3B8;
        display: block;
    }

    .badge-status {
        display: inline-flex;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 600;
    }

    .badge-status.lunas {
        background: #DCFCE7;
        color: #15803D;
    }

    .badge-status.menunggu {
        background: #FEF3C7;
        color: #B45309;
    }

    .badge-status.ditolak {
        background: #FEE2E2;
        color: #B91C1C;
    }

    .btn-action-view {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #E2E8F0;
        color: #0061FF;
        background: #fff;
        text-decoration: none;
    }

    .pagination-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 16px;
        background: #fff;
        border-top: 1px solid #E2E8F0;
        font-size: 12px;
        color: #64748B;
    }
</style>
@endpush

@section('content')
<div class="report-container">

    {{-- PAGE HEADER --}}
    <div class="page-header">
        <div class="page-header-left">
            <h2>Laporan Pembayaran</h2>
            <p>Laporan data pembayaran pasien berdasarkan periode, metode pembayaran, dan status pembayaran.</p>
        </div>
    </div>

    {{-- FILTERS TOOLBAR --}}
    <form method="GET" id="filterForm">
        <div class="toolbar">
            <div class="filter-input-group">
                <i class="fa-solid fa-calendar-days"></i>
                <input type="text" class="filter-date-input" id="filterPeriode" readonly
                    value="{{ \Carbon\Carbon::parse($mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($akhir)->format('d/m/Y') }}">
                <input type="hidden" name="tanggal_mulai" id="tanggalMulaiInput" value="{{ $mulai }}">
                <input type="hidden" name="tanggal_akhir" id="tanggalAkhirInput" value="{{ $akhir }}">
            </div>

            <select class="toolbar-select" name="dokter_id" onchange="document.getElementById('filterForm').submit()">
                <option value="">Semua Dokter</option>
                @foreach($dokterList as $doc)
                <option value="{{ $doc->id }}" {{ request('dokter_id') == $doc->id ? 'selected' : '' }}>
                    dr. {{ $doc->nama_lengkap }}
                </option>
                @endforeach
            </select>

            <select class="toolbar-select" name="status" onchange="document.getElementById('filterForm').submit()">
                <option value="semua">Semua Status Pembayaran</option>
                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Tertunda</option>
                <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Gagal</option>
            </select>

            <select class="toolbar-select" name="metode" onchange="document.getElementById('filterForm').submit()">
                <option value="semua">Semua Metode Pembayaran</option>
                <option value="tunai" {{ request('metode') == 'tunai' ? 'selected' : '' }}>Tunai</option>
                <option value="transfer" {{ request('metode') == 'transfer' ? 'selected' : '' }}>Transfer Bank</option>
                <option value="kartu_debit" {{ request('metode') == 'kartu_debit' ? 'selected' : '' }}>Kartu Debit/Kredit</option>
                <option value="e_wallet" {{ request('metode') == 'e_wallet' ? 'selected' : '' }}>E-Wallet</option>
            </select>

            <button type="submit" class="btn-filter">
                <i class="fa-solid fa-filter"></i> Filter
            </button>

            <div class="toolbar-right">
                <button type="button" class="btn-export"><i class="fa-solid fa-download"></i> Export</button>
            </div>
        </div>
    </form>

    {{-- METRIC CARDS --}}
    <div class="stat-grid">
        <div class="stat-card">
            <div class="sc-icon blue"><i class="fa-solid fa-sack-dollar"></i></div>
            <div>
                <span class="sc-label">Total Pendapatan</span>
                <span class="sc-value">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                <span class="sc-sub">Semua pembayaran</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon green"><i class="fa-solid fa-circle-check"></i></div>
            <div>
                <span class="sc-label">Pembayaran Lunas</span>
                <span class="sc-value">Rp {{ number_format($pembayaranLunas, 0, ',', '.') }}</span>
                <span class="sc-sub"><span class="sc-trend-up">{{ $persenLunas }}%</span> dari total</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon orange"><i class="fa-regular fa-clock"></i></div>
            <div>
                <span class="sc-label">Pembayaran Tertunda</span>
                <span class="sc-value">Rp {{ number_format($pembayaranTertunda, 0, ',', '.') }}</span>
                <span class="sc-sub">{{ $persenTertunda }}% dari total</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
            <div>
                <span class="sc-label">Pembayaran Gagal</span>
                <span class="sc-value">Rp {{ number_format($pembayaranGagal, 0, ',', '.') }}</span>
                <span class="sc-sub">{{ $persenGagal }}% dari total</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="sc-icon teal"><i class="fa-solid fa-file-invoice"></i></div>
            <div>
                <span class="sc-label">Total Transaksi</span>
                <span class="sc-value">{{ number_format($totalTransaksi, 0, ',', '.') }}</span>
                <span class="sc-sub">Semua transaksi</span>
            </div>
        </div>
    </div>

    {{-- CHARTS GRID --}}
    <div class="charts-grid">
        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Trend Pendapatan</span>
                <select class="chart-period-select">
                    <option>Harian</option>
                    <option>Mingguan</option>
                    <option>Bulanan</option>
                </select>
            </div>
            <div style="height: 240px; position: relative;">
                <canvas id="trendPendapatanChart"
                    data-labels="{{ json_encode($chartLabels) }}"
                    data-values="{{ json_encode($chartValues) }}"></canvas>
            </div>
        </div>

        <div class="chart-box">
            <div class="chart-header">
                <span class="chart-title">Distribusi Pembayaran Berdasarkan Metode</span>
            </div>
            <div class="donut-container">
                <div class="donut-canvas-wrap">
                    <canvas id="metodeDonutChart"
                        data-labels="{{ json_encode($distribusiMetode->pluck('metode_pembayaran')) }}"
                        data-values="{{ json_encode($distribusiMetode->pluck('total')) }}"></canvas>
                </div>
                <div class="donut-legend-wrap" id="donutLegend">
                    @php
                    $metodeColors = ['tunai' => '#0061FF', 'transfer' => '#10B981', 'kartu_debit' => '#F59E0B', 'e_wallet' => '#8B5CF6'];
                    $metodeLabels = ['tunai' => 'Tunai', 'transfer' => 'Transfer Bank', 'kartu_debit' => 'Kartu Debit/Kredit', 'e_wallet' => 'E-Wallet'];
                    @endphp
                    @forelse($distribusiMetode as $item)
                    @php $persen = $totalPendapatan > 0 ? round(($item->total / $totalPendapatan) * 100, 1) : 0; @endphp
                    <div class="legend-item">
                        <span class="li-left">
                            <span class="legend-dot" style="background:{{ $metodeColors[$item->metode_pembayaran] ?? '#94A3B8' }}"></span>
                            {{ $metodeLabels[$item->metode_pembayaran] ?? ucfirst($item->metode_pembayaran) }}
                        </span>
                        <strong>Rp {{ number_format($item->total, 0, ',', '.') }} ({{ $persen }}%)</strong>
                    </div>
                    @empty
                    <div class="legend-item"><span class="li-left">Belum ada data</span></div>
                    @endforelse
                    <div class="legend-total">
                        <span>Total</span>
                        <strong>Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- DATA TABLE PEMBAYARAN --}}
    <div class="table-wrap">
        <div class="tw-header">
            <span class="tw-title">Data Pembayaran</span>
            <form method="GET" class="tw-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari pasien, no. transaksi, atau dokter..." value="{{ request('search') }}">
            </form>
        </div>

        <table class="payment-table">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>No. Transaksi</th>
                    <th>Tanggal</th>
                    <th>Pasien</th>
                    <th>Dokter</th>
                    <th>Jenis Layanan</th>
                    <th>Total Tagihan</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Dibayar Pada</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayarans as $idx => $p)
                @php
                $metodeLabel = ['tunai' => 'Tunai', 'transfer' => 'Transfer Bank', 'kartu_debit' => 'Kartu Debit/Kredit', 'e_wallet' => 'E-Wallet'][$p->metode_pembayaran] ?? ucfirst($p->metode_pembayaran ?? '-');
                $statusLabel = ['lunas' => 'Lunas', 'menunggu' => 'Tertunda', 'ditolak' => 'Gagal'][$p->status_pembayaran] ?? ucfirst($p->status_pembayaran);
                $statusClass = $p->status_pembayaran ?? 'menunggu';
                @endphp
                <tr>
                    <td>{{ ($pembayarans->currentPage() - 1) * $pembayarans->perPage() + $idx + 1 }}</td>
                    <td style="font-weight:600; color:#0061FF;">{{ $p->no_invoice }}</td>
                    <td>
                        {{ \Carbon\Carbon::parse($p->tanggal_daftar)->translatedFormat('d M Y') }}
                        <span class="pt-sub">{{ \Carbon\Carbon::parse($p->updated_at)->format('H:i') }}</span>
                    </td>
                    <td>
                        <div class="patient-profile">
                            <img class="patient-avatar" src="https://ui-avatars.com/api/?name={{ urlencode($p->pasien->nama_lengkap ?? '-') }}&background=DBEAFE&color=1D4ED8" alt="">
                            <div>
                                <span style="font-weight:600; color:#0F172A;">{{ $p->pasien->nama_lengkap ?? '-' }}</span>
                            </div>
                        </div>
                    </td>
                    <td><strong>dr. {{ $p->dokter->nama_lengkap ?? '-' }}</strong></td>
                    <td>{{ $p->dokter->spesialisasi ?? '-' }}</td>
                    <td style="font-weight:600;">Rp {{ number_format($p->biaya ?? 0, 0, ',', '.') }}</td>
                    <td>{{ $metodeLabel }}</td>
                    <td><span class="badge-status {{ $statusClass }}">{{ $statusLabel }}</span></td>
                    <td>
                        @if($p->status_pembayaran == 'lunas')
                        {{ \Carbon\Carbon::parse($p->updated_at)->translatedFormat('d M Y') }}
                        <span class="pt-sub">{{ \Carbon\Carbon::parse($p->updated_at)->format('H:i') }}</span>
                        @else
                        -
                        @endif
                    </td>
                    <td align="center">
                        <a href="{{ route('admin.pembayaran.show', $p->id) }}" class="btn-action-view" title="Lihat Detail">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="11" style="text-align:center; padding:40px; color:#94A3B8;">Tidak ada data pembayaran.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination-bar">
            <span>Menampilkan {{ $pembayarans->firstItem() ?? 0 }} - {{ $pembayarans->lastItem() ?? 0 }} dari {{ $pembayarans->total() }} data</span>
            <div>{{ $pembayarans->appends(request()->query())->links() }}</div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {

        // ── LINE CHART: Trend Pendapatan ──
        const lineCanvas = document.getElementById('trendPendapatanChart');
        if (lineCanvas) {
            const labels = JSON.parse(lineCanvas.dataset.labels || '[]');
            const values = JSON.parse(lineCanvas.dataset.values || '[]').map(Number);

            new Chart(lineCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: values,
                        borderColor: '#0061FF',
                        backgroundColor: 'rgba(0, 97, 255, 0.1)',
                        fill: true,
                        tension: 0.3,
                        pointBackgroundColor: '#0061FF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'start'
                        }
                    },
                    scales: {
                        y: {
                            ticks: {
                                callback: function(val) {
                                    return (val / 1000000).toFixed(0) + ' jt';
                                }
                            }
                        }
                    }
                }
            });
        }

        // ── DONUT CHART: Distribusi Metode Pembayaran ──
        const donutCanvas = document.getElementById('metodeDonutChart');
        if (donutCanvas) {
            const rawLabels = JSON.parse(donutCanvas.dataset.labels || '[]');
            let donutData = JSON.parse(donutCanvas.dataset.values || '[]').map(Number);

            const labelMap = {
                tunai: 'Tunai',
                transfer: 'Transfer Bank',
                kartu_debit: 'Kartu Debit/Kredit',
                e_wallet: 'E-Wallet'
            };
            const colorMap = {
                tunai: '#0061FF',
                transfer: '#10B981',
                kartu_debit: '#F59E0B',
                e_wallet: '#8B5CF6'
            };

            let donutLabels = rawLabels.map(l => labelMap[l] || l);
            let donutColors = rawLabels.map(l => colorMap[l] || '#94A3B8');

            if (donutData.length === 0 || donutData.reduce((a, b) => a + b, 0) === 0) {
                donutLabels = ['Belum Ada Data'];
                donutColors = ['#E2E8F0'];
                donutData = [1];
            }

            new Chart(donutCanvas.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: donutLabels,
                    datasets: [{
                        data: donutData,
                        backgroundColor: donutColors,
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    plugins: {
                        legend: {
                            display: false
                        }
                    }
                }
            });
        }

        // ── FLATPICKR-STYLE SIMPLE DATE RANGE (fallback native) ──
        const periodeInput = document.getElementById('filterPeriode');
        if (periodeInput) {
            periodeInput.addEventListener('click', function() {
                // Ganti dengan library date-range-picker pilihanmu (flatpickr/daterangepicker)
                // jika ingin kalender interaktif. Untuk sekarang input bersifat read-only
                // dan nilainya diambil dari query string tanggal_mulai / tanggal_akhir.
                alert('Hubungkan input ini dengan date-range-picker (misal flatpickr) sesuai kebutuhanmu.');
            });
        }
    });
</script>
@endpush
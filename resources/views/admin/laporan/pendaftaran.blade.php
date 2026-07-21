@extends('layouts.admin')

@section('title', 'Laporan Pendaftaran')
@section('page-title', 'Laporan Pendaftaran')

@push('styles')
<style>
  .lp-page {
    display: flex;
    flex-direction: column;
    gap: 18px;
  }

  /* ── FILTER BAR ── */
  .lp-filter {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 12px 14px;
  }

  .lp-date-box {
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    padding: 8px 12px;
    background: #fff;
  }

  .lp-date-box i {
    color: #94A3B8;
    font-size: 13px;
  }

  .lp-date-box input[type=date] {
    border: none;
    outline: none;
    font-size: 13px;
    color: #334155;
    font-family: inherit;
  }

  .lp-select {
    padding: 9px 30px 9px 12px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    font-size: 13px;
    color: #475569;
    background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%2394A3B8' stroke-width='2'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E") no-repeat right 10px center;
    appearance: none;
    cursor: pointer;
    min-width: 150px;
  }

  .lp-btn-filter {
    display: flex;
    align-items: center;
    gap: 7px;
    background: #2563EB;
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 9px 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
  }

  .lp-btn-filter:hover {
    background: #1D4ED8;
  }

  .lp-btn-export {
    display: flex;
    align-items: center;
    gap: 7px;
    background: #fff;
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    padding: 9px 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    margin-left: auto;
  }

  .lp-btn-export:hover {
    background: #F8FAFC;
  }

  /* ── STAT CARDS ── */
  .lp-stats {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 14px;
  }

  .lp-stat-card {
    background: #fff;
    border-radius: 14px;
    padding: 14px 12px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .lp-stat-icon {
    width: 42px;
    height: 42px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
  }

  .lp-stat-icon.blue {
    background: #DBEAFE;
    color: #2563EB;
  }

  .lp-stat-icon.green {
    background: #DCFCE7;
    color: #16A34A;
  }

  .lp-stat-icon.orange {
    background: #FEF3C7;
    color: #D97706;
  }

  .lp-stat-icon.purple {
    background: #EDE9FE;
    color: #7C3AED;
  }

  .lp-stat-icon.teal {
    background: #CCFBF1;
    color: #0D9488;
  }

  .lp-stat-label {
    font-size: 11.5px;
    color: #64748B;
    font-weight: 500;
    white-space: nowrap;
  }

  .lp-stat-value {
    font-size: 21px;
    font-weight: 700;
    color: #0F172A;
    line-height: 1.15;
  }

  .lp-stat-sub {
    font-size: 10.5px;
    color: #16A34A;
    font-weight: 600;
    white-space: nowrap;
  }

  .lp-stat-sub.muted {
    color: #94A3B8;
    font-weight: 500;
  }

  @media (max-width:900px) {
    .lp-stats {
      grid-template-columns: repeat(3, minmax(0, 1fr));
    }
  }

  @media (max-width:600px) {
    .lp-stats {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  /* ── CHART ROW ── */
  .lp-chart-row {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 16px;
    align-items: stretch;
  }

  @media (max-width:1100px) {
    .lp-chart-row {
      grid-template-columns: 1fr;
    }
  }

  .lp-chart-card {
    background: #fff;
    border-radius: 14px;
    padding: 18px 20px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
  }

  .lp-line-canvas-wrap {
    position: relative;
    width: 100%;
    height: 235px;
  }

  .lp-line-canvas-wrap canvas,
  .lp-donut-canvas-wrap canvas {
    width: 100% !important;
    height: 100% !important;
  }

  .lp-chart-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 14px;
  }

  .lp-chart-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
  }

  .lp-legend {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 10px;
  }

  .lp-legend span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    color: #475569;
  }

  .lp-legend i {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    display: inline-block;
  }

  .lp-donut-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
  }

  .lp-donut-canvas-wrap {
    position: relative;
    width: 190px;
    height: 190px;
  }

  .lp-donut-list {
    width: 100%;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }

  .lp-donut-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
  }

  .lp-donut-item .dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    display: inline-block;
    margin-right: 8px;
  }

  .lp-donut-item .lbl {
    display: flex;
    align-items: center;
    color: #334155;
  }

  .lp-donut-item .val {
    font-weight: 700;
    color: #0F172A;
  }

  .lp-donut-total {
    display: flex;
    justify-content: space-between;
    width: 100%;
    padding-top: 10px;
    border-top: 1px solid #F1F5F9;
    font-size: 13.5px;
  }

  .lp-donut-total strong {
    color: #0F172A;
    font-size: 16px;
  }

  /* ── TABEL ── */
  .lp-table-card {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    overflow: hidden;
  }

  .lp-table-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 20px 14px;
    flex-wrap: wrap;
    gap: 10px;
  }

  .lp-table-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
  }

  .lp-search-wrap {
    position: relative;
  }

  .lp-search-wrap input {
    padding: 9px 12px 9px 34px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    font-size: 13px;
    min-width: 260px;
    outline: none;
  }

  .lp-search-wrap i {
    position: absolute;
    left: 12px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 12px;
  }

  .lp-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .lp-table thead th {
    background: #F8FAFC;
    text-align: left;
    padding: 10px 14px;
    font-size: 11px;
    color: #64748B;
    text-transform: uppercase;
    letter-spacing: .3px;
    white-space: nowrap;
    border-bottom: 1px solid #F1F5F9;
  }

  .lp-table tbody td {
    padding: 11px 14px;
    border-bottom: 1px solid #F8FAFC;
    color: #334155;
    vertical-align: middle;
  }

  .lp-table tbody tr:hover td {
    background: #FAFBFF;
  }

  .lp-avatar {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #DBEAFE, #EDE9FE);
    color: #2563EB;
    font-size: 11px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .lp-person {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .lp-person-name {
    font-weight: 600;
    color: #0F172A;
    font-size: 13px;
  }

  .lp-person-sub {
    font-size: 11.5px;
    color: #94A3B8;
  }

  .lp-badge {
    display: inline-block;
    padding: 3px 11px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
  }

  .lp-badge.selesai {
    background: #DCFCE7;
    color: #16A34A;
  }

  .lp-badge.proses {
    background: #FEF3C7;
    color: #D97706;
  }

  .lp-badge.dibatalkan {
    background: #FEE2E2;
    color: #DC2626;
  }

  .lp-btn-eye {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #EFF6FF;
    color: #2563EB;
    text-decoration: none;
    font-size: 12px;
    border: none;
    cursor: pointer;
  }

  .lp-btn-eye:hover {
    background: #DBEAFE;
  }

  .lp-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 20px;
    border-top: 1px solid #F1F5F9;
  }

  .lp-pagination-info {
    font-size: 13px;
    color: #64748B;
  }
</style>
@endpush

@section('content')
<div class="lp-page">

  {{-- PAGE HEADER --}}
  <div class="page-header">
    <div>
      <h2 class="page-title">Laporan Pendaftaran</h2>
      <p class="page-sub">Laporan data pendaftaran pasien pada klinik berdasarkan periode, dokter, dan status pendaftaran.</p>
    </div>
  </div>

  {{-- FILTER BAR --}}
  <form method="GET" action="{{ route('admin.laporan.pendaftaran') }}" class="lp-filter">
    <div class="lp-date-box">
      <i class="fa-regular fa-calendar"></i>
      <input type="date" name="tanggal_mulai" value="{{ $mulai }}">
      <span style="color:#CBD5E1;">-</span>
      <input type="date" name="tanggal_akhir" value="{{ $akhir }}">
    </div>

    <select name="dokter_id" class="lp-select">
      <option value="">Semua Dokter</option>
      @foreach($dokterList as $d)
      <option value="{{ $d->id }}" {{ request('dokter_id') == $d->id ? 'selected' : '' }}>
        dr. {{ $d->nama_lengkap }}
      </option>
      @endforeach
    </select>

    <select name="layanan" class="lp-select">
      <option value="">Semua Layanan</option>
      @foreach($layananList as $l)
      <option value="{{ $l }}" {{ request('layanan') === $l ? 'selected' : '' }}>{{ $l }}</option>
      @endforeach
    </select>

    <select name="status" class="lp-select">
      <option value="">Semua Status</option>
      <option value="selesai" {{ request('status') === 'selesai'    ? 'selected' : '' }}>Selesai</option>
      <option value="proses" {{ request('status') === 'proses'     ? 'selected' : '' }}>Dalam Proses</option>
      <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
    </select>

    <button type="submit" class="lp-btn-filter"><i class="fa-solid fa-filter"></i> Filter</button>

    <a href="{{ route('admin.laporan.pendaftaran.export', request()->all()) }}" target="_blank" class="lp-btn-export">
      <i class="fa-solid fa-download"></i> Export PDF
    </a>
  </form>

  {{-- STAT CARDS --}}
  <div class="lp-stats">
    <div class="lp-stat-card">
      <div class="lp-stat-icon blue"><i class="fa-solid fa-calendar-check"></i></div>
      <div>
        <div class="lp-stat-label">Total Pendaftaran</div>
        <div class="lp-stat-value">{{ number_format($totalPendaftaran) }}</div>
        <div class="lp-stat-sub muted">Semua pendaftaran</div>
      </div>
    </div>
    <div class="lp-stat-card">
      <div class="lp-stat-icon green"><i class="fa-solid fa-circle-check"></i></div>
      <div>
        <div class="lp-stat-label">Pendaftaran Selesai</div>
        <div class="lp-stat-value">{{ number_format($selesai) }}</div>
        <div class="lp-stat-sub">{{ $pctSelesai }}% dari total</div>
      </div>
    </div>
    <div class="lp-stat-card">
      <div class="lp-stat-icon orange"><i class="fa-solid fa-clock"></i></div>
      <div>
        <div class="lp-stat-label">Dalam Proses</div>
        <div class="lp-stat-value">{{ number_format($dalamProses) }}</div>
        <div class="lp-stat-sub muted">{{ $pctProses }}% dari total</div>
      </div>
    </div>
    <div class="lp-stat-card">
      <div class="lp-stat-icon purple"><i class="fa-solid fa-circle-xmark"></i></div>
      <div>
        <div class="lp-stat-label">Dibatalkan</div>
        <div class="lp-stat-value">{{ number_format($dibatalkan) }}</div>
        <div class="lp-stat-sub muted">{{ $pctDibatalkan }}% dari total</div>
      </div>
    </div>
    <div class="lp-stat-card">
      <div class="lp-stat-icon teal"><i class="fa-solid fa-users"></i></div>
      <div>
        <div class="lp-stat-label">Rata-rata Pendaftaran</div>
        <div class="lp-stat-value">{{ number_format($rataRataHari) }}</div>
        <div class="lp-stat-sub muted">Pendaftaran</div>
      </div>
    </div>
  </div>

  {{-- CHART ROW --}}
  <div class="lp-chart-row">
    <div class="lp-chart-card">
      <div class="lp-chart-header">
        <span class="lp-chart-title">Tren Pendaftaran</span>
      </div>
      <div class="lp-legend">
        <span><i style="background:#3B82F6;"></i> Total Pendaftaran</span>
        <span><i style="background:#22C55E;"></i> Selesai</span>
        <span><i style="background:#F59E0B;"></i> Dalam Proses</span>
        <span><i style="background:#EF4444;"></i> Dibatalkan</span>
      </div>
      <div class="lp-line-canvas-wrap"><canvas id="trenChart"></canvas></div>
    </div>

    <div class="lp-chart-card lp-donut-wrap">
      <span class="lp-chart-title" style="align-self:flex-start;">Distribusi Berdasarkan Status</span>
      <div class="lp-donut-canvas-wrap">
        <canvas id="donutChart"></canvas>
      </div>
      <div class="lp-donut-list">
        <div class="lp-donut-item">
          <span class="lbl"><span class="dot" style="background:#3B82F6;"></span>Selesai</span>
          <span class="val">{{ number_format($selesai) }} ({{ $pctSelesai }}%)</span>
        </div>
        <div class="lp-donut-item">
          <span class="lbl"><span class="dot" style="background:#F59E0B;"></span>Dalam Proses</span>
          <span class="val">{{ number_format($dalamProses) }} ({{ $pctProses }}%)</span>
        </div>
        <div class="lp-donut-item">
          <span class="lbl"><span class="dot" style="background:#EF4444;"></span>Dibatalkan</span>
          <span class="val">{{ number_format($dibatalkan) }} ({{ $pctDibatalkan }}%)</span>
        </div>
        <div class="lp-donut-total">
          <span>Total</span>
          <strong>{{ number_format($totalPendaftaran) }}</strong>
        </div>
      </div>
    </div>
  </div>

  {{-- TABEL DATA PENDAFTARAN --}}
  <div class="lp-table-card">
    <div class="lp-table-header">
      <span class="lp-table-title">Data Pendaftaran</span>
      <form method="GET" action="{{ route('admin.laporan.pendaftaran') }}" style="display:flex; gap:8px;">
        @foreach(request()->except('search') as $key => $val)
        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
        @endforeach
        <div class="lp-search-wrap">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama pasien, dokter, layanan...">
        </div>
      </form>
    </div>

    <div style="overflow-x:auto;">
      <table class="lp-table">
        <thead>
          <tr>
            <th>No.</th>
            <th>No. Pendaftaran</th>
            <th>Pasien</th>
            <th>Dokter</th>
            <th>Layanan</th>
            <th>Tanggal Daftar</th>
            <th>Waktu</th>
            <th>Status</th>
            <th>Metode</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pendaftarans as $i => $p)
          @php
          $badgeClass = match($p->status_pendaftaran) {
          'selesai' => 'selesai',
          'menunggu','diperiksa' => 'proses',
          'dibatalkan' => 'dibatalkan',
          default => 'proses',
          };
          $statusText = match($p->status_pendaftaran) {
          'selesai' => 'Selesai',
          'menunggu','diperiksa' => 'Dalam Proses',
          'dibatalkan' => 'Dibatalkan',
          default => ucfirst($p->status_pendaftaran),
          };
          $usiaPasien = $p->pasien && $p->pasien->tanggal_lahir ? \Carbon\Carbon::parse($p->pasien->tanggal_lahir)->age : null;
          $jkPasien = $p->pasien->jenis_kelamin ?? null;
          @endphp
          <tr>
            <td>{{ $pendaftarans->firstItem() + $i }}</td>
            <td>{{ $p->no_pendaftaran }}</td>
            <td>
              <div class="lp-person">
                <div class="lp-avatar">{{ strtoupper(substr($p->pasien->nama_lengkap ?? 'PS', 0, 2)) }}</div>
                <div>
                  <div class="lp-person-name">{{ $p->pasien->nama_lengkap ?? '-' }}</div>
                  <div class="lp-person-sub">{{ $jkPasien }}{{ $usiaPasien ? ', '.$usiaPasien.' th' : '' }}</div>
                </div>
              </div>
            </td>
            <td>
              <div class="lp-person">
                @if($p->dokter?->punya_foto)
                  <img src="{{ $p->dokter->foto_profil_url }}" alt="dr. {{ $p->dokter->nama_lengkap }}" class="lp-avatar" style="object-fit:cover;">
                @else
                  <div class="lp-avatar">{{ strtoupper(substr($p->dokter->nama_lengkap ?? 'DK', 0, 2)) }}</div>
                @endif
                <div>
                  <div class="lp-person-name">dr. {{ $p->dokter->nama_lengkap ?? '-' }}</div>
                  <div class="lp-person-sub">{{ $p->dokter->spesialisasi ?? '-' }}</div>
                </div>
              </div>
            </td>
            <td>{{ $p->dokter->spesialisasi ?? '-' }}</td>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_daftar)->locale('id')->isoFormat('D MMM YYYY') }}</td>
            <td>{{ $p->jadwal->jam_mulai ?? '-' }}</td>
            <td><span class="lp-badge {{ $badgeClass }}">{{ $statusText }}</span></td>
            <td>Online</td>
            <td>
              <a href="{{ route('admin.pendaftaran.show', $p->id) }}" class="lp-btn-eye" title="Lihat Detail">
                <i class="fa-solid fa-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="10" style="text-align:center;color:#94A3B8;padding:32px;">Tidak ada data pendaftaran pada periode ini.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($pendaftarans->total() > 0)
    <div class="lp-pagination">
      <span class="lp-pagination-info">
        Menampilkan {{ $pendaftarans->firstItem() }} - {{ $pendaftarans->lastItem() }} dari {{ number_format($pendaftarans->total()) }} data
      </span>
      {{ $pendaftarans->onEachSide(1)->links() }}
    </div>
    @endif
  </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const lpLabels = @json($chartLabels);
    const lpTotal = @json($chartTotal);
    const lpSelesai = @json($chartSelesai);
    const lpProses = @json($chartProses);
    const lpBatal = @json($chartBatal);

    const trenCanvas = document.getElementById('trenChart');
    if (trenCanvas && window.Chart) {
      new Chart(trenCanvas.getContext('2d'), {
        type: 'line',
        data: {
          labels: lpLabels,
          datasets: [
            {
              label: 'Total Pendaftaran',
              data: lpTotal,
              borderColor: '#3B82F6',
              backgroundColor: 'rgba(59,130,246,0.08)',
              fill: true,
              tension: 0.35,
              pointRadius: 3
            },
            {
              label: 'Selesai',
              data: lpSelesai,
              borderColor: '#22C55E',
              backgroundColor: 'rgba(34,197,94,0.06)',
              tension: 0.35,
              pointRadius: 3
            },
            {
              label: 'Dalam Proses',
              data: lpProses,
              borderColor: '#F59E0B',
              backgroundColor: 'rgba(245,158,11,0.06)',
              tension: 0.35,
              pointRadius: 3
            },
            {
              label: 'Dibatalkan',
              data: lpBatal,
              borderColor: '#EF4444',
              backgroundColor: 'rgba(239,68,68,0.06)',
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
              ticks: { color: '#94A3B8', font: { size: 11 }, maxRotation: 0, autoSkip: true },
              grid: { display: false }
            }
          }
        }
      });
    }

    const donutCanvas = document.getElementById('donutChart');
    if (donutCanvas && window.Chart) {
      new Chart(donutCanvas.getContext('2d'), {
        type: 'doughnut',
        data: {
          labels: ['Selesai', 'Dalam Proses', 'Dibatalkan'],
          datasets: [{
            data: [@json($selesai), @json($dalamProses), @json($dibatalkan)],
            backgroundColor: ['#3B82F6', '#F59E0B', '#EF4444'],
            borderWidth: 2,
            borderColor: '#fff',
            hoverOffset: 4
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          cutout: '68%',
          plugins: { legend: { display: false } }
        }
      });
    }
  });
</script>
@endpush
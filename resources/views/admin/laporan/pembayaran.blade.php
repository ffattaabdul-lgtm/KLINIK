@extends('layouts.admin')

@section('title', 'Laporan Pembayaran')
@section('page-title', 'Laporan Pembayaran')

@section('content')
<div class="page-header">
  <div>
    <h2 class="page-title">Laporan Pembayaran</h2>
    <p class="page-sub">Rekap pembayaran lunas per periode.</p>
  </div>
</div>

@include('admin.laporan.partials.filter', ['routeName' => 'admin.laporan.pembayaran'])

<div class="report-summary">
  @forelse($rekapMetode as $row)
  <div class="summary-card">
    <span>{{ ucfirst($row->metode_pembayaran) }}</span>
    <strong>{{ number_format($row->total) }}</strong>
  </div>
  @empty
  <div class="summary-card"><span>Total Pembayaran</span><strong>0</strong></div>
  @endforelse
</div>

<div class="report-card">
  <table class="report-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Invoice</th>
        <th>Pasien</th>
        <th>Dokter</th>
        <th>Metode</th>
        <th>Tanggal Verifikasi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pembayarans as $i => $pembayaran)
      <tr>
        <td>{{ $pembayarans->firstItem() + $i }}</td>
        <td>{{ $pembayaran->no_invoice }}</td>
        <td>{{ $pembayaran->pasien->nama_lengkap ?? '-' }}</td>
        <td>dr. {{ $pembayaran->dokter->nama_lengkap ?? '-' }}</td>
        <td>{{ ucfirst($pembayaran->metode_pembayaran) }}</td>
        <td>{{ \Carbon\Carbon::parse($pembayaran->updated_at)->isoFormat('D MMM YYYY') }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="empty-row">Tidak ada pembayaran lunas pada periode ini.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
  <div class="report-pagination">{{ $pembayarans->links() }}</div>
</div>
@endsection

@push('styles')
@include('admin.laporan.partials.styles')
@endpush
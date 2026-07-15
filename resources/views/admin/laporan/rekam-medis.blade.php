@extends('layouts.admin')

@section('title', 'Laporan Rekam Medis')
@section('page-title', 'Laporan Rekam Medis')

@section('content')
<div class="page-header">
  <div>
    <h2 class="page-title">Laporan Rekam Medis</h2>
    <p class="page-sub">Rekap pemeriksaan pasien per periode.</p>
  </div>
</div>

@include('admin.laporan.partials.filter', ['routeName' => 'admin.laporan.rekam-medis'])

<div class="report-card">
  <table class="report-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Pasien</th>
        <th>Dokter</th>
        <th>Diagnosa</th>
        <th>Tindakan</th>
      </tr>
    </thead>
    <tbody>
      @forelse($rekamMedis as $i => $rekam)
      <tr>
        <td>{{ $rekamMedis->firstItem() + $i }}</td>
        <td>{{ \Carbon\Carbon::parse($rekam->tanggal_periksa)->isoFormat('D MMM YYYY') }}</td>
        <td>{{ $rekam->pasien->nama_lengkap ?? '-' }}</td>
        <td>dr. {{ $rekam->dokter->nama_lengkap ?? '-' }}</td>
        <td>{{ $rekam->diagnosa ?? '-' }}</td>
        <td>{{ $rekam->tindakan ?? '-' }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="empty-row">Tidak ada rekam medis pada periode ini.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
  <div class="report-pagination">{{ $rekamMedis->links() }}</div>
</div>
@endsection

@push('styles')
@include('admin.laporan.partials.styles')
@endpush
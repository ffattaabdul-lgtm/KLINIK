@extends('layouts.admin')

@section('title', 'Laporan Pasien')
@section('page-title', 'Laporan Pasien')

@section('content')
<div class="page-header">
  <div>
    <h2 class="page-title">Laporan Pasien</h2>
    <p class="page-sub">Data pasien berdasarkan bulan dan tahun pendaftaran.</p>
  </div>
</div>

@include('admin.laporan.partials.filter', ['routeName' => 'admin.laporan.pasien'])

<div class="report-card">
  <table class="report-table">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Email</th>
        <th>NIK</th>
        <th>No. HP</th>
        <th>Tanggal Daftar</th>
      </tr>
    </thead>
    <tbody>
      @forelse($pasiens as $i => $pasien)
      <tr>
        <td>{{ $pasiens->firstItem() + $i }}</td>
        <td>{{ $pasien->nama_lengkap }}</td>
        <td>{{ $pasien->user->email ?? '-' }}</td>
        <td>{{ $pasien->nik }}</td>
        <td>{{ $pasien->no_hp }}</td>
        <td>{{ \Carbon\Carbon::parse($pasien->created_at)->isoFormat('D MMM YYYY') }}</td>
      </tr>
      @empty
      <tr>
        <td colspan="6" class="empty-row">Tidak ada data pasien pada periode ini.</td>
      </tr>
      @endforelse
    </tbody>
  </table>
  <div class="report-pagination">{{ $pasiens->links() }}</div>
</div>
@endsection

@push('styles')
@include('admin.laporan.partials.styles')
@endpush
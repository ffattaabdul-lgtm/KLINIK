{{-- ============================================================
     resources/views/dokter/pasien/index.blade.php
     ============================================================ --}}
@extends('layouts.dokter')

@section('title', 'Pasien')
@section('page-title', 'Pasien')

@push('styles')
<style>
  .pasien-page {
    display: flex;
    flex-direction: column;
    gap: 24px;
  }

  .pasien-page .page-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 16px;
  }

  .pasien-page .page-header h2 {
    font-size: 22px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 4px;
  }

  .pasien-page .page-header p {
    font-size: 14px;
    color: #64748B;
    margin: 0;
  }

  .pasien-page .btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #2563EB;
    color: #fff;
    border: none;
    padding: 10px 18px;
    border-radius: 10px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background .15s ease;
  }

  .pasien-page .btn-primary:hover {
    background: #1D4ED8;
  }

  .pasien-page .card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
  }

  /* ── Toolbar / filter ── */
  .pasien-page .toolbar {
    padding: 16px;
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
  }

  .pasien-page .toolbar input[type="text"],
  .pasien-page .toolbar select {
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 10px 14px;
    font-size: 14px;
    color: #334155;
    background: #F8FAFC;
  }

  .pasien-page .toolbar .search-box {
    flex: 1;
    min-width: 220px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 0 14px;
    background: #F8FAFC;
  }

  .pasien-page .toolbar .search-box i {
    color: #94A3B8;
  }

  .pasien-page .toolbar .search-box input {
    border: none;
    background: transparent;
    padding: 10px 0;
    flex: 1;
  }

  .pasien-page .toolbar .search-box input:focus {
    outline: none;
  }

  /* ── Layout 2 kolom ── */
  .pasien-page {
    min-width: 0;
    max-width: 100%;
    overflow-x: hidden;
  }

  .pasien-page .pasien-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 300px;
    gap: 20px;
    align-items: start;
    min-width: 0;
    max-width: 100%;
  }

  .pasien-page .pasien-main {
    min-width: 0;
  }

  .pasien-page .pasien-aside {
    min-width: 0;
  }

  @media (max-width:1100px) {
    .pasien-page .pasien-layout {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  /* ── Tabel ── */
  .pasien-page table {
    width: 100%;
    border-collapse: collapse;
    font-size: 14px;
  }

  .pasien-page thead th {
    text-align: left;
    padding: 12px 16px;
    color: #64748B;
    font-weight: 600;
    font-size: 12.5px;
    text-transform: uppercase;
    letter-spacing: .03em;
    border-bottom: 1px solid #E2E8F0;
    background: #F8FAFC;
  }

  .pasien-page tbody td {
    padding: 14px 16px;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: middle;
    color: #334155;
  }

  .pasien-page tbody tr:last-child td {
    border-bottom: none;
  }

  .pasien-page tbody tr:hover {
    background: #F8FAFC;
  }

  .pasien-page .pasien-cell {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .pasien-page .avatar-initial {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: #DBEAFE;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 13px;
    flex-shrink: 0;
  }

  .pasien-page .pasien-nama {
    font-weight: 600;
    color: #0F172A;
  }

  .pasien-page .pasien-email {
    font-size: 12.5px;
    color: #94A3B8;
  }

  .pasien-page .badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 12.5px;
    font-weight: 600;
  }

  .pasien-page .badge.gender-l {
    background: #DBEAFE;
    color: #1D4ED8;
  }

  .pasien-page .badge.gender-p {
    background: #FCE7F3;
    color: #DB2777;
  }

  .pasien-page .badge.status-menunggu {
    background: #FEF3C7;
    color: #B45309;
  }

  .pasien-page .badge.status-diperiksa {
    background: #DBEAFE;
    color: #1D4ED8;
  }

  .pasien-page .badge.status-selesai {
    background: #DCFCE7;
    color: #15803D;
  }

  .pasien-page .aksi-btn {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid #E2E8F0;
    background: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #2563EB;
    text-decoration: none;
    transition: background .15s ease;
  }

  .pasien-page .aksi-btn:hover {
    background: #EFF6FF;
  }

  .pasien-page .table-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    font-size: 13.5px;
    color: #64748B;
    flex-wrap: wrap;
    gap: 10px;
  }

  .pasien-page .table-footer .pagination {
    display: flex;
    gap: 6px;
  }

  .pasien-page .empty-state {
    text-align: center;
    padding: 48px 16px;
    color: #94A3B8;
  }

  .pasien-page .empty-state i {
    font-size: 32px;
    margin-bottom: 10px;
    display: block;
    color: #CBD5E1;
  }

  /* ── Aside kanan ── */
  .pasien-page .pasien-aside {
    display: flex;
    flex-direction: column;
    gap: 20px;
  }

  .pasien-page .aside-title {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    padding: 16px 16px 4px;
  }

  .pasien-page .ringkasan-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
  }

  .pasien-page .ringkasan-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
  }

  .pasien-page .ringkasan-icon.blue {
    background: #DBEAFE;
    color: #2563EB;
  }

  .pasien-page .ringkasan-icon.amber {
    background: #FEF3C7;
    color: #B45309;
  }

  .pasien-page .ringkasan-icon.green {
    background: #DCFCE7;
    color: #15803D;
  }

  .pasien-page .ringkasan-label {
    font-size: 12.5px;
    color: #64748B;
  }

  .pasien-page .ringkasan-value {
    font-size: 18px;
    font-weight: 700;
    color: #0F172A;
  }

  .pasien-page .ringkasan-item+.ringkasan-item {
    border-top: 1px solid #F1F5F9;
  }

  .pasien-page .ringkasan-item:last-child {
    padding-bottom: 16px;
  }

  .pasien-page .info-box {
    padding: 16px;
    display: flex;
    gap: 10px;
  }

  .pasien-page .info-box i {
    color: #2563EB;
    margin-top: 2px;
  }

  .pasien-page .info-box p {
    font-size: 13px;
    color: #64748B;
    line-height: 1.5;
    margin: 0;
  }
</style>
@endpush

@section('content')
<div class="pasien-page">

  <div class="page-header">
    <div>
      <h2>Data Pasien</h2>
      <p>Daftar pasien yang telah diverifikasi dan terjadwal untuk periksa dengan Anda.</p>
    </div>
  </div>

  <div class="pasien-layout">

    {{-- ══════════ KOLOM UTAMA ══════════ --}}
    <div class="pasien-main" style="display:flex; flex-direction:column; gap:20px;">

      {{-- Toolbar filter --}}
      <form method="GET" action="{{ route('dokter.pasien.index') }}" class="card toolbar">
        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Cari nama pasien atau no. HP...">
        </div>

        <select name="jenis_kelamin" onchange="this.form.submit()">
          <option value="semua" {{ request('jenis_kelamin','semua')=='semua' ? 'selected':'' }}>Semua Jenis Kelamin</option>
          <option value="L" {{ request('jenis_kelamin')=='L' ? 'selected':'' }}>Laki-laki</option>
          <option value="P" {{ request('jenis_kelamin')=='P' ? 'selected':'' }}>Perempuan</option>
        </select>

        <select name="status" onchange="this.form.submit()">
          <option value="semua" {{ request('status','semua')=='semua' ? 'selected':'' }}>Semua Status</option>
          <option value="menunggu" {{ request('status')=='menunggu' ? 'selected':'' }}>Menunggu Diperiksa</option>
          <option value="diperiksa" {{ request('status')=='diperiksa' ? 'selected':'' }}>Sedang Diperiksa</option>
          <option value="selesai" {{ request('status')=='selesai' ? 'selected':'' }}>Selesai</option>
        </select>

        <button type="submit" class="btn-primary" style="padding:10px 16px;">
          <i class="fa-solid fa-filter"></i> Terapkan
        </button>
      </form>

      {{-- Tabel --}}
      <div class="card">
        <div style="overflow-x:auto;">
          <table>
            <thead>
              <tr>
                <th>No</th>
                <th>Pasien</th>
                <th>Tgl Lahir</th>
                <th>Kelamin</th>
                <th>No. HP</th>
                <th>Jadwal Periksa</th>
                <th>Status</th>
                <th>Tgl Daftar</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody>
              @forelse($pasiens as $i => $item)
              @php
              $pasien = $item->pasien;
              $namaWords = preg_split('/\s+/', trim($pasien->nama_lengkap ?? 'P'));
              $inisial = strtoupper(substr($namaWords[0] ?? 'P',0,1).substr($namaWords[1] ?? '',0,1));
              @endphp
              <tr>
                <td>{{ $pasiens->firstItem() + $i }}</td>
                <td>
                  <div class="pasien-cell">
                    <div class="avatar-initial">{{ $inisial }}</div>
                    <div>
                      <div class="pasien-nama">{{ $pasien->nama_lengkap }}</div>
                      <div class="pasien-email">{{ $pasien->user->email ?? '-' }}</div>
                    </div>
                  </div>
                </td>
                <td>
                  {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d M Y') }}<br>
                  <span style="font-size:12px;color:#94A3B8;">{{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} Th</span>
                </td>
                <td>
                  @if($pasien->jenis_kelamin === 'L')
                  <span class="badge gender-l"><i class="fa-solid fa-mars"></i> Laki-laki</span>
                  @else
                  <span class="badge gender-p"><i class="fa-solid fa-venus"></i> Perempuan</span>
                  @endif
                </td>
                <td>{{ $pasien->no_hp }}</td>
                <td>
                  {{ optional($item->jadwal)->hari ?? '-' }}<br>
                  <span style="font-size:12px;color:#94A3B8;">
                    {{ \Carbon\Carbon::parse($item->tanggal_daftar)->translatedFormat('d M Y') }}
                  </span>
                </td>
                <td>
                  @php
                  $labelKlinis = match($item->status_pendaftaran) {
                      'menunggu'  => 'Menunggu Konfirmasi',
                      'diperiksa' => $item->sedang_dilayani_sekarang ? 'Sedang Diperiksa' : 'Menunggu Giliran',
                      'selesai'   => 'Selesai Diperiksa',
                      default     => $item->status_label,
                  };
                  $kelasKlinis = match($item->status_pendaftaran) {
                      'menunggu'  => 'menunggu',
                      'diperiksa' => $item->sedang_dilayani_sekarang ? 'diperiksa' : 'menunggu',
                      'selesai'   => 'selesai',
                      default     => $item->status_pendaftaran,
                  };
                  @endphp
                  <span class="badge status-{{ $kelasKlinis }}">
                    {{ $labelKlinis }}
                  </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($item->created_at)->translatedFormat('d M Y') }}</td>
                <td>
                  <a href="{{ route('dokter.pasien.show', $item->id) }}" class="aksi-btn" title="Lihat Detail">
                    <i class="fa-regular fa-eye"></i>
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="9">
                  <div class="empty-state">
                    <i class="fa-regular fa-folder-open"></i>
                    Belum ada pasien terverifikasi untuk Anda saat ini.
                  </div>
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($pasiens->total() > 0)
        <div class="table-footer">
          <span>Menampilkan {{ $pasiens->firstItem() }}–{{ $pasiens->lastItem() }} dari {{ $pasiens->total() }} data</span>
          <div class="pagination">{{ $pasiens->links() }}</div>
        </div>
        @endif
      </div>

    </div>

    {{-- ══════════ ASIDE KANAN ══════════ --}}
    <aside class="pasien-aside">

      <div class="card">
        <div class="aside-title">Ringkasan Pasien</div>
        <div class="ringkasan-item">
          <div class="ringkasan-icon blue"><i class="fa-solid fa-users"></i></div>
          <div>
            <div class="ringkasan-label">Total Pasien</div>
            <div class="ringkasan-value">{{ $totalPasien }}</div>
          </div>
        </div>
        <div class="ringkasan-item">
          <div class="ringkasan-icon green"><i class="fa-solid fa-stethoscope"></i></div>
          <div>
            <div class="ringkasan-label">Sedang Diperiksa</div>
            <div class="ringkasan-value">{{ $sedangDiperiksa }}</div>
          </div>
        </div>
        <div class="ringkasan-item">
          <div class="ringkasan-icon amber"><i class="fa-solid fa-hourglass-half"></i></div>
          <div>
            <div class="ringkasan-label">Menunggu Giliran</div>
            <div class="ringkasan-value">{{ $menungguGiliran }}</div>
          </div>
        </div>
        <div class="ringkasan-item">
          <div class="ringkasan-icon green"><i class="fa-solid fa-circle-check"></i></div>
          <div>
            <div class="ringkasan-label">Selesai Diperiksa</div>
            <div class="ringkasan-value">{{ $selesai }}</div>
          </div>
        </div>
        <div class="ringkasan-item">
          <div class="ringkasan-icon blue"><i class="fa-solid fa-user-plus"></i></div>
          <div>
            <div class="ringkasan-label">Pasien Baru (Bulan Ini)</div>
            <div class="ringkasan-value">{{ $baruBulanIni }}</div>
          </div>
        </div>
      </div>

      <div class="card info-box">
        <i class="fa-solid fa-circle-info"></i>
        <p>
          Hanya pasien yang <strong>sudah diverifikasi &amp; dikonfirmasi pembayarannya oleh admin</strong>
          yang akan muncul di halaman ini. Pasien yang memilih dokter lain tidak akan tampil di sini.
        </p>
      </div>

    </aside>
  </div>

</div>
@endsection
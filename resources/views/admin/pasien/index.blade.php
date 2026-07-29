@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('page-title', 'Data Pasien')

@section('breadcrumb')
<span class="bc-sep">/</span>
<span class="bc-current">Data Pasien</span>
@endsection

@section('content')

{{-- ===== HEADER ===== --}}
<div class="page-header">
  <div>
    <h2 class="page-title">Data Pasien</h2>
    <p class="page-sub">Kelola seluruh data pasien yang terdaftar di klinik.</p>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
@php
$totalPasien = \App\Models\Pasien::count();
$pasienBaru = \App\Models\Pasien::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
$pasienAktif = \App\Models\Pasien::whereHas('pendaftaranOnline', fn($q) => $q->whereIn('status_pendaftaran',['menunggu','diperiksa','selesai']))->count();
$pasienNonAktif = $totalPasien - $pasienAktif;
@endphp

<div class="pasien-stat-grid">
  <div class="pasien-stat-card">
    <div class="psc-icon blue"><i class="fa-solid fa-users"></i></div>
    <div class="psc-body">
      <span class="psc-label">Total Pasien</span>
      <span class="psc-value">{{ number_format($totalPasien) }}</span>
      <span class="psc-sub">Orang</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon green"><i class="fa-solid fa-user-plus"></i></div>
    <div class="psc-body">
      <span class="psc-label">Pasien Baru (Bulan Ini)</span>
      <span class="psc-value">{{ number_format($pasienBaru) }}</span>
      <span class="psc-sub">Orang</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon orange"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="psc-body">
      <span class="psc-label">Pasien Aktif</span>
      <span class="psc-value">{{ number_format($pasienAktif) }}</span>
      <span class="psc-sub">Orang</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon red"><i class="fa-solid fa-heart-crack"></i></div>
    <div class="psc-body">
      <span class="psc-label">Pasien Non Aktif</span>
      <span class="psc-value">{{ number_format($pasienNonAktif) }}</span>
      <span class="psc-sub">Orang</span>
    </div>
  </div>
</div>

{{-- ===== FILTER & SEARCH ===== --}}
<div class="filter-bar">
  <form method="GET" action="{{ route('admin.pasien.index') }}" class="filter-form">

    {{-- Search --}}
    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Cari pasien (nama, NIK, no. HP)..."
        class="input-search" />
    </div>

    {{-- Filter Jenis Kelamin --}}
    <select name="jenis_kelamin" class="select-filter-pasien">
      <option value="">Semua Jenis Kelamin</option>
      <option value="L" {{ request('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
      <option value="P" {{ request('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
    </select>

    {{-- Filter Status --}}
    <select name="status" class="select-filter-pasien">
      <option value="">Semua Status</option>
      <option value="aktif" {{ request('status') === 'aktif'     ? 'selected' : '' }}>Aktif</option>
      <option value="non-aktif" {{ request('status') === 'non-aktif' ? 'selected' : '' }}>Non Aktif</option>
    </select>

    <button type="submit" class="btn-filter">
      <i class="fa-solid fa-filter"></i> Filter
    </button>

    @if(request()->hasAny(['search','jenis_kelamin','status']))
    <a href="{{ route('admin.pasien.index') }}" class="btn-reset">
      <i class="fa-solid fa-xmark"></i> Reset
    </a>
    @endif

  </form>

  <div class="filter-actions">
    <a href="{{ route('admin.pasien.create') }}" class="btn-tambah">
      <i class="fa-solid fa-plus"></i> Tambah Pasien
    </a>
    <a href="{{ route('admin.pasien.index') }}?export=1" class="btn-export">
      <i class="fa-solid fa-download"></i> Export
    </a>
  </div>
</div>

{{-- ===== TABEL DATA PASIEN ===== --}}
<div class="card-pasien">
  <div class="pasien-table-scroll">
    <table class="table-pasien pasien-index-table">
      <thead>
        <tr>
          <th style="width:40px;">No</th>
          <th style="width:50px;">Foto</th>
          <th>
            <a href="{{ route('admin.pasien.index', array_merge(request()->all(), ['sort'=>'nama_lengkap','dir'=> request('sort')==='nama_lengkap' && request('dir')==='asc' ? 'desc':'asc'])) }}"
              class="th-sort">
              Nama Pasien
              <i class="fa-solid fa-sort{{ request('sort')==='nama_lengkap' ? (request('dir')==='asc'?'-up':'-down'):'' }}"></i>
            </a>
          </th>
          <th>NIK</th>
          <th>
            <a href="{{ route('admin.pasien.index', array_merge(request()->all(), ['sort'=>'tanggal_lahir','dir'=> request('sort')==='tanggal_lahir' && request('dir')==='asc' ? 'desc':'asc'])) }}"
              class="th-sort">
              Tanggal Lahir <i class="fa-solid fa-sort"></i>
            </a>
          </th>
          <th>
            <a href="{{ route('admin.pasien.index', array_merge(request()->all(), ['sort'=>'jenis_kelamin','dir'=> request('sort')==='jenis_kelamin' && request('dir')==='asc' ? 'desc':'asc'])) }}"
              class="th-sort">
              Jenis Kelamin <i class="fa-solid fa-sort"></i>
            </a>
          </th>
          <th>No. HP</th>
          <th>
            <a href="{{ route('admin.pasien.index', array_merge(request()->all(), ['sort'=>'alamat','dir'=> request('sort')==='alamat' && request('dir')==='asc' ? 'desc':'asc'])) }}"
              class="th-sort">
              Alamat <i class="fa-solid fa-sort"></i>
            </a>
          </th>
          <th>
            <a href="{{ route('admin.pasien.index', array_merge(request()->all(), ['sort'=>'status','dir'=> request('sort')==='status' && request('dir')==='asc' ? 'desc':'asc'])) }}"
              class="th-sort">
              Status <i class="fa-solid fa-sort"></i>
            </a>
          </th>
          <th>Tanggal Daftar</th>
          <th style="width:100px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pasiens as $i => $pasien)
        @php
        $isAktif = $pasien->pendaftaranOnline()
        ->whereIn('status_pendaftaran',['menunggu','diperiksa','selesai'])->exists();
        @endphp
        <tr>
          <td class="td-no">{{ $pasiens->firstItem() + $i }}</td>
          <td>
              <div class="foto-pasien">
                  <img
                      src="{{ $pasien->user->foto_profil_url }}"
                      alt="{{ $pasien->nama_lengkap }}">
              </div>
          </td>
          <td>
            <p class="td-nama">{{ $pasien->nama_lengkap }}</p>
          </td>
          <td class="td-nik">{{ $pasien->nik }}</td>
          <td class="td-tgl">
            {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->isoFormat('D MMM YYYY') }}
          </td>
          <td>
            @if($pasien->jenis_kelamin === 'L')
            <span class="badge-jk laki"><i class="fa-solid fa-mars"></i> Laki-laki</span>
            @else
            <span class="badge-jk perempuan"><i class="fa-solid fa-venus"></i> Perempuan</span>
            @endif
          </td>
          <td class="td-hp">{{ $pasien->no_hp }}</td>
          <td class="td-alamat">{{ Str::limit($pasien->alamat, 40) }}</td>
          <td>
            <span class="badge-status-pasien {{ $isAktif ? 'aktif' : 'nonaktif' }}">
              {{ $isAktif ? 'Aktif' : 'Non Aktif' }}
            </span>
          </td>
          <td class="td-tgl">
            {{ \Carbon\Carbon::parse($pasien->created_at)->isoFormat('D MMM YYYY') }}
          </td>
          <td>
            <div class="aksi-pasien">
              {{-- Lihat Detail --}}
              <a href="{{ route('admin.pasien.show', $pasien->id) }}"
                class="btn-aksi view" title="Lihat Detail">
                <i class="fa-solid fa-eye"></i>
              </a>
              {{-- Edit --}}
              <a href="{{ route('admin.pasien.edit', $pasien->id) }}"
                class="btn-aksi edit" title="Edit">
                <i class="fa-solid fa-pen"></i>
              </a>
              {{-- Hapus --}}
              <form method="POST"
                action="{{ route('admin.pasien.destroy', $pasien->id) }}"
                onsubmit="return confirm('Hapus pasien {{ $pasien->nama_lengkap }}? Data rekam medis juga akan terhapus!')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-aksi delete" title="Hapus">
                  <i class="fa-solid fa-trash"></i>
                </button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="empty-pasien">
            <i class="fa-solid fa-users-slash fa-2x"></i>
            <p>Tidak ada data pasien ditemukan.</p>
            @if(request()->hasAny(['search','jenis_kelamin','status']))
            <a href="{{ route('admin.pasien.index') }}" class="link-reset">Reset filter</a>
            @endif
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  {{-- ===== PAGINATION ===== --}}
  <div class="pagination-bar">
    <span class="pagination-info">
      Menampilkan {{ $pasiens->firstItem() }} – {{ $pasiens->lastItem() }}
      dari {{ number_format($pasiens->total()) }} data
    </span>
    <div class="pagination-links">
      {{-- Prev --}}
      @if($pasiens->onFirstPage())
      <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
      @else
      <a href="{{ $pasiens->previousPageUrl() }}" class="page-btn">
        <i class="fa-solid fa-chevron-left"></i>
      </a>
      @endif

      {{-- Angka halaman --}}
      @foreach($pasiens->getUrlRange(max(1, $pasiens->currentPage()-2), min($pasiens->lastPage(), $pasiens->currentPage()+2)) as $page => $url)
      @if($page == $pasiens->currentPage())
      <span class="page-btn active">{{ $page }}</span>
      @else
      <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
      @endif
      @endforeach

      @if($pasiens->lastPage() > $pasiens->currentPage() + 2)
      <span class="page-btn disabled">...</span>
      <a href="{{ $pasiens->url($pasiens->lastPage()) }}" class="page-btn">
        {{ $pasiens->lastPage() }}
      </a>
      @endif

      {{-- Next --}}
      @if($pasiens->hasMorePages())
      <a href="{{ $pasiens->nextPageUrl() }}" class="page-btn">
        <i class="fa-solid fa-chevron-right"></i>
      </a>
      @else
      <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
      @endif
    </div>
  </div>
</div>

@endsection

@push('styles')
<style>
  .pasien-table-scroll {
    width: 100%;
    overflow-x: auto;
    overflow-y: hidden;
  }

  .pasien-table-scroll::-webkit-scrollbar {
    height: 8px;
  }

  .pasien-table-scroll::-webkit-scrollbar-track {
    background: #F1F5F9;
    border-radius: 999px;
  }

  .pasien-table-scroll::-webkit-scrollbar-thumb {
    background: #CBD5E1;
    border-radius: 999px;
  }

  .pasien-table-scroll::-webkit-scrollbar-thumb:hover {
    background: #94A3B8;
  }

  .pasien-index-table {
    min-width: 1480px;
  }

  .pasien-index-table th,
  .pasien-index-table td {
    padding-left: 11px;
    padding-right: 11px;
  }

  .pasien-index-table .td-alamat {
    max-width: 150px;
    white-space: normal;
  }

  .pasien-index-table th:last-child,
  .pasien-index-table td:last-child {
    position: sticky;
    right: 0;
    background: #fff;
    z-index: 2;
    box-shadow: -8px 0 14px rgba(15, 23, 42, 0.05);
  }

  .pasien-index-table th:last-child {
    background: #F8FAFC;
    z-index: 3;
  }

  .pasien-index-table tr:hover td:last-child {
    background: #FAFBFF;
  }

  @media (max-width: 1400px) {
    .pasien-index-table {
      min-width: 1400px;
    }
  }

  .foto-pasien{
    width:42px;
    height:42px;
    border-radius:50%;
    overflow:hidden;
    background:#DBEAFE;
    display:flex;
    align-items:center;
    justify-content:center;
    flex-shrink:0;
}

.foto-pasien img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
</style>
@endpush
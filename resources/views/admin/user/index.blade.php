@extends('layouts.admin')

@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@section('breadcrumb')
  <span class="bc-sep">/</span>
  <span class="bc-current">Kelola User</span>
@endsection

@section('content')

{{-- ===== HEADER ===== --}}
<div class="page-header">
  <div>
    <h2 class="page-title">Kelola User</h2>
    <p class="page-sub">Kelola semua akun pengguna yang terdaftar dalam sistem.</p>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="user-stat-grid">
  <div class="pasien-stat-card">
    <div class="psc-icon blue"><i class="fa-solid fa-users"></i></div>
    <div class="psc-body">
      <span class="psc-label">Total User</span>
      <span class="psc-value">{{ number_format($totalUser) }}</span>
      <span class="psc-sub">Semua user terdaftar</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon green"><i class="fa-solid fa-user-check"></i></div>
    <div class="psc-body">
      <span class="psc-label">User Aktif</span>
      <span class="psc-value">{{ number_format($userAktif) }}</span>
      <span class="psc-sub">Akun aktif</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon orange"><i class="fa-solid fa-user-slash"></i></div>
    <div class="psc-body">
      <span class="psc-label">User Non Aktif</span>
      <span class="psc-value">{{ number_format($userNonAktif) }}</span>
      <span class="psc-sub">Akun tidak aktif</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon purple"><i class="fa-solid fa-user-shield"></i></div>
    <div class="psc-body">
      <span class="psc-label">Admin</span>
      <span class="psc-value">{{ number_format($totalAdmin) }}</span>
      <span class="psc-sub">Administrator sistem</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon teal"><i class="fa-solid fa-user-group"></i></div>
    <div class="psc-body">
      <span class="psc-label">Pasien</span>
      <span class="psc-value">{{ number_format($totalPasien) }}</span>
      <span class="psc-sub">Akun pasien</span>
    </div>
  </div>
</div>

{{-- ===== FILTER & SEARCH ===== --}}
<div class="filter-bar">
  <form method="GET" action="{{ route('admin.user.index') }}" class="filter-form">

    {{-- Search --}}
    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" name="search" value="{{ request('search') }}"
             placeholder="Cari nama, email, atau no. HP..."
             class="input-search"/>
    </div>

    {{-- Filter Role --}}
    <select name="role" class="select-filter-pasien select-sm">
      <option value="">Semua Role</option>
      <option value="admin"  {{ request('role') === 'admin'  ? 'selected' : '' }}>Admin</option>
      <option value="dokter" {{ request('role') === 'dokter' ? 'selected' : '' }}>Dokter</option>
      <option value="pasien" {{ request('role') === 'pasien' ? 'selected' : '' }}>Pasien</option>
    </select>

    {{-- Filter Status --}}
    <select name="status" class="select-filter-pasien select-sm">
      <option value="">Semua Status</option>
      <option value="aktif"     {{ request('status') === 'aktif'     ? 'selected' : '' }}>Aktif</option>
      <option value="nonaktif"  {{ request('status') === 'nonaktif'  ? 'selected' : '' }}>Non Aktif</option>
    </select>

    {{-- Filter Verifikasi Email --}}
    <select name="verifikasi" class="select-filter-pasien select-sm">
      <option value="">Semua Status Verifikasi</option>
      <option value="terverifikasi"    {{ request('verifikasi') === 'terverifikasi'    ? 'selected' : '' }}>Terverifikasi</option>
      <option value="belum-verifikasi" {{ request('verifikasi') === 'belum-verifikasi' ? 'selected' : '' }}>Belum Verifikasi</option>
    </select>

    <button type="submit" class="btn-filter">
      <i class="fa-solid fa-filter"></i> Filter
    </button>

    @if(request()->hasAny(['search','role','status','verifikasi']))
    <a href="{{ route('admin.user.index') }}" class="btn-reset">
      <i class="fa-solid fa-xmark"></i> Reset
    </a>
    @endif

  </form>

  <div class="filter-actions">
    <a href="{{ route('admin.user.create') }}" class="btn-tambah">
      <i class="fa-solid fa-plus"></i> Tambah User
    </a>
    <a href="{{ route('admin.user.index') }}?{{ http_build_query(array_merge(request()->all(), ['export' => 1])) }}" class="btn-export">
      <i class="fa-solid fa-download"></i> Export
    </a>
  </div>
</div>

{{-- ===== TABEL KELOLA USER ===== --}}
<div class="card-pasien">
  <table class="table-pasien">
    <thead>
      <tr>
        <th style="width:40px;">No.</th>
        <th style="width:50px;">Foto</th>
        <th>
          <a href="{{ route('admin.user.index', array_merge(request()->all(), ['sort'=>'name','dir'=> request('sort')==='name' && request('dir')==='asc' ? 'desc':'asc'])) }}"
             class="th-sort">
            Nama <i class="fa-solid fa-sort{{ request('sort')==='name' ? (request('dir')==='asc'?'-up':'-down'):'' }}"></i>
          </a>
        </th>
        <th>
          <a href="{{ route('admin.user.index', array_merge(request()->all(), ['sort'=>'email','dir'=> request('sort')==='email' && request('dir')==='asc' ? 'desc':'asc'])) }}"
             class="th-sort">
            Email <i class="fa-solid fa-sort{{ request('sort')==='email' ? (request('dir')==='asc'?'-up':'-down'):'' }}"></i>
          </a>
        </th>
        <th>No. HP</th>
        <th>Role</th>
        <th>Status</th>
        <th>Email Terverifikasi</th>
        <th>Terakhir Login</th>
        <th style="width:110px;">Aksi</th>
      </tr>
    </thead>
    <tbody>
      @forelse($users as $i => $user)
      <tr>
        <td class="td-no">{{ $users->firstItem() + $i }}</td>
        <td>
          <div class="foto-pasien role-{{ $user->role }}">
            {{ $user->inisial }}
          </div>
        </td>
        <td>
          <p class="td-nama">{{ $user->name }}</p>
        </td>
        <td class="td-hp">{{ $user->email }}</td>
        <td class="td-hp">{{ $user->no_hp ?: '-' }}</td>
        <td>
          <span class="badge-role {{ $user->role }}">{{ $user->role_label }}</span>
        </td>
        <td>
          <form method="POST" action="{{ route('admin.user.toggle-status', $user->id) }}" class="status-toggle-btn">
            @csrf
            @method('PATCH')
            <button type="submit" title="Klik untuk ubah status" {{ $user->id === auth()->id() ? 'disabled' : '' }}>
              <span class="badge-status-pasien {{ $user->is_active ? 'aktif' : 'nonaktif' }}">
                {{ $user->is_active ? 'Aktif' : 'Non Aktif' }}
              </span>
            </button>
          </form>
        </td>
        <td>
          @if($user->email_verified_at)
            <span class="badge-verif terverifikasi"><i class="fa-solid fa-circle-check"></i> Terverifikasi</span>
          @else
            <span class="badge-verif belum-verifikasi"><i class="fa-solid fa-circle-exclamation"></i> Belum Verifikasi</span>
          @endif
        </td>
        <td class="td-tgl">
          {{ $user->last_login_at ? \Carbon\Carbon::parse($user->last_login_at)->isoFormat('D MMM YYYY, HH:mm') : '-' }}
        </td>
        <td>
          <div class="aksi-pasien">
            {{-- Lihat Detail --}}
            <a href="{{ route('admin.user.show', $user->id) }}"
               class="btn-aksi view" title="Lihat Detail">
              <i class="fa-solid fa-eye"></i>
            </a>
            {{-- Edit --}}
            <a href="{{ route('admin.user.edit', $user->id) }}"
               class="btn-aksi edit" title="Edit">
              <i class="fa-solid fa-pen"></i>
            </a>
            {{-- Hapus --}}
            <form method="POST"
                  action="{{ route('admin.user.destroy', $user->id) }}"
                  onsubmit="return confirm('Hapus user {{ $user->name }}? Tindakan ini tidak dapat dibatalkan.')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn-aksi delete" title="Hapus"
                      {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                <i class="fa-solid fa-trash"></i>
              </button>
            </form>
          </div>
        </td>
      </tr>
      @empty
      <tr>
        <td colspan="10" class="empty-pasien">
          <i class="fa-solid fa-user-slash fa-2x"></i>
          <p>Tidak ada data user ditemukan.</p>
          @if(request()->hasAny(['search','role','status','verifikasi']))
            <a href="{{ route('admin.user.index') }}" class="link-reset">Reset filter</a>
          @endif
        </td>
      </tr>
      @endforelse
    </tbody>
  </table>

  {{-- ===== PAGINATION ===== --}}
  @if($users->total() > 0)
  <div class="pagination-bar">
    <span class="pagination-info">
      Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }}
      dari {{ number_format($users->total()) }} data
    </span>
    <div class="pagination-links">
      {{-- Prev --}}
      @if($users->onFirstPage())
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
      @else
        <a href="{{ $users->previousPageUrl() }}" class="page-btn">
          <i class="fa-solid fa-chevron-left"></i>
        </a>
      @endif

      {{-- Angka halaman --}}
      @foreach($users->getUrlRange(max(1, $users->currentPage()-2), min($users->lastPage(), $users->currentPage()+2)) as $page => $url)
        @if($page == $users->currentPage())
          <span class="page-btn active">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
        @endif
      @endforeach

      @if($users->lastPage() > $users->currentPage() + 2)
        <span class="page-btn disabled">...</span>
        <a href="{{ $users->url($users->lastPage()) }}" class="page-btn">
          {{ $users->lastPage() }}
        </a>
      @endif

      {{-- Next --}}
      @if($users->hasMorePages())
        <a href="{{ $users->nextPageUrl() }}" class="page-btn">
          <i class="fa-solid fa-chevron-right"></i>
        </a>
      @else
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
      @endif
    </div>
  </div>
  @endif
</div>

@endsection
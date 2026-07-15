@extends('layouts.admin')

@section('title', 'Pendaftaran Online')
@section('page-title', 'Pendaftaran Online')

@section('breadcrumb')
<span class="bc-sep">/</span>
<span class="bc-current">Pendaftaran Online</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Pendaftaran Online</h2>
    <p class="page-sub">Kelola semua pendaftaran pasien yang dilakukan secara online.</p>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="pasien-stat-grid">
  <div class="pasien-stat-card">
    <div class="psc-icon blue"><i class="fa-solid fa-calendar-check"></i></div>
    <div class="psc-body">
      <span class="psc-label">Total Pendaftaran</span>
      <span class="psc-value">{{ number_format($totalPendaftaran) }}</span>
      <span class="psc-sub">Semua Pendaftaran</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon orange"><i class="fa-solid fa-clock"></i></div>
    <div class="psc-body">
      <span class="psc-label">Menunggu Konfirmasi</span>
      <span class="psc-value">{{ number_format($menungguKonfirmasi) }}</span>
      <span class="psc-sub">Perlu diproses</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon green"><i class="fa-solid fa-circle-check"></i></div>
    <div class="psc-body">
      <span class="psc-label">Dikonfirmasi</span>
      <span class="psc-value">{{ number_format($dikonfirmasi) }}</span>
      <span class="psc-sub">Pendaftaran dikonfirmasi</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
    <div class="psc-body">
      <span class="psc-label">Dibatalkan</span>
      <span class="psc-value">{{ number_format($dibatalkan) }}</span>
      <span class="psc-sub">Pendaftaran dibatalkan</span>
    </div>
  </div>
</div>

{{-- ===== FILTER BAR ===== --}}
<div class="filter-bar">
  <form method="GET" action="{{ route('admin.pendaftaran.index') }}" class="filter-form">

    <select name="status" class="select-filter-pasien" onchange="this.form.submit()">
      <option value="semua" {{ !request('status') || request('status')==='semua' ? 'selected':'' }}>Semua Status</option>
      <option value="menunggu" {{ request('status')==='menunggu' ? 'selected':'' }}>Menunggu Konfirmasi</option>
      <option value="dikonfirmasi" {{ request('status')==='dikonfirmasi' ? 'selected':'' }}>Dikonfirmasi</option>
      <option value="dibatalkan" {{ request('status')==='dibatalkan' ? 'selected':'' }}>Dibatalkan</option>
    </select>

    <div class="date-range-wrap">
      <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-input date-input" />
      <span class="date-sep">-</span>
      <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-input date-input" />
    </div>

    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Cari pasien, dokter, atau no. pendaftaran..."
        class="input-search" />
    </div>

    <button type="submit" class="btn-filter">
      <i class="fa-solid fa-filter"></i> Filter
    </button>

    @if(request()->hasAny(['search','status','tanggal_mulai','tanggal_akhir']))
    <a href="{{ route('admin.pendaftaran.index') }}" class="btn-reset">
      <i class="fa-solid fa-xmark"></i> Reset
    </a>
    @endif
  </form>

  <div class="filter-actions">
    <a href="{{ route('admin.pendaftaran.index') }}?export=1" class="btn-export">
      <i class="fa-solid fa-download"></i> Export
    </a>
  </div>
</div>

{{-- ===== MAIN LAYOUT: Tabel + Panel Detail ===== --}}
<div class="pendaftaran-layout {{ $selected ? 'has-detail' : '' }}">

  {{-- ── TABEL DAFTAR PENDAFTARAN ── --}}
  <div class="card-pasien pendaftaran-list-card">
    <div class="list-card-header">
      <h3>Daftar Pendaftaran</h3>
    </div>

    <table class="table-pasien">
      <thead>
        <tr>
          <th>No. Daftar</th>
          <th>Pasien</th>
          <th>Dokter</th>
          <th>Tanggal &amp; Jam</th>
          <th>Status</th>
          <th style="width:60px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pendaftarans as $p)
        @php
        $namaPendaftar = $p->pasien->nama_lengkap ?? $p->pasien->user->name ?? '-';
        $kontakPendaftar = $p->pasien->no_hp ?? $p->pasien->user->email ?? '-';
        @endphp
        <tr class="{{ $selected && $selected->id === $p->id ? 'row-selected' : '' }}">
          <td>
            <a href="{{ route('admin.pendaftaran.index', array_merge(request()->except('detail'), ['detail'=>$p->id])) }}"
              class="no-daftar-link">
              {{ $p->no_pendaftaran }}
            </a>
          </td>
          <td>
            <div class="patient-cell">
              <div class="avatar-sm">{{ strtoupper(substr($namaPendaftar !== '-' ? $namaPendaftar : 'P', 0, 2)) }}</div>
              <div>
                <p class="pasien-nama-table">{{ $namaPendaftar }}</p>
                <p class="pasien-hp-table">{{ $kontakPendaftar }}</p>
              </div>
            </div>
          </td>
          <td>
            <p class="dokter-nama-table">dr. {{ $p->dokter->nama_lengkap ?? '-' }}</p>
            <p class="dokter-spes-table">{{ $p->dokter->spesialisasi ?? '-' }}</p>
          </td>
          <td class="td-tgl-jam">
            {{ \Carbon\Carbon::parse($p->tanggal_daftar)->isoFormat('D MMM YYYY') }}<br>
            <span class="jam-table">{{ $p->jadwal->jam_mulai ?? '-' }}</span>
          </td>
          <td>
            <span class="badge-pendaftaran {{ $p->status_badge_class }}">{{ $p->status_label }}</span>
          </td>
          <td>
            <a href="{{ route('admin.pendaftaran.index', array_merge(request()->except('detail'), ['detail'=>$p->id])) }}"
              class="btn-aksi view" title="Lihat Detail">
              <i class="fa-solid fa-eye"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="6" class="empty-pasien">
            <i class="fa-solid fa-calendar-xmark fa-2x"></i>
            <p>Tidak ada data pendaftaran ditemukan.</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    <div class="pagination-bar">
      <span class="pagination-info">
        Menampilkan {{ $pendaftarans->firstItem() ?? 0 }} - {{ $pendaftarans->lastItem() ?? 0 }}
        dari {{ number_format($pendaftarans->total()) }} data
      </span>
      <div class="pagination-links">
        @if($pendaftarans->onFirstPage())
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
        @else
        <a href="{{ $pendaftarans->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
        @endif

        @foreach($pendaftarans->getUrlRange(max(1,$pendaftarans->currentPage()-2), min($pendaftarans->lastPage(),$pendaftarans->currentPage()+2)) as $page => $url)
        @if($page == $pendaftarans->currentPage())
        <span class="page-btn active">{{ $page }}</span>
        @else
        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
        @endif
        @endforeach

        @if($pendaftarans->lastPage() > $pendaftarans->currentPage() + 2)
        <span class="page-btn disabled">...</span>
        <a href="{{ $pendaftarans->url($pendaftarans->lastPage()) }}" class="page-btn">{{ $pendaftarans->lastPage() }}</a>
        @endif

        @if($pendaftarans->hasMorePages())
        <a href="{{ $pendaftarans->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
        @else
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
        @endif
      </div>
    </div>
  </div>

  {{-- ── PANEL DETAIL PENDAFTARAN (kanan) ── --}}
  @if($selected)
  @php
  $namaPendaftarSelected = $selected->pasien->nama_lengkap ?? $selected->pasien->user->name ?? '-';
  @endphp
  <div class="detail-panel">
    <div class="detail-panel-header">
      <div class="detail-panel-title">
        <h3>Detail Pendaftaran</h3>
        <span class="badge-pendaftaran {{ $selected->status_badge_class }}">{{ $selected->status_label }}</span>
      </div>
      <a href="{{ route('admin.pendaftaran.index', request()->except('detail')) }}" class="detail-close">
        <i class="fa-solid fa-xmark"></i>
      </a>
    </div>

    <div class="detail-panel-body">

      {{-- Informasi Pendaftaran --}}
      <p class="detail-section-title">Informasi Pendaftaran</p>
      <div class="detail-kv-list">
        <div class="detail-kv"><span class="kv-label">No. Pendaftaran</span><span class="kv-value">{{ $selected->no_pendaftaran }}</span></div>
        <div class="detail-kv"><span class="kv-label">Tanggal Daftar</span><span class="kv-value">{{ \Carbon\Carbon::parse($selected->created_at)->isoFormat('D MMMM YYYY HH:mm') }}</span></div>
        <div class="detail-kv"><span class="kv-label">Status</span><span class="kv-value"><span class="badge-pendaftaran {{ $selected->status_badge_class }} sm">{{ $selected->status_label }}</span></span></div>
      </div>

      {{-- Informasi Pasien --}}
      <p class="detail-section-title">Informasi Pasien</p>
      <div class="detail-pasien-box">
        <div class="detail-pasien-avatar">{{ strtoupper(substr($namaPendaftarSelected !== '-' ? $namaPendaftarSelected : 'P', 0, 2)) }}</div>
        <div class="detail-kv-list" style="flex:1;">
          <div class="detail-kv"><span class="kv-label">Nama Pasien</span><span class="kv-value">{{ $namaPendaftarSelected }}</span></div>
          <div class="detail-kv"><span class="kv-label">NIK</span><span class="kv-value">{{ $selected->pasien->nik ?? '-' }}</span></div>
          <div class="detail-kv"><span class="kv-label">No. HP</span><span class="kv-value">{{ $selected->pasien->no_hp ?? '-' }}</span></div>
          <div class="detail-kv"><span class="kv-label">Email</span><span class="kv-value">{{ $selected->pasien->user->email ?? '-' }}</span></div>
          <div class="detail-kv"><span class="kv-label">Alamat</span><span class="kv-value">{{ $selected->pasien->alamat ?? '-' }}</span></div>
        </div>
      </div>

      {{-- Informasi Janji Temu --}}
      <p class="detail-section-title">Informasi Janji Temu</p>
      <div class="detail-kv-list">
        <div class="detail-kv"><span class="kv-label">Dokter</span><span class="kv-value">dr. {{ $selected->dokter->nama_lengkap ?? '-' }}</span></div>
        <div class="detail-kv"><span class="kv-label">Spesialisasi</span><span class="kv-value">{{ $selected->dokter->spesialisasi ?? '-' }}</span></div>
        <div class="detail-kv">
          <span class="kv-label">Tanggal &amp; Jam</span>
          <span class="kv-value">
            {{ \Carbon\Carbon::parse($selected->tanggal_daftar)->isoFormat('D MMMM YYYY') }},
            {{ $selected->jadwal->jam_mulai ?? '-' }}
          </span>
        </div>
        <div class="detail-kv"><span class="kv-label">Keluhan</span><span class="kv-value">{{ $selected->keluhan_awal ?? '-' }}</span></div>
        <div class="detail-kv"><span class="kv-label">Catatan</span><span class="kv-value">{{ $selected->catatan_admin ?? '-' }}</span></div>
      </div>

      {{-- Informasi Lainnya --}}
      <p class="detail-section-title">Informasi Lainnya</p>
      <div class="detail-kv-list">
        <div class="detail-kv"><span class="kv-label">Metode Pembayaran</span><span class="kv-value">{{ ucfirst($selected->metode_pembayaran) }}</span></div>
        <div class="detail-kv">
          <span class="kv-label">Status Pembayaran</span>
          <span class="kv-value">
            <span class="badge-pendaftaran {{ $selected->status_pembayaran === 'lunas' ? 'dikonfirmasi' : ($selected->status_pembayaran === 'ditolak' ? 'dibatalkan' : 'menunggu') }} sm">
              {{ ucfirst($selected->status_pembayaran) }}
            </span>
          </span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">Bukti Pembayaran</span>
          <span class="kv-value">
            @if($selected->bukti_pembayaran)
            <a href="{{ asset('storage/'.$selected->bukti_pembayaran) }}" target="_blank" class="link-bukti">
              {{ basename($selected->bukti_pembayaran) }} <i class="fa-solid fa-download"></i>
            </a>
            @else
            -
            @endif
          </span>
        </div>
      </div>

    </div>

    {{-- Tombol Aksi --}}
    <div class="detail-panel-actions">
      <button type="button" class="btn-ubah-status" onclick="document.getElementById('modalUbahStatus').classList.add('show')">
        Ubah Status
      </button>
      <button type="button" class="btn-reschedule" onclick="document.getElementById('modalReschedule').classList.add('show')">
        Reschedule
      </button>
      <button type="button" class="btn-batalkan" onclick="document.getElementById('modalBatalkan').classList.add('show')">
        Batalkan Pendaftaran
      </button>
    </div>
  </div>
  @endif

</div>{{-- /pendaftaran-layout --}}


{{-- ===== MODAL: UBAH STATUS ===== --}}
@if($selected)
<div class="modal-overlay" id="modalUbahStatus">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Ubah Status Pendaftaran</h3>
      <button type="button" class="modal-close" onclick="document.getElementById('modalUbahStatus').classList.remove('show')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pendaftaran.status', $selected->id) }}">
      @csrf
      @method('PATCH')
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Status Baru</label>
          <select name="status_pendaftaran" class="form-input">
            <option value="menunggu" {{ $selected->status_pendaftaran==='menunggu' ? 'selected':'' }}>Menunggu Konfirmasi</option>
            <option value="diperiksa" {{ $selected->status_pendaftaran==='diperiksa' ? 'selected':'' }}>Dikonfirmasi (Diperiksa)</option>
            <option value="selesai" {{ $selected->status_pendaftaran==='selesai' ? 'selected':'' }}>Dikonfirmasi (Selesai)</option>
            <option value="dibatalkan" {{ $selected->status_pendaftaran==='dibatalkan' ? 'selected':'' }}>Dibatalkan</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <textarea name="catatan_admin" rows="3" class="form-input form-textarea"
            placeholder="Catatan tambahan...">{{ $selected->catatan_admin }}</textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="document.getElementById('modalUbahStatus').classList.remove('show')">Batal</button>
        <button type="submit" class="btn-submit">Simpan</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: RESCHEDULE ===== --}}
<div class="modal-overlay" id="modalReschedule">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Reschedule Pendaftaran</h3>
      <button type="button" class="modal-close" onclick="document.getElementById('modalReschedule').classList.remove('show')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pendaftaran.reschedule', $selected->id) }}">
      @csrf
      @method('PATCH')
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Tanggal Baru</label>
          <input type="date" name="tanggal_daftar" class="form-input"
            value="{{ $selected->tanggal_daftar }}" required />
        </div>
        <div class="form-group">
          <label class="form-label">Jadwal Dokter Baru</label>
          <select name="jadwal_id" class="form-input" required>
            @foreach(\App\Models\Jadwal::where('dokter_id', $selected->dokter_id)->get() as $j)
            <option value="{{ $j->id }}" {{ $selected->jadwal_id == $j->id ? 'selected':'' }}>
              {{ $j->hari }}, {{ $j->jam_mulai }} - {{ $j->jam_selesai }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="info-box" style="margin-top:6px;">
          <i class="fa-solid fa-circle-info"></i>
          <div>
            <p class="info-text">Status pendaftaran akan kembali menjadi "Menunggu Konfirmasi" setelah dijadwalkan ulang.</p>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="document.getElementById('modalReschedule').classList.remove('show')">Batal</button>
        <button type="submit" class="btn-submit">Simpan Jadwal Baru</button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: BATALKAN ===== --}}
<div class="modal-overlay" id="modalBatalkan">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Batalkan Pendaftaran</h3>
      <button type="button" class="modal-close" onclick="document.getElementById('modalBatalkan').classList.remove('show')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pendaftaran.status', $selected->id) }}">
      @csrf
      @method('PATCH')
      <input type="hidden" name="status_pendaftaran" value="dibatalkan" />
      <div class="modal-body">
        <div class="warning-box">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <p>Apakah Anda yakin ingin membatalkan pendaftaran <strong>{{ $selected->no_pendaftaran }}</strong> atas nama <strong>{{ $namaPendaftarSelected }}</strong>?</p>
        </div>
        <div class="form-group" style="margin-top:14px;">
          <label class="form-label">Alasan Pembatalan</label>
          <textarea name="catatan_admin" rows="3" class="form-input form-textarea"
            placeholder="Tulis alasan pembatalan..."></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel" onclick="document.getElementById('modalBatalkan').classList.remove('show')">Tidak</button>
        <button type="submit" class="btn-danger-submit">Ya, Batalkan</button>
      </div>
    </form>
  </div>
</div>
@endif

@endsection

@push('styles')
<style>
  /* =============================================
   CSS KHUSUS HALAMAN PENDAFTARAN ONLINE
   (langsung di blade, tidak dipisah file)
   ============================================= */

  /* ── Stat cards re-use dari pasien.css, jika belum ada admin.css sudah cover dasar ── */

  /* Date range filter */
  .date-range-wrap {
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .date-input {
    width: 140px;
    padding: 9px 10px;
    font-size: 12px;
  }

  .date-sep {
    color: #94A3B8;
    font-size: 13px;
  }

  /* Layout 2 kolom: tabel + panel detail */
  .pendaftaran-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    align-items: start;
  }

  .pendaftaran-layout.has-detail {
    grid-template-columns: 1fr 420px;
  }

  .pendaftaran-list-card {
    overflow: visible;
  }

  .list-card-header {
    padding: 16px 20px 0;
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
  }

  .list-card-header h3 {
    font-size: 15px;
    font-weight: 600;
  }

  .row-selected td {
    background: #EFF6FF !important;
  }

  .no-daftar-link {
    color: #2563EB;
    font-weight: 600;
    font-size: 13px;
    text-decoration: none;
  }

  .no-daftar-link:hover {
    text-decoration: underline;
  }

  .pasien-nama-table {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
  }

  .pasien-hp-table {
    font-size: 11px;
    color: #94A3B8;
    margin-top: 1px;
  }

  .dokter-nama-table {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
  }

  .dokter-spes-table {
    font-size: 11px;
    color: #94A3B8;
    margin-top: 1px;
  }

  .td-tgl-jam {
    font-size: 12px;
    color: #475569;
    white-space: nowrap;
  }

  .jam-table {
    font-size: 11px;
    color: #94A3B8;
  }

  /* Badge status pendaftaran (3 status visual) */
  .badge-pendaftaran {
    display: inline-block;
    padding: 3px 12px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
  }

  .badge-pendaftaran.menunggu {
    background: #FEF3C7;
    color: #D97706;
  }

  .badge-pendaftaran.dikonfirmasi {
    background: #DCFCE7;
    color: #16A34A;
  }

  .badge-pendaftaran.dibatalkan {
    background: #FEE2E2;
    color: #DC2626;
  }

  .badge-pendaftaran.sm {
    padding: 2px 9px;
    font-size: 10px;
  }

  /* ── PANEL DETAIL ── */
  .detail-panel {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 220px);
    position: sticky;
    top: 88px;
  }

  .detail-panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 18px;
    border-bottom: 1px solid #F1F5F9;
    flex-shrink: 0;
  }

  .detail-panel-title {
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .detail-panel-title h3 {
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
  }

  .detail-close {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #94A3B8;
    text-decoration: none;
    font-size: 13px;
    transition: background 0.15s;
  }

  .detail-close:hover {
    background: #F1F5F9;
    color: #475569;
  }

  .detail-panel-body {
    padding: 16px 18px;
    overflow-y: auto;
    flex: 1;
  }

  .detail-section-title {
    font-size: 12px;
    font-weight: 700;
    color: #1E293B;
    margin: 16px 0 10px;
    text-transform: uppercase;
    letter-spacing: 0.3px;
  }

  .detail-section-title:first-child {
    margin-top: 0;
  }

  .detail-kv-list {
    display: flex;
    flex-direction: column;
    gap: 9px;
  }

  .detail-kv {
    display: grid;
    grid-template-columns: 130px 1fr;
    gap: 8px;
    font-size: 12.5px;
    align-items: start;
  }

  .kv-label {
    color: #94A3B8;
  }

  .kv-value {
    color: #1E293B;
    font-weight: 500;
    word-break: break-word;
  }

  .detail-pasien-box {
    display: flex;
    gap: 12px;
    background: #F8FAFC;
    border-radius: 10px;
    padding: 12px;
  }

  .detail-pasien-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #DBEAFE, #EDE9FE);
    color: #2563EB;
    font-size: 13px;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .link-bukti {
    color: #2563EB;
    text-decoration: none;
    font-size: 12px;
  }

  .link-bukti:hover {
    text-decoration: underline;
  }

  /* Tombol aksi panel detail */
  .detail-panel-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 14px 18px;
    border-top: 1px solid #F1F5F9;
    flex-shrink: 0;
  }

  .btn-ubah-status,
  .btn-reschedule,
  .btn-batalkan {
    width: 100%;
    padding: 10px;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    font-family: 'Inter', sans-serif;
  }

  .btn-ubah-status {
    background: #2563EB;
    color: #fff;
    border: none;
  }

  .btn-ubah-status:hover {
    background: #1D4ED8;
  }

  .btn-reschedule {
    background: #fff;
    color: #475569;
    border: 1px solid #E2E8F0;
  }

  .btn-reschedule:hover {
    background: #F8FAFC;
  }

  .btn-batalkan {
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
  }

  .btn-batalkan:hover {
    background: #FEE2E2;
  }

  /* ── MODAL ── */
  .modal-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    z-index: 1000;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  .modal-overlay.show {
    display: flex;
  }

  .modal-box {
    background: #fff;
    border-radius: 14px;
    width: 100%;
    max-width: 460px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
    max-height: 90vh;
    overflow-y: auto;
  }

  .modal-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 18px 20px;
    border-bottom: 1px solid #F1F5F9;
  }

  .modal-header h3 {
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
  }

  .modal-close {
    background: none;
    border: none;
    cursor: pointer;
    color: #94A3B8;
    font-size: 16px;
    padding: 4px;
  }

  .modal-close:hover {
    color: #475569;
  }

  .modal-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .modal-footer {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 20px;
    border-top: 1px solid #F1F5F9;
  }

  .btn-danger-submit {
    background: #DC2626;
    color: #fff;
    border: none;
    border-radius: 9px;
    padding: 9px 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    font-family: 'Inter', sans-serif;
  }

  .btn-danger-submit:hover {
    background: #B91C1C;
  }

  .warning-box {
    display: flex;
    gap: 12px;
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    border-radius: 10px;
    padding: 14px;
  }

  .warning-box i {
    color: #D97706;
    font-size: 18px;
    flex-shrink: 0;
    margin-top: 1px;
  }

  .warning-box p {
    font-size: 13px;
    color: #92400E;
    line-height: 1.5;
  }

  /* Responsive */
  @media (max-width: 1300px) {
    .pendaftaran-layout.has-detail {
      grid-template-columns: 1fr;
    }

    .detail-panel {
      position: static;
      max-height: none;
    }
  }

  @media (max-width: 900px) {
    .date-range-wrap {
      flex-wrap: wrap;
    }

    .date-input {
      width: 120px;
    }

    .detail-kv {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush

@push('scripts')
<script>
  // Tutup modal jika klik di luar box
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) overlay.classList.remove('show');
    });
  });
</script>
@endpush
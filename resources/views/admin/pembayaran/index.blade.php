@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page-title', 'Verifikasi Pembayaran')

@section('breadcrumb')
<span class="bc-sep">/</span>
<span class="bc-current">Verifikasi Pembayaran</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Verifikasi Pembayaran</h2>
    <p class="page-sub">Kelola dan verifikasi pembayaran pasien untuk pendaftaran dan layanan klinik.</p>
  </div>
</div>

{{-- ===== STAT CARDS ===== --}}
<div class="pasien-stat-grid">
  <div class="pasien-stat-card">
    <div class="psc-icon blue"><i class="fa-solid fa-wallet"></i></div>
    <div class="psc-body">
      <span class="psc-label">Total Pembayaran</span>
      <span class="psc-value">{{ number_format($totalPembayaran) }}</span>
      <span class="psc-sub">Semua Transaksi</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon orange"><i class="fa-solid fa-clock"></i></div>
    <div class="psc-body">
      <span class="psc-label">Menunggu Verifikasi</span>
      <span class="psc-value">{{ number_format($menungguVerifikasi) }}</span>
      <span class="psc-sub">Perlu diverifikasi</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon green"><i class="fa-solid fa-circle-check"></i></div>
    <div class="psc-body">
      <span class="psc-label">Terverifikasi</span>
      <span class="psc-value">{{ number_format($terverifikasi) }}</span>
      <span class="psc-sub">Pembayaran berhasil</span>
    </div>
  </div>
  <div class="pasien-stat-card">
    <div class="psc-icon red"><i class="fa-solid fa-circle-xmark"></i></div>
    <div class="psc-body">
      <span class="psc-label">Ditolak</span>
      <span class="psc-value">{{ number_format($ditolak) }}</span>
      <span class="psc-sub">Pembayaran ditolak</span>
    </div>
  </div>
</div>

{{-- ===== FILTER BAR ===== --}}
<div class="filter-bar">
  <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="filter-form">

    <select name="status" class="select-filter-pasien" onchange="this.form.submit()">
      <option value="semua" {{ !request('status') || request('status')==='semua' ? 'selected':'' }}>Semua Status</option>
      <option value="menunggu" {{ request('status')==='menunggu' ? 'selected':'' }}>Menunggu Verifikasi</option>
      <option value="lunas" {{ request('status')==='lunas' ? 'selected':'' }}>Terverifikasi</option>
      <option value="ditolak" {{ request('status')==='ditolak' ? 'selected':'' }}>Ditolak</option>
    </select>

    <div class="date-range-wrap">
      <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-input date-input" />
      <span class="date-sep">-</span>
      <input type="date" name="tanggal_akhir" value="{{ request('tanggal_akhir') }}" class="form-input date-input" />
    </div>

    <select name="metode" class="select-filter-pasien" onchange="this.form.submit()">
      <option value="semua" {{ !request('metode') || request('metode')==='semua' ? 'selected':'' }}>Semua Metode Pembayaran</option>
      <option value="transfer" {{ request('metode')==='transfer' ? 'selected':'' }}>Transfer Bank</option>
      <option value="tunai" {{ request('metode')==='tunai' ? 'selected':'' }}>Tunai</option>
      <option value="qris" {{ request('metode')==='qris' ? 'selected':'' }}>QRIS</option>
    </select>

    <div class="search-wrap">
      <i class="fa-solid fa-magnifying-glass search-icon"></i>
      <input type="text" name="search" value="{{ request('search') }}"
        placeholder="Cari nama pasien atau no. transaksi..."
        class="input-search" />
    </div>

    <button type="submit" class="btn-filter">
      <i class="fa-solid fa-filter"></i> Filter
    </button>

    @if(request()->hasAny(['search','status','metode','tanggal_mulai','tanggal_akhir']))
    <a href="{{ route('admin.pembayaran.index') }}" class="btn-reset">
      <i class="fa-solid fa-xmark"></i> Reset
    </a>
    @endif
  </form>

  <div class="filter-actions">
    <a href="{{ route('admin.pembayaran.index') }}?export=1" class="btn-export">
      <i class="fa-solid fa-download"></i> Export
    </a>
  </div>
</div>

{{-- ===== MAIN LAYOUT: Tabel + Panel Detail ===== --}}
<div class="pendaftaran-layout {{ $selected ? 'has-detail' : '' }}">

  {{-- ── TABEL DAFTAR PEMBAYARAN ── --}}
  <div class="card-pasien pendaftaran-list-card">
    <div class="list-card-header">
      <h3>Daftar Pembayaran</h3>
    </div>

    <table class="table-pasien">
      <thead>
        <tr>
          <th>No. Transaksi</th>
          <th>Pasien</th>
          <th>Tanggal</th>
          <th>Layanan</th>
          <th>Jumlah</th>
          <th>Metode</th>
          <th>Status</th>
          <th style="width:50px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($pembayarans as $p)
        <tr class="{{ $selected && $selected->id === $p->id ? 'row-selected' : '' }}">
          <td>
            <a href="{{ route('admin.pembayaran.index', array_merge(request()->except('detail'), ['detail'=>$p->id])) }}"
              class="no-daftar-link">
              {{ $p->no_invoice }}
            </a>
          </td>
          <td>
            <div class="patient-cell">
              <div class="avatar-sm">{{ strtoupper(substr($p->pasien->nama_lengkap ?? 'P', 0, 2)) }}</div>
              <div>
                <p class="pasien-nama-table">{{ $p->pasien->nama_lengkap ?? '-' }}</p>
                <p class="pasien-hp-table">{{ $p->no_pendaftaran }}</p>
              </div>
            </div>
          </td>
          <td class="td-tgl-jam">
            {{ \Carbon\Carbon::parse($p->tanggal_daftar)->isoFormat('D MMM YYYY') }}<br>
            <span class="jam-table">{{ $p->jadwal->jam_mulai ?? '-' }}</span>
          </td>
          <td>
            <p class="dokter-nama-table">Pendaftaran</p>
            <p class="dokter-spes-table">dr. {{ $p->dokter->nama_lengkap ?? '-' }}</p>
          </td>
          <td class="td-nominal">Rp150.000</td>
          <td>
            <p class="dokter-nama-table">{{ ucfirst($p->metode_pembayaran) === 'Transfer' ? 'Transfer Bank' : ucfirst($p->metode_pembayaran) }}</p>
            @if($p->metode_pembayaran === 'transfer')
            <p class="dokter-spes-table">BCA</p>
            @endif
          </td>
          <td>
            <span class="badge-pembayaran {{ $p->status_pembayaran }}">
              {{ $p->status_pembayaran === 'menunggu' ? 'Menunggu Verifikasi' : ($p->status_pembayaran === 'lunas' ? 'Terverifikasi' : 'Ditolak') }}
            </span>
          </td>
          <td>
            <a href="{{ route('admin.pembayaran.index', array_merge(request()->except('detail'), ['detail'=>$p->id])) }}"
              class="btn-aksi view" title="Lihat Detail">
              <i class="fa-solid fa-eye"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="8" class="empty-pasien">
            <i class="fa-solid fa-receipt fa-2x"></i>
            <p>Tidak ada data pembayaran ditemukan.</p>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>

    {{-- Pagination --}}
    <div class="pagination-bar">
      <span class="pagination-info">
        Menampilkan {{ $pembayarans->firstItem() ?? 0 }} - {{ $pembayarans->lastItem() ?? 0 }}
        dari {{ number_format($pembayarans->total()) }} data
      </span>
      <div class="pagination-links">
        @if($pembayarans->onFirstPage())
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-left"></i></span>
        @else
        <a href="{{ $pembayarans->previousPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-left"></i></a>
        @endif

        @foreach($pembayarans->getUrlRange(max(1,$pembayarans->currentPage()-2), min($pembayarans->lastPage(),$pembayarans->currentPage()+2)) as $page => $url)
        @if($page == $pembayarans->currentPage())
        <span class="page-btn active">{{ $page }}</span>
        @else
        <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
        @endif
        @endforeach

        @if($pembayarans->lastPage() > $pembayarans->currentPage() + 2)
        <span class="page-btn disabled">...</span>
        <a href="{{ $pembayarans->url($pembayarans->lastPage()) }}" class="page-btn">{{ $pembayarans->lastPage() }}</a>
        @endif

        @if($pembayarans->hasMorePages())
        <a href="{{ $pembayarans->nextPageUrl() }}" class="page-btn"><i class="fa-solid fa-chevron-right"></i></a>
        @else
        <span class="page-btn disabled"><i class="fa-solid fa-chevron-right"></i></span>
        @endif
      </div>
    </div>
  </div>

  {{-- ── PANEL DETAIL PEMBAYARAN ── --}}
  @if($selected)
  <div class="detail-panel">
    <div class="detail-panel-header">
      <div class="detail-panel-title">
        <h3>Detail Pembayaran</h3>
        <span class="badge-pembayaran {{ $selected->status_pembayaran }}">
          {{ $selected->status_pembayaran === 'menunggu' ? 'Menunggu Verifikasi' : ($selected->status_pembayaran === 'lunas' ? 'Terverifikasi' : 'Ditolak') }}
        </span>
      </div>
      <a href="{{ route('admin.pembayaran.index', request()->except('detail')) }}" class="detail-close">
        <i class="fa-solid fa-xmark"></i>
      </a>
    </div>

    <div class="detail-panel-body">

      {{-- Informasi Transaksi --}}
      <p class="detail-section-title">Informasi Transaksi</p>
      <div class="detail-kv-list">
        <div class="detail-kv">
          <span class="kv-label">No. Transaksi</span>
          <span class="kv-value">{{ $selected->no_invoice }}</span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">Tanggal Transaksi</span>
          <span class="kv-value">
            {{ \Carbon\Carbon::parse($selected->updated_at)->isoFormat('D MMMM YYYY, HH:mm') }}
          </span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">Jenis Layanan</span>
          <span class="kv-value">Pendaftaran</span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">Dokter Tujuan</span>
          <span class="kv-value">dr. {{ $selected->dokter->nama_lengkap ?? '-' }}</span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">No. Pendaftaran</span>
          <span class="kv-value">
            <a href="{{ route('admin.pendaftaran.index', ['detail' => $selected->id]) }}"
              class="no-daftar-link">{{ $selected->no_pendaftaran }}</a>
          </span>
        </div>
      </div>

      {{-- Informasi Pasien --}}
      <p class="detail-section-title">Informasi Pasien</p>
      <div class="detail-pasien-box">
        <div class="detail-pasien-avatar">
          {{ strtoupper(substr($selected->pasien->nama_lengkap ?? 'P', 0, 2)) }}
        </div>
        <div class="detail-kv-list" style="flex:1;">
          <div class="detail-kv">
            <span class="kv-label">Nama Pasien</span>
            <span class="kv-value">{{ $selected->pasien->nama_lengkap ?? '-' }}</span>
          </div>
          <div class="detail-kv">
            <span class="kv-label">NIK</span>
            <span class="kv-value">{{ $selected->pasien->nik ?? '-' }}</span>
          </div>
          <div class="detail-kv">
            <span class="kv-label">No. HP</span>
            <span class="kv-value">{{ $selected->pasien->no_hp ?? '-' }}</span>
          </div>
        </div>
      </div>

      {{-- Informasi Pembayaran --}}
      <p class="detail-section-title">Informasi Pembayaran</p>
      <div class="detail-kv-list">
        <div class="detail-kv">
          <span class="kv-label">Jumlah Pembayaran</span>
          <span class="kv-value kv-nominal">Rp150.000</span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">Metode Pembayaran</span>
          <span class="kv-value">
            {{ $selected->metode_pembayaran === 'transfer' ? 'Transfer Bank' : ucfirst($selected->metode_pembayaran) }}
          </span>
        </div>
        @if($selected->metode_pembayaran === 'transfer')
        <div class="detail-kv">
          <span class="kv-label">Bank Tujuan</span>
          <span class="kv-value">BCA</span>
        </div>
        <div class="detail-kv">
          <span class="kv-label">No. Rekening Tujuan</span>
          <span class="kv-value">1234567890 a.n. Klinik Sehat</span>
        </div>
        @endif
        <div class="detail-kv">
          <span class="kv-label">Status</span>
          <span class="kv-value">
            <span class="badge-pembayaran {{ $selected->status_pembayaran }} sm">
              {{ $selected->status_pembayaran === 'menunggu' ? 'Menunggu Verifikasi' : ($selected->status_pembayaran === 'lunas' ? 'Terverifikasi' : 'Ditolak') }}
            </span>
          </span>
        </div>
        @if($selected->catatan_admin)
        <div class="detail-kv">
          <span class="kv-label">Catatan</span>
          <span class="kv-value">{{ $selected->catatan_admin }}</span>
        </div>
        @endif
      </div>

      {{-- Bukti Pembayaran --}}
      <p class="detail-section-title">Bukti Pembayaran</p>
      @if($selected->bukti_pembayaran)
      @php
      $ext = strtolower(pathinfo($selected->bukti_pembayaran, PATHINFO_EXTENSION));
      $isImage = in_array($ext, ['jpg','jpeg','png','gif','webp']);
      $url = asset('storage/' . $selected->bukti_pembayaran);
      @endphp
      @if($isImage)
      <div class="bukti-preview">
        <img src="{{ $url }}" alt="Bukti Pembayaran" class="bukti-img" />
      </div>
      @else
      <div class="bukti-file">
        <i class="fa-solid fa-file-pdf bukti-file-icon"></i>
        <div class="bukti-file-info">
          <p class="bukti-file-name">{{ basename($selected->bukti_pembayaran) }}</p>
          <a href="{{ $url }}" target="_blank" class="bukti-file-link">
            <i class="fa-solid fa-download"></i> Download Bukti
          </a>
        </div>
      </div>
      @endif
      @else
      <div class="bukti-empty">
        <i class="fa-solid fa-image fa-2x"></i>
        <p>Belum ada bukti pembayaran diunggah.</p>
      </div>
      @endif

    </div>

    {{-- Tombol Aksi --}}
    @if($selected->status_pembayaran === 'menunggu')
    <div class="detail-panel-actions">
      <button type="button" class="btn-verifikasi"
        onclick="document.getElementById('modalVerifikasi').classList.add('show')">
        Verifikasi Pembayaran
      </button>
      <button type="button" class="btn-batalkan"
        onclick="document.getElementById('modalTolak').classList.add('show')">
        Tolak Pembayaran
      </button>
      <a href="{{ route('admin.pembayaran.index', request()->except('detail')) }}"
        class="btn-kembali">Kembali</a>
    </div>
    @else
    <div class="detail-panel-actions">
      <a href="{{ route('admin.pembayaran.index', request()->except('detail')) }}"
        class="btn-kembali" style="text-align:center;">Kembali</a>
    </div>
    @endif
  </div>
  @endif

</div>{{-- /pendaftaran-layout --}}


{{-- ===== MODAL: VERIFIKASI PEMBAYARAN ===== --}}
@if($selected)
<div class="modal-overlay" id="modalVerifikasi">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Verifikasi Pembayaran</h3>
      <button type="button" class="modal-close"
        onclick="document.getElementById('modalVerifikasi').classList.remove('show')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $selected->id) }}">
      @csrf
      @method('PATCH')
      <input type="hidden" name="status_pembayaran" value="lunas" />
      <div class="modal-body">
        <div class="konfirmasi-box">
          <i class="fa-solid fa-circle-check" style="color:#16A34A; font-size:40px;"></i>
          <div>
            <p class="konfirmasi-title">Konfirmasi Verifikasi Pembayaran</p>
            <p class="konfirmasi-sub">
              Anda akan memverifikasi pembayaran <strong>{{ $selected->no_invoice }}</strong>
              dari pasien <strong>{{ $selected->pasien->nama_lengkap ?? '-' }}</strong>
              sebesar <strong>Rp150.000</strong>.
            </p>
            <p class="konfirmasi-sub" style="margin-top:6px; color:#16A34A;">
              Setelah diverifikasi, nomor antrian akan otomatis dibuat dan status pendaftaran
              berubah menjadi <strong>Dikonfirmasi</strong>.
            </p>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan (opsional)</label>
          <textarea name="catatan_admin" rows="2" class="form-input form-textarea"
            placeholder="Catatan verifikasi...">{{ $selected->catatan_admin }}</textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel"
          onclick="document.getElementById('modalVerifikasi').classList.remove('show')">
          Batal
        </button>
        <button type="submit" class="btn-submit">
          <i class="fa-solid fa-check"></i> Ya, Verifikasi
        </button>
      </div>
    </form>
  </div>
</div>

{{-- ===== MODAL: TOLAK PEMBAYARAN ===== --}}
<div class="modal-overlay" id="modalTolak">
  <div class="modal-box">
    <div class="modal-header">
      <h3>Tolak Pembayaran</h3>
      <button type="button" class="modal-close"
        onclick="document.getElementById('modalTolak').classList.remove('show')">
        <i class="fa-solid fa-xmark"></i>
      </button>
    </div>
    <form method="POST" action="{{ route('admin.pembayaran.verifikasi', $selected->id) }}">
      @csrf
      @method('PATCH')
      <input type="hidden" name="status_pembayaran" value="ditolak" />
      <div class="modal-body">
        <div class="warning-box">
          <i class="fa-solid fa-triangle-exclamation"></i>
          <p>
            Apakah Anda yakin menolak pembayaran <strong>{{ $selected->no_invoice }}</strong>
            dari pasien <strong>{{ $selected->pasien->nama_lengkap ?? '-' }}</strong>?
            Pasien perlu mengulang proses pembayaran.
          </p>
        </div>
        <div class="form-group" style="margin-top:14px;">
          <label class="form-label">Alasan Penolakan <span class="required">*</span></label>
          <textarea name="catatan_admin" rows="3" class="form-input form-textarea"
            placeholder="Tulis alasan penolakan pembayaran..." required></textarea>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn-cancel"
          onclick="document.getElementById('modalTolak').classList.remove('show')">
          Batal
        </button>
        <button type="submit" class="btn-danger-submit">
          <i class="fa-solid fa-xmark"></i> Ya, Tolak
        </button>
      </div>
    </form>
  </div>
</div>
@endif

@endsection

@push('styles')
<style>
  /* =============================================
   CSS KHUSUS HALAMAN VERIFIKASI PEMBAYARAN
   ============================================= */

  /* Date range */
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

  /* Layout 2 kolom */
  .pendaftaran-layout {
    display: grid;
    grid-template-columns: 1fr;
    gap: 18px;
    align-items: start;
  }

  .pendaftaran-layout.has-detail {
    grid-template-columns: 1fr 400px;
  }

  .list-card-header {
    padding: 16px 20px 0;
  }

  .list-card-header h3 {
    font-size: 15px;
    font-weight: 600;
    color: #1E293B;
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

  .td-nominal {
    font-size: 13px;
    font-weight: 700;
    color: #1E293B;
    white-space: nowrap;
  }

  /* Badge pembayaran */
  .badge-pembayaran {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
  }

  .badge-pembayaran.menunggu {
    background: #FEF3C7;
    color: #D97706;
  }

  .badge-pembayaran.lunas {
    background: #DCFCE7;
    color: #16A34A;
  }

  .badge-pembayaran.ditolak {
    background: #FEE2E2;
    color: #DC2626;
  }

  .badge-pembayaran.sm {
    padding: 2px 8px;
    font-size: 10px;
  }

  /* Panel detail */
  .detail-panel {
    background: #fff;
    border-radius: 14px;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 200px);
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
    grid-template-columns: 140px 1fr;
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

  .kv-nominal {
    font-size: 15px;
    font-weight: 700;
    color: #1E293B;
  }

  .detail-pasien-box {
    display: flex;
    gap: 12px;
    background: #F8FAFC;
    border-radius: 10px;
    padding: 12px;
  }

  .detail-pasien-avatar {
    width: 40px;
    height: 40px;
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

  /* Bukti pembayaran */
  .bukti-preview {
    border-radius: 10px;
    overflow: hidden;
    border: 1px solid #E2E8F0;
    margin-top: 4px;
  }

  .bukti-img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    display: block;
    cursor: pointer;
    transition: opacity 0.15s;
  }

  .bukti-img:hover {
    opacity: 0.9;
  }

  .bukti-file {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    padding: 14px;
  }

  .bukti-file-icon {
    font-size: 28px;
    color: #EF4444;
    flex-shrink: 0;
  }

  .bukti-file-info {
    flex: 1;
  }

  .bukti-file-name {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
    margin-bottom: 4px;
  }

  .bukti-file-link {
    font-size: 12px;
    color: #2563EB;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 4px;
  }

  .bukti-file-link:hover {
    text-decoration: underline;
  }

  .bukti-empty {
    text-align: center;
    padding: 24px;
    color: #94A3B8;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
  }

  .bukti-empty p {
    font-size: 13px;
  }

  /* Tombol aksi panel */
  .detail-panel-actions {
    display: flex;
    flex-direction: column;
    gap: 8px;
    padding: 14px 18px;
    border-top: 1px solid #F1F5F9;
    flex-shrink: 0;
  }

  .btn-verifikasi {
    width: 100%;
    padding: 10px;
    background: #16A34A;
    color: #fff;
    border: none;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    font-family: 'Inter', sans-serif;
  }

  .btn-verifikasi:hover {
    background: #15803D;
  }

  .btn-batalkan {
    width: 100%;
    padding: 10px;
    background: #FEF2F2;
    color: #DC2626;
    border: 1px solid #FECACA;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    font-family: 'Inter', sans-serif;
  }

  .btn-batalkan:hover {
    background: #FEE2E2;
  }

  .btn-kembali {
    display: block;
    width: 100%;
    padding: 10px;
    background: #fff;
    color: #475569;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    text-align: center;
    transition: background 0.15s;
  }

  .btn-kembali:hover {
    background: #F8FAFC;
  }

  /* Modal */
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
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .btn-danger-submit:hover {
    background: #B91C1C;
  }

  /* Konfirmasi box */
  .konfirmasi-box {
    display: flex;
    gap: 14px;
    align-items: flex-start;
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    border-radius: 10px;
    padding: 16px;
  }

  .konfirmasi-title {
    font-size: 14px;
    font-weight: 600;
    color: #15803D;
    margin-bottom: 6px;
  }

  .konfirmasi-sub {
    font-size: 12px;
    color: #166534;
    line-height: 1.5;
  }

  /* Warning box */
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
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', function(e) {
      if (e.target === overlay) overlay.classList.remove('show');
    });
  });
</script>
@endpush
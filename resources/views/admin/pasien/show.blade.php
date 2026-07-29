@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('page-title', 'Data Pasien')

@section('breadcrumb')
<span class="bc-sep">/</span>
<a href="{{ route('admin.pasien.index') }}" class="bc-link">Data Pasien</a>
<span class="bc-sep">/</span>
<span class="bc-current">Detail Pasien</span>
@endsection

@section('content')

<div class="page-header">
  <div>
    <h2 class="page-title">Detail Pasien</h2>
    <p class="page-sub">Informasi lengkap pasien <strong>{{ $pasien->nama_lengkap }}</strong>.</p>
  </div>
  <div style="display:flex;gap:10px;">
    <a href="{{ route('admin.pasien.edit', $pasien->id) }}" class="btn-edit-header">
      <i class="fa-solid fa-pen"></i> Edit
    </a>
    <a href="{{ route('admin.pasien.index') }}" class="btn-back">
      <i class="fa-solid fa-arrow-left"></i> Kembali
    </a>
  </div>
</div>

<div class="detail-grid">

  {{-- ── KOLOM KIRI ── --}}
  <div class="detail-left">

    {{-- Kartu Profil --}}
    <div class="card-detail">
      <div class="profil-header">
        <div class="profil-avatar">
    <img
        src="{{ $pasien->user->foto_profil_url }}"
        alt="{{ $pasien->nama_lengkap }}">
</div>
        <div class="profil-info">
          <h3 class="profil-nama">{{ $pasien->nama_lengkap }}</h3>
          <p class="profil-nik">NIK: {{ $pasien->nik }}</p>
          @php
          $isAktif = $pasien->pendaftaranOnline()
          ->whereIn('status_pendaftaran',['menunggu','diperiksa','selesai'])->exists();
          @endphp
          <span class="badge-status-pasien {{ $isAktif ? 'aktif' : 'nonaktif' }}">
            {{ $isAktif ? 'Aktif' : 'Non Aktif' }}
          </span>
        </div>
      </div>

      <div class="detail-divider"></div>

      <div class="detail-info-list">
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-cake-candles"></i> Tanggal Lahir</span>
          <span class="detail-info-value">
            {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->isoFormat('D MMMM YYYY') }}
            ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} tahun)
          </span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-map-marker-alt"></i> Tempat Lahir</span>
          <span class="detail-info-value">{{ $pasien->tempat_lahir ?? '-' }}</span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-venus-mars"></i> Jenis Kelamin</span>
          <span class="detail-info-value">
            @if($pasien->jenis_kelamin === 'L')
            <span class="badge-jk laki"><i class="fa-solid fa-mars"></i> Laki-laki</span>
            @else
            <span class="badge-jk perempuan"><i class="fa-solid fa-venus"></i> Perempuan</span>
            @endif
          </span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-phone"></i> No. HP</span>
          <span class="detail-info-value">{{ $pasien->no_hp }}</span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-envelope"></i> Email</span>
          <span class="detail-info-value">{{ $pasien->user->email ?? '-' }}</span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-location-dot"></i> Alamat</span>
          <span class="detail-info-value">{{ $pasien->alamat }}</span>
        </div>
        <div class="detail-info-item">
          <span class="detail-info-label"><i class="fa-solid fa-calendar-plus"></i> Terdaftar Sejak</span>
          <span class="detail-info-value">
            {{ \Carbon\Carbon::parse($pasien->created_at)->isoFormat('D MMMM YYYY') }}
          </span>
        </div>
      </div>
    </div>

    {{-- Stat Ringkasan --}}
    <div class="card-detail" style="margin-top:18px;">
      <h4 class="card-detail-title">Ringkasan Aktivitas</h4>
      <div class="stat-mini-grid">
        <div class="stat-mini blue">
          <span class="stat-mini-value">{{ $pasien->pendaftaranOnline()->count() }}</span>
          <span class="stat-mini-label">Total Pendaftaran</span>
        </div>
        <div class="stat-mini green">
          <span class="stat-mini-value">
            {{ $pasien->pendaftaranOnline()->where('status_pendaftaran','selesai')->count() }}
          </span>
          <span class="stat-mini-label">Selesai</span>
        </div>
        <div class="stat-mini purple">
          <span class="stat-mini-value">{{ $pasien->rekamMedis()->count() }}</span>
          <span class="stat-mini-label">Rekam Medis</span>
        </div>
        <div class="stat-mini orange">
          <span class="stat-mini-value">
            {{ $pasien->pendaftaranOnline()->where('status_pembayaran','lunas')->count() }}
          </span>
          <span class="stat-mini-label">Pembayaran Lunas</span>
        </div>
      </div>
    </div>

  </div>{{-- /detail-left --}}

  {{-- ── KOLOM KANAN ── --}}
  <div class="detail-right">

    {{-- Tab navigasi --}}
    <div class="tab-nav">
      <button class="tab-btn active" onclick="switchTab(this, 'tab-pendaftaran')">
        <i class="fa-solid fa-clipboard-list"></i> Riwayat Pendaftaran
      </button>
      <button class="tab-btn" onclick="switchTab(this, 'tab-rekam')">
        <i class="fa-solid fa-file-medical"></i> Rekam Medis
      </button>
    </div>

    {{-- Tab: Riwayat Pendaftaran --}}
    <div id="tab-pendaftaran" class="tab-content active card-detail">
      <table class="table-detail">
        <thead>
          <tr>
            <th>Tanggal</th>
            <th>Dokter</th>
            <th>Metode</th>
            <th>Status Bayar</th>
            <th>Status Daftar</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pasien->pendaftaranOnline()->with(['dokter','jadwal'])->latest()->get() as $p)
          <tr>
            <td>{{ \Carbon\Carbon::parse($p->tanggal_daftar)->isoFormat('D MMM YYYY') }}</td>
            <td>dr. {{ $p->dokter->nama_lengkap ?? '-' }}</td>
            <td>{{ ucfirst($p->metode_pembayaran) }}</td>
            <td>
              @php $sb = $p->status_pembayaran; @endphp
              <span class="badge-mini {{ $sb === 'lunas' ? 'green' : ($sb === 'ditolak' ? 'red' : 'yellow') }}">
                {{ ucfirst($sb) }}
              </span>
            </td>
            <td>
              @php $sd = $p->status_pendaftaran; @endphp
              <span class="badge-mini {{ $sd === 'selesai' ? 'green' : ($sd === 'dibatalkan' ? 'red' : ($sd === 'diperiksa' ? 'blue' : 'yellow')) }}">
                {{ ucfirst($sd) }}
              </span>
            </td>
            <td>
              <a href="{{ route('admin.pendaftaran.show', $p->id) }}" class="btn-aksi view">
                <i class="fa-solid fa-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="6" class="empty-td">Belum ada riwayat pendaftaran.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{-- Tab: Rekam Medis --}}
    <div id="tab-rekam" class="tab-content card-detail" style="display:none;">
      <table class="table-detail">
        <thead>
          <tr>
            <th>Tanggal Periksa</th>
            <th>Dokter</th>
            <th>Diagnosa</th>
            <th>Tindakan</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pasien->rekamMedis()->with('dokter')->latest('tanggal_periksa')->get() as $rm)
          <tr>
            <td>{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->isoFormat('D MMM YYYY HH:mm') }}</td>
            <td>dr. {{ $rm->dokter->nama_lengkap ?? '-' }}</td>
            <td>{{ Str::limit($rm->diagnosa, 30) }}</td>
            <td>{{ Str::limit($rm->tindakan ?? '-', 25) }}</td>
            <td>
              <a href="{{ route('admin.rekam-medis.show', $rm->id) }}" class="btn-aksi view">
                <i class="fa-solid fa-eye"></i>
              </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="empty-td">Belum ada rekam medis.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>

  </div>{{-- /detail-right --}}
</div>

@endsection

@push('scripts')
<script>
  function switchTab(btn, tabId) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.tab-content').forEach(t => t.style.display = 'none');
    btn.classList.add('active');
    document.getElementById(tabId).style.display = 'block';
  }
</script>
@endpush

@push('styles')
<style>
.profil-avatar{
    width:80px;
    height:80px;
    border-radius:50%;
    overflow:hidden;
    background:#DBEAFE;
    flex-shrink:0;
}

.profil-avatar img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
</style>
@endpush
{{-- ============================================================
     resources/views/user/rekam-medis/index.blade.php
     ============================================================ --}}
@extends('layouts.user')

@section('title', 'Rekam Medis')
@section('page-title', 'Rekam Medis')

@push('styles')
<style>
  .rm-page {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
    max-width: 100%;
    overflow-x: hidden;
  }

  .rm-page .card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(15, 23, 42, .04);
    transition: box-shadow .2s;
  }

  /* ── Header profil ── */
  .rm-page .profile-card {
    padding: 22px;
    display: flex;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    background: linear-gradient(135deg, #FFFFFF 0%, #F8FAFF 100%);
  }

  .rm-page .avatar-lg{
    width:66px;
    height:66px;
    border-radius:50%;
    overflow:hidden;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg,#DBEAFE,#EDE9FE);
    color:#2563EB;
    font-size:23px;
    font-weight:700;
    flex-shrink:0;
}

.rm-page .avatar-lg img{
    width:100%;
    height:100%;
    object-fit:cover;
}

  .rm-page .profile-name {
    font-size: 17.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 4px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .rm-page .badge-pasien {
    background: #DBEAFE;
    color: #1D4ED8;
    font-size: 11.5px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
  }

  .rm-page .profile-meta {
    font-size: 13px;
    color: #64748B;
    margin: 0 0 7px;
  }

  .rm-page .profile-contact {
    font-size: 13px;
    color: #64748B;
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
  }

  .rm-page .profile-contact span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .rm-page .profile-contact i {
    color: #93A5BC;
    width: 12px;
  }

  .rm-page .stat-boxes {
    display: flex;
    gap: 12px;
    margin-left: auto;
    flex-wrap: wrap;
  }

  .rm-page .stat-box {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 16px;
    border-radius: 12px;
    background: #fff;
    border: 1px solid #EEF2F7;
    transition: transform .15s, box-shadow .15s;
  }

  .rm-page .stat-box:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(15, 23, 42, .06);
  }

  .rm-page .stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
  }

  .rm-page .stat-icon.blue {
    background: #DBEAFE;
    color: #2563EB;
  }

  .rm-page .stat-icon.green {
    background: #DCFCE7;
    color: #15803D;
  }

  .rm-page .stat-icon.amber {
    background: #FEF3C7;
    color: #B45309;
  }

  .rm-page .stat-label {
    font-size: 12px;
    color: #94A3B8;
  }

  .rm-page .stat-value {
    font-size: 16.5px;
    font-weight: 700;
    color: #0F172A;
  }

  /* ── Tabs ── */
  .rm-page .tabs {
    display: flex;
    gap: 24px;
    border-bottom: 1px solid #E2E8F0;
    padding: 0 4px;
  }

  .rm-page .tab-btn {
    background: none;
    border: none;
    padding: 12px 4px;
    font-size: 14.5px;
    font-weight: 600;
    color: #94A3B8;
    cursor: pointer;
    border-bottom: 2px solid transparent;
    margin-bottom: -1px;
    transition: color .15s;
  }

  .rm-page .tab-btn:hover {
    color: #475569;
  }

  .rm-page .tab-btn.active {
    color: #2563EB;
    border-bottom-color: #2563EB;
  }

  .rm-page .tab-panel {
    display: none;
  }

  .rm-page .tab-panel.active {
    display: block;
  }

  /* ── Layout 3 kolom ── */
  .rm-page .rm-layout {
    display: grid;
    grid-template-columns: 300px minmax(0, 1fr) 280px;
    gap: 20px;
    align-items: start;
    min-width: 0;
    max-width: 100%;
  }

  @media (max-width:1200px) {
    .rm-page .rm-layout {
      grid-template-columns: minmax(0, 1fr);
    }
  }

  /* ── Kolom kiri: pilih kunjungan ── */
  .rm-page .list-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    padding: 16px 16px 4px;
    display: flex;
    align-items: center;
    gap: 7px;
  }

  .rm-page .list-title i {
    color: #2563EB;
    font-size: 13px;
  }

  .rm-page .kunjungan-item {
    display: block;
    padding: 12px 16px;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    margin: 8px 16px;
    cursor: pointer;
    text-decoration: none;
    color: inherit;
    transition: .15s;
  }

  .rm-page .kunjungan-item:hover {
    border-color: #93C5FD;
    background: #F8FAFC;
    transform: translateX(2px);
  }

  .rm-page .kunjungan-item.active {
    border-color: #2563EB;
    background: #EFF6FF;
    box-shadow: 0 2px 8px rgba(37, 99, 235, .08);
  }

  .rm-page .kunjungan-date {
    font-size: 13.5px;
    font-weight: 600;
    color: #0F172A;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .rm-page .kunjungan-date i {
    color: #2563EB;
    font-size: 12px;
  }

  .rm-page .kunjungan-dokter {
    font-size: 12.5px;
    color: #64748B;
    margin: 4px 0 2px 20px;
  }

  .rm-page .kunjungan-keluhan {
    font-size: 12.5px;
    color: #94A3B8;
    margin-left: 20px;
  }

  .rm-page .badge-terbaru {
    display: inline-block;
    margin-left: 20px;
    margin-top: 6px;
    background: #DBEAFE;
    color: #1D4ED8;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 999px;
  }

  .rm-page .kunjungan-hidden {
    display: none;
  }

  .rm-page .btn-load-more {
    display: block;
    width: calc(100% - 32px);
    margin: 8px 16px 16px;
    padding: 10px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    color: #2563EB;
    font-size: 13.5px;
    font-weight: 600;
    cursor: pointer;
    text-align: center;
    transition: .15s;
  }

  .rm-page .btn-load-more:hover {
    background: #EFF6FF;
    border-color: #93C5FD;
  }

  /* ── Kolom tengah: detail ── */
  .rm-page .detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
  }

  .rm-page .detail-header h3 {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
    margin: 0;
  }

  .rm-page .btn-pdf {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #fff;
    border: 1px solid #93C5FD;
    color: #2563EB;
    padding: 7px 14px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: background .15s;
  }

  .rm-page .btn-pdf:hover {
    background: #EFF6FF;
  }

  .rm-page .detail-info-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
    padding: 18px 20px;
  }

  .rm-page .info-label {
    font-size: 12px;
    color: #94A3B8;
    margin-bottom: 3px;
  }

  .rm-page .info-value {
    font-size: 14px;
    font-weight: 600;
    color: #0F172A;
  }

  .rm-page .detail-section {
    padding: 0 20px 18px;
  }

  .rm-page .detail-section-title {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin: 0 0 8px;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .rm-page .detail-section-title i {
    color: #2563EB;
    font-size: 13px;
  }

  .rm-page .detail-section-body {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.6;
    white-space: pre-line;
    background: #F8FAFC;
    border-radius: 10px;
    padding: 12px 14px;
  }

  .rm-page .empty-detail {
    padding: 48px 20px;
    text-align: center;
    color: #94A3B8;
  }

  .rm-page .empty-detail i {
    font-size: 30px;
    display: block;
    margin-bottom: 10px;
    color: #CBD5E1;
  }

  /* ── Kolom kanan: resep ── */
  .rm-page .resep-title {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    padding: 16px 20px;
    border-bottom: 1px solid #F1F5F9;
    display: flex;
    align-items: center;
  }

  .rm-page .resep-body {
    padding: 14px 16px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .rm-page .resep-pill {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    background: #F8FAFC;
    border: 1px solid #F1F5F9;
    border-radius: 10px;
    padding: 10px 12px;
    font-size: 12.5px;
    color: #334155;
    line-height: 1.5;
  }

  .rm-page .resep-pill i {
    color: #16A34A;
    font-size: 12px;
    margin-top: 2px;
    flex-shrink: 0;
  }

  .rm-page .resep-empty {
    padding: 16px 20px;
    font-size: 13px;
    color: #94A3B8;
  }

  /* ── Ringkasan tab ── */
  .rm-page .ringkasan-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13.5px;
  }

  .rm-page .ringkasan-table thead th {
    text-align: left;
    padding: 12px 16px;
    background: #F8FAFC;
    color: #64748B;
    font-size: 12px;
    text-transform: uppercase;
    border-bottom: 1px solid #E2E8F0;
  }

  .rm-page .ringkasan-table tbody td {
    padding: 12px 16px;
    border-bottom: 1px solid #F1F5F9;
    color: #334155;
  }

  .rm-page .ringkasan-table tbody tr:hover td {
    background: #FAFBFF;
  }

  .rm-page .footer-note {
    text-align: right;
    font-size: 12.5px;
    color: #94A3B8;
    padding: 4px 4px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
  }
</style>
@endpush

@section('content')
<div class="rm-page">

  @php
  $namaWords = preg_split('/\s+/', trim($pasien->nama_lengkap ?? 'P'));
  $inisial = strtoupper(substr($namaWords[0] ?? 'P',0,1).substr($namaWords[1] ?? '',0,1));
  @endphp

  {{-- ══════════ HEADER PROFIL ══════════ --}}
  <div class="card profile-card">
    <div class="avatar-lg">
    @if($pasien->user)
        <img src="{{ $pasien->user->foto_profil_url }}"
            alt="{{ $pasien->nama_lengkap }}">
    @else
        {{ $inisial }}
    @endif
</div>
    <div>
      <p class="profile-name">
        {{ $pasien->nama_lengkap }}
        <span class="badge-pasien">Pasien</span>
      </p>
      <p class="profile-meta">
        {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->translatedFormat('d M Y') }}
        ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} Tahun)
        &nbsp;&middot;&nbsp;
        {{ $pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
      </p>
      <div class="profile-contact">
        <span><i class="fa-solid fa-phone"></i> {{ $pasien->no_hp }}</span>
        <span><i class="fa-solid fa-envelope"></i> {{ $pasien->user->email ?? '-' }}</span>
      </div>
    </div>

    <div class="stat-boxes">
      <div class="stat-box">
        <div class="stat-icon blue"><i class="fa-solid fa-calendar-days"></i></div>
        <div>
          <div class="stat-label">Total Kunjungan</div>
          <div class="stat-value">{{ $totalKunjungan }}</div>
        </div>
      </div>
      <div class="stat-box">
        <div class="stat-icon green"><i class="fa-solid fa-heart-pulse"></i></div>
        <div>
          <div class="stat-label">Riwayat Diagnosa</div>
          <div class="stat-value">{{ $riwayatPenyakit }}</div>
        </div>
      </div>
      <div class="stat-box">
        <div class="stat-icon amber"><i class="fa-solid fa-clock"></i></div>
        <div>
          <div class="stat-label">Terakhir Kunjungan</div>
          <div class="stat-value" style="font-size:13px;">
            {{ $terakhirKunjungan ? \Carbon\Carbon::parse($terakhirKunjungan->tanggal_periksa)->translatedFormat('d M Y') : '-' }}
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- ══════════ TABS ══════════ --}}
  <div class="tabs">
    <button type="button" class="tab-btn active" onclick="rmSwitchTab('riwayat', this)">Riwayat Kunjungan</button>
    <button type="button" class="tab-btn" onclick="rmSwitchTab('ringkasan', this)">Ringkasan Rekam Medis</button>
  </div>

  {{-- ══════════ TAB: RIWAYAT KUNJUNGAN ══════════ --}}
  <div class="tab-panel active" id="tab-riwayat">

    @if($rekamMedisList->isEmpty())
    <div class="card empty-detail">
      <i class="fa-regular fa-folder-open"></i>
      Belum ada riwayat rekam medis.
    </div>
    @else
    <div class="rm-layout">

      {{-- Kolom kiri: pilih kunjungan --}}
      <div class="card">
        <div class="list-title"><i class="fa-solid fa-list-check"></i> Pilih Kunjungan</div>
        @foreach($rekamMedisList as $i => $rm)
        <a href="{{ route('user.rekam-medis.index', ['kunjungan' => $rm->id]) }}"
          class="kunjungan-item {{ $i >= 5 ? 'kunjungan-hidden' : '' }} {{ $selected && $selected->id === $rm->id ? 'active' : '' }}">
          <div class="kunjungan-date">
            <i class="fa-regular fa-calendar"></i>
            {{ \Carbon\Carbon::parse($rm->tanggal_periksa)->translatedFormat('d M Y') }}
            &middot; {{ \Carbon\Carbon::parse($rm->tanggal_periksa)->format('H:i') }}
          </div>
          <div class="kunjungan-dokter">
            {{ $rm->dokter->nama_lengkap ?? '-' }} &middot; {{ $rm->dokter->spesialisasi ?? '-' }}
          </div>
          <div class="kunjungan-keluhan">{{ \Illuminate\Support\Str::limit($rm->keluhan, 30) }}</div>
          @if($i === 0)
          <span class="badge-terbaru">Terbaru</span>
          @endif
        </a>
        @endforeach

        @if($rekamMedisList->count() > 5)
        <button type="button" class="btn-load-more" onclick="rmLoadMore(this)">
          <i class="fa-solid fa-chevron-down"></i> Muat Lebih Banyak
        </button>
        @endif
      </div>

      {{-- Kolom tengah: detail --}}
      <div class="card">
        @if($selected)
        <div class="detail-header">
          <h3>Detail Rekam Medis</h3>
          <a href="{{ route('user.rekam-medis.pdf', $selected->id) }}" target="_blank" class="btn-pdf">
            <i class="fa-solid fa-download"></i> Download PDF
          </a>
        </div>

        <div class="detail-info-grid">
          <div>
            <div class="info-label">Tanggal Kunjungan</div>
            <div class="info-value">{{ \Carbon\Carbon::parse($selected->tanggal_periksa)->translatedFormat('d MMMM Y') }}</div>
          </div>
          <div>
            <div class="info-label">Dokter</div>
            <div class="info-value">{{ $selected->dokter->nama_lengkap ?? '-' }}</div>
          </div>
          <div>
            <div class="info-label">Waktu</div>
            <div class="info-value">{{ \Carbon\Carbon::parse($selected->tanggal_periksa)->format('H:i') }} WIB</div>
          </div>
          <div>
            <div class="info-label">Spesialisasi</div>
            <div class="info-value">{{ $selected->dokter->spesialisasi ?? '-' }}</div>
          </div>
        </div>

        <div class="detail-section">
          <div class="detail-section-title"><i class="fa-solid fa-comment-medical"></i> Keluhan Utama</div>
          <div class="detail-section-body">{{ $selected->keluhan ?: '-' }}</div>
        </div>

        <div class="detail-section">
          <div class="detail-section-title"><i class="fa-solid fa-stethoscope"></i> Diagnosis</div>
          <div class="detail-section-body">{{ $selected->diagnosa ?: '-' }}</div>
        </div>

        @if($selected->tindakan)
        <div class="detail-section">
          <div class="detail-section-title"><i class="fa-solid fa-kit-medical"></i> Tindakan</div>
          <div class="detail-section-body">{{ $selected->tindakan }}</div>
        </div>
        @endif

        @if($selected->catatan_dokter)
        <div class="detail-section">
          <div class="detail-section-title"><i class="fa-solid fa-note-sticky"></i> Catatan Dokter</div>
          <div class="detail-section-body">{{ $selected->catatan_dokter }}</div>
        </div>
        @endif
        @else
        <div class="empty-detail">
          <i class="fa-regular fa-file-lines"></i>
          Pilih salah satu kunjungan di sebelah kiri untuk melihat detailnya.
        </div>
        @endif
      </div>

      {{-- Kolom kanan: resep obat --}}
      <div class="card">
        <div class="resep-title"><i class="fa-solid fa-pills" style="color:#2563EB;margin-right:8px;"></i>Resep Obat</div>
        @if($selected && $selected->resep_obat)
        <div class="resep-body">
          @foreach(array_filter(array_map('trim', explode("\n", $selected->resep_obat))) as $baris)
          <div class="resep-pill">
            <i class="fa-solid fa-tag"></i>
            <span>{{ $baris }}</span>
          </div>
          @endforeach
        </div>
        @else
        <div class="resep-empty">Tidak ada resep obat untuk kunjungan ini.</div>
        @endif
      </div>

    </div>
    @endif
  </div>

  {{-- ══════════ TAB: RINGKASAN REKAM MEDIS ══════════ --}}
  <div class="tab-panel" id="tab-ringkasan">
    <div class="card">
      <div class="list-title" style="padding-bottom:12px;"><i class="fa-solid fa-table-list"></i> Ringkasan Seluruh Diagnosa</div>
      <div style="overflow-x:auto;">
        <table class="ringkasan-table">
          <thead>
            <tr>
              <th>Tanggal</th>
              <th>Dokter</th>
              <th>Diagnosis</th>
              <th>Tindakan</th>
            </tr>
          </thead>
          <tbody>
            @forelse($rekamMedisList as $rm)
            <tr>
              <td>{{ \Carbon\Carbon::parse($rm->tanggal_periksa)->translatedFormat('d M Y') }}</td>
              <td>{{ $rm->dokter->nama_lengkap ?? '-' }}</td>
              <td>{{ $rm->diagnosa ?: '-' }}</td>
              <td>{{ $rm->tindakan ?: '-' }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="4" style="text-align:center;color:#94A3B8;padding:24px;">Belum ada data.</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="footer-note"><i class="fa-solid fa-lock"></i> Data bersifat rahasia dan hanya untuk keperluan medis.</div>
</div>

<script>
  function rmSwitchTab(tab, btn) {
    document.querySelectorAll('.rm-page .tab-btn').forEach(b => b.classList.remove('active'));
    document.querySelectorAll('.rm-page .tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    document.getElementById('tab-' + tab).classList.add('active');
  }

  function rmLoadMore(btn) {
    document.querySelectorAll('.rm-page .kunjungan-hidden').forEach(el => el.classList.remove('kunjungan-hidden'));
    btn.remove();
  }
</script>
@endsection
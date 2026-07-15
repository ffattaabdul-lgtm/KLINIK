@extends('layouts.dokter')

@section('title', 'Riwayat Pemeriksaan')
@section('page-title', 'Riwayat Pemeriksaan')

@push('styles')
<style>
    .rw-header {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 20px;
    }

    .rw-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 4px;
    }

    .rw-header p {
        font-size: 13px;
        color: #64748B;
    }

    .btn-export {
        display: flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        padding: 10px 18px;
        background: #fff;
        color: #374151;
        border: 1.5px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-export:hover {
        background: #F8FAFC;
    }

    .rw-layout {
        display: grid;
        grid-template-columns: 1.7fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .rw-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
        flex-wrap: wrap;
    }

    .rw-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .rw-search input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #0F172A;
        background: #fff;
        outline: none;
    }

    .rw-search input:focus {
        border-color: #3B82F6;
    }

    .rw-search i {
        position: absolute;
        left: 13px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 14px;
    }

    .rw-select {
        padding: 10px 32px 10px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #374151;
        background: #fff;
        outline: none;
        cursor: pointer;
        min-width: 150px;
    }

    .rw-btn-toggle {
        padding: 10px 16px;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        background: #fff;
        color: #374151;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .rw-btn-toggle.active {
        background: #EFF6FF;
        border-color: #BFDBFE;
        color: #2563EB;
    }

    .rw-extra-filter {
        display: none;
        margin-bottom: 14px;
        gap: 10px;
        flex-wrap: wrap;
    }

    .rw-extra-filter.open {
        display: flex;
    }

    .rw-table-wrap {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .rw-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .rw-table thead tr {
        background: #F8FAFC;
        border-bottom: 1px solid #E2E8F0;
    }

    .rw-table th {
        padding: 12px 14px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        white-space: nowrap;
    }

    .rw-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
    }

    .rw-table tbody tr:last-child {
        border-bottom: none;
    }

    .rw-table tbody tr:hover {
        background: #F8FAFC;
    }

    .rw-table td {
        padding: 12px 14px;
        color: #1E293B;
        vertical-align: top;
    }

    .rw-pasien-cell {
        display: flex;
        align-items: center;
        gap: 10px;
        white-space: nowrap;
    }

    .rw-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #DBEAFE;
        color: #1D4ED8;
        font-size: 12px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .rw-nama {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .rw-meta {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 1px;
    }

    .rw-tanggal {
        white-space: nowrap;
    }

    .rw-jam {
        font-size: 11px;
        color: #94A3B8;
    }

    .rw-text-clip {
        max-width: 170px;
    }

    .rw-btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 14px;
        border-radius: 7px;
        border: 1px solid #BFDBFE;
        background: #EFF6FF;
        color: #2563EB;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
    }

    .rw-btn-detail:hover {
        background: #DBEAFE;
    }

    .rw-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 16px;
        border-top: 1px solid #E2E8F0;
        flex-wrap: wrap;
        gap: 10px;
    }

    .rw-footer-info {
        font-size: 12px;
        color: #64748B;
    }

    .rw-pagination {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .rw-page-btn {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 500;
        cursor: pointer;
        border: 1px solid #E2E8F0;
        color: #374151;
        text-decoration: none;
        background: #fff;
    }

    .rw-page-btn.active {
        background: #2563EB;
        color: #fff;
        border-color: #2563EB;
    }

    .rw-page-btn:hover:not(.active) {
        background: #F1F5F9;
    }

    .rw-page-dots {
        padding: 0 4px;
        color: #94A3B8;
        font-size: 13px;
    }

    .rw-per-page {
        padding: 8px 30px 8px 10px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 12px;
        color: #374151;
        background: #fff;
        outline: none;
        cursor: pointer;
    }

    /* Sidebar */
    .rw-side-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 16px;
    }

    .rw-side-header {
        padding: 16px 18px 8px;
        font-size: 16px;
        font-weight: 700;
        color: #0F172A;
    }

    .rw-ringkasan-item {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 18px;
    }

    .rw-ringkasan-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .rw-ringkasan-icon.blue {
        background: #DBEAFE;
        color: #2563EB;
    }

    .rw-ringkasan-icon.green {
        background: #DCFCE7;
        color: #16A34A;
    }

    .rw-ringkasan-icon.orange {
        background: #FEF3C7;
        color: #D97706;
    }

    .rw-ringkasan-icon.purple {
        background: #EDE9FE;
        color: #7C3AED;
    }

    .rw-ringkasan-label {
        font-size: 12px;
        color: #64748B;
        font-weight: 500;
    }

    .rw-ringkasan-value {
        font-size: 20px;
        font-weight: 700;
        color: #0F172A;
        line-height: 1.2;
    }

    .rw-side-spacer {
        height: 8px;
    }

    .rw-diagnosa-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 18px;
        font-size: 13px;
        color: #374151;
        border-top: 1px solid #F1F5F9;
    }

    .rw-diagnosa-item .badge-count {
        background: #EFF6FF;
        color: #2563EB;
        font-size: 12px;
        font-weight: 700;
        padding: 2px 10px;
        border-radius: 20px;
    }

    .rw-lihat-selengkapnya {
        display: block;
        text-align: center;
        padding: 12px;
        font-size: 12px;
        font-weight: 600;
        color: #2563EB;
        text-decoration: none;
        border-top: 1px solid #F1F5F9;
        cursor: pointer;
        background: none;
        width: 100%;
        border-left: none;
        border-right: none;
        border-bottom: none;
    }

    .rw-lihat-selengkapnya:hover {
        background: #F8FAFC;
    }

    .rw-info-box {
        display: flex;
        gap: 10px;
        background: #EFF6FF;
        border: 1px solid #DBEAFE;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 12px;
        color: #1E40AF;
        line-height: 1.5;
    }

    .rw-info-box i {
        color: #2563EB;
        margin-top: 2px;
    }

    /* Modal */
    .rw-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.5);
        z-index: 500;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .rw-modal-overlay.open {
        display: flex;
    }

    .rw-modal {
        background: #fff;
        border-radius: 14px;
        width: 100%;
        max-width: 480px;
        max-height: 88vh;
        overflow-y: auto;
    }

    .rw-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 22px;
        border-bottom: 1px solid #F1F5F9;
        position: sticky;
        top: 0;
        background: #fff;
    }

    .rw-modal-header h3 {
        font-size: 16px;
        font-weight: 700;
        color: #0F172A;
    }

    .rw-modal-close {
        background: none;
        border: none;
        font-size: 18px;
        color: #94A3B8;
        cursor: pointer;
    }

    .rw-modal-body {
        padding: 20px 22px;
    }

    .rw-view-row {
        display: flex;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px solid #F1F5F9;
        font-size: 13px;
    }

    .rw-view-row:last-child {
        border-bottom: none;
    }

    .rw-view-label {
        width: 130px;
        flex-shrink: 0;
        color: #64748B;
        font-weight: 600;
    }

    .rw-view-value {
        color: #0F172A;
    }

    @media (max-width: 1200px) {
        .rw-layout {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')

<div class="rw-header">
    <div>
        <h2>Riwayat Pemeriksaan Pasien</h2>
        <p>Lihat riwayat pemeriksaan pasien yang pernah Anda tangani.</p>
    </div>
    <a href="{{ route('dokter.riwayat-pemeriksaan.export', request()->query()) }}" class="btn-export">
        <i class="fa-solid fa-download"></i> Export Data
    </a>
</div>

<div class="rw-layout">
    {{-- ===================== KOLOM KIRI ===================== --}}
    <div>
        <form method="GET" action="{{ route('dokter.riwayat-pemeriksaan.index') }}" class="rw-toolbar" id="rwFilterForm">
            <div class="rw-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari nama pasien, diagnosis, atau keluhan..." value="{{ request('search') }}">
            </div>
            <select name="tanggal" class="rw-select" onchange="this.form.submit()">
                <option value="">Pilih Tanggal</option>
                <option value="hari_ini" {{ request('tanggal') == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                <option value="minggu_ini" {{ request('tanggal') == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="bulan_ini" {{ request('tanggal') == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
            </select>
            <select name="pasien_id" class="rw-select" onchange="this.form.submit()">
                <option value="">Semua Pasien</option>
                @foreach($daftarPasien as $p)
                <option value="{{ $p->id }}" {{ request('pasien_id') == $p->id ? 'selected' : '' }}>{{ $p->nama_lengkap }}</option>
                @endforeach
            </select>
            <select name="diagnosa" class="rw-select" onchange="this.form.submit()">
                <option value="">Semua Diagnosis</option>
                @foreach($daftarDiagnosa as $d)
                <option value="{{ $d }}" {{ request('diagnosa') == $d ? 'selected' : '' }}>{{ $d }}</option>
                @endforeach
            </select>
            <button type="button" class="rw-btn-toggle {{ request('urutan') ? 'active' : '' }}" onclick="document.getElementById('rwExtraFilter').classList.toggle('open')">
                <i class="fa-solid fa-filter"></i> Filter
            </button>
        </form>

        <div class="rw-extra-filter" id="rwExtraFilter">
            <select name="urutan" form="rwFilterForm" class="rw-select" onchange="this.form.submit()">
                <option value="terbaru" {{ request('urutan', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru Dulu</option>
                <option value="terlama" {{ request('urutan') == 'terlama' ? 'selected' : '' }}>Terlama Dulu</option>
            </select>
        </div>

        <div class="rw-table-wrap">
            <table class="rw-table">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Pasien</th>
                        <th>Tanggal Periksa</th>
                        <th>Keluhan</th>
                        <th>Diagnosis</th>
                        <th>Tindakan</th>
                        <th style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayat as $i => $rm)
                    @php
                    $inisial = collect(explode(' ', $rm->pasien->nama_lengkap))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                    $umur = \Carbon\Carbon::parse($rm->pasien->tanggal_lahir)->age;
                    $genderLabel = $rm->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
                    @endphp
                    <tr>
                        <td>{{ ($riwayat->currentPage() - 1) * $riwayat->perPage() + $i + 1 }}</td>
                        <td>
                            <div class="rw-pasien-cell">
                                <div class="rw-avatar">{{ $inisial }}</div>
                                <div>
                                    <div class="rw-nama">{{ $rm->pasien->nama_lengkap }}</div>
                                    <div class="rw-meta">{{ $umur }} Th &bull; {{ $genderLabel }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="rw-tanggal">
                            {{ $rm->tanggal_periksa->translatedFormat('d M Y') }}
                            <div class="rw-jam">{{ $rm->tanggal_periksa->format('H:i') }}</div>
                        </td>
                        <td class="rw-text-clip">{{ \Illuminate\Support\Str::limit($rm->keluhan, 35) }}</td>
                        <td class="rw-text-clip">{{ \Illuminate\Support\Str::limit($rm->diagnosa, 35) }}</td>
                        <td class="rw-text-clip">{{ \Illuminate\Support\Str::limit($rm->tindakan ?: '-', 35) }}</td>
                        <td>
                            <button type="button" class="rw-btn-detail" onclick='openViewModal(@json($rm))'>
                                <i class="fa-solid fa-eye"></i> Lihat Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:48px; color:#94A3B8;">
                            <i class="fa-solid fa-clock-rotate-left fa-2x" style="display:block; margin-bottom:10px;"></i>
                            Belum ada riwayat pemeriksaan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="rw-footer">
                <span class="rw-footer-info">
                    @if($riwayat->total() > 0)
                    Menampilkan {{ $riwayat->firstItem() }}-{{ $riwayat->lastItem() }} dari {{ $riwayat->total() }} data
                    @else
                    Tidak ada data
                    @endif
                </span>

                <div style="display:flex; align-items:center; gap:14px;">
                    @if($riwayat->hasPages())
                    <div class="rw-pagination">
                        @if($riwayat->onFirstPage())
                        <span class="rw-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-left"></i></span>
                        @else
                        <a href="{{ $riwayat->previousPageUrl() }}" class="rw-page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        @php $last = $riwayat->lastPage(); $curr = $riwayat->currentPage(); @endphp
                        @foreach(range(1, $last) as $page)
                        @if($page == 1 || $page == $last || abs($page - $curr) <= 1)
                            <a href="{{ $riwayat->url($page) }}" class="rw-page-btn {{ $page == $curr ? 'active' : '' }}">{{ $page }}</a>
                            @elseif(abs($page - $curr) == 2)
                            <span class="rw-page-dots">...</span>
                            @endif
                            @endforeach

                            @if($riwayat->hasMorePages())
                            <a href="{{ $riwayat->nextPageUrl() }}" class="rw-page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                            @else
                            <span class="rw-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-right"></i></span>
                            @endif
                    </div>
                    @endif

                    <form method="GET" action="{{ route('dokter.riwayat-pemeriksaan.index') }}">
                        @foreach(request()->except('per_page', 'page') as $key => $val)
                        <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <select name="per_page" class="rw-per-page" onchange="this.form.submit()">
                            <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 / halaman</option>
                            <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 / halaman</option>
                            <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 / halaman</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- ===================== KOLOM KANAN ===================== --}}
    <div>
        <div class="rw-side-card">
            <div class="rw-side-header">Ringkasan Riwayat</div>
            <div class="rw-ringkasan-item">
                <div class="rw-ringkasan-icon blue"><i class="fa-solid fa-file-medical"></i></div>
                <div>
                    <div class="rw-ringkasan-label">Total Pemeriksaan</div>
                    <div class="rw-ringkasan-value">{{ $totalPemeriksaan }}</div>
                </div>
            </div>
            <div class="rw-ringkasan-item">
                <div class="rw-ringkasan-icon green"><i class="fa-solid fa-stethoscope"></i></div>
                <div>
                    <div class="rw-ringkasan-label">Diagnosis Berbeda</div>
                    <div class="rw-ringkasan-value">{{ $diagnosisBerbeda }}</div>
                </div>
            </div>
            <div class="rw-ringkasan-item">
                <div class="rw-ringkasan-icon orange"><i class="fa-solid fa-user-doctor"></i></div>
                <div>
                    <div class="rw-ringkasan-label">Tindakan Dilakukan</div>
                    <div class="rw-ringkasan-value">{{ $tindakanDilakukan }}</div>
                </div>
            </div>
            <div class="rw-ringkasan-item">
                <div class="rw-ringkasan-icon purple"><i class="fa-solid fa-calendar-week"></i></div>
                <div>
                    <div class="rw-ringkasan-label">Rata-rata per Bulan</div>
                    <div class="rw-ringkasan-value">{{ $rataRataPerBulan }}</div>
                </div>
            </div>
            <div class="rw-side-spacer"></div>
        </div>

        <div class="rw-side-card">
            <div class="rw-side-header">5 Diagnosis Terbanyak</div>
            @forelse($diagnosaTerbanyak->take(5) as $idx => $d)
            <div class="rw-diagnosa-item">
                <span>{{ $idx + 1 }}. {{ $d->diagnosa }}</span>
                <span class="badge-count">{{ $d->jumlah }}</span>
            </div>
            @empty
            <div class="rw-diagnosa-item" style="color:#94A3B8;">Belum ada data.</div>
            @endforelse
            @if($diagnosaTerbanyak->count() > 5)
            <button type="button" class="rw-lihat-selengkapnya" onclick="openModal('rwDiagnosaModal')">
                Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i>
            </button>
            @endif
        </div>

        <div class="rw-info-box">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Informasi</strong><br>
                Data riwayat pemeriksaan mencakup semua pasien yang pernah Anda tangani. Gunakan filter untuk mencari data spesifik yang Anda butuhkan.
            </div>
        </div>
    </div>
</div>

{{-- ===================== MODAL DETAIL ===================== --}}
<div class="rw-modal-overlay" id="rwViewModal">
    <div class="rw-modal">
        <div class="rw-modal-header">
            <h3>Detail Pemeriksaan</h3>
            <button type="button" class="rw-modal-close" onclick="closeModal('rwViewModal')">&times;</button>
        </div>
        <div class="rw-modal-body" id="rwViewBody"></div>
    </div>
</div>

{{-- ===================== MODAL SEMUA DIAGNOSIS ===================== --}}
<div class="rw-modal-overlay" id="rwDiagnosaModal">
    <div class="rw-modal">
        <div class="rw-modal-header">
            <h3>Semua Diagnosis</h3>
            <button type="button" class="rw-modal-close" onclick="closeModal('rwDiagnosaModal')">&times;</button>
        </div>
        <div class="rw-modal-body">
            @foreach($diagnosaTerbanyak as $idx => $d)
            <div class="rw-diagnosa-item">
                <span>{{ $idx + 1 }}. {{ $d->diagnosa }}</span>
                <span class="badge-count">{{ $d->jumlah }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openModal(id) {
        document.getElementById(id).classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function openViewModal(rm) {
        const nama = rm.pasien ? rm.pasien.nama_lengkap : '-';
        const tgl = rm.tanggal_periksa ? rm.tanggal_periksa.replace('T', ' ').substring(0, 16) : '-';
        const rows = [
            ['Pasien', nama],
            ['Tanggal Periksa', tgl],
            ['Keluhan', rm.keluhan || '-'],
            ['Diagnosis', rm.diagnosa || '-'],
            ['Tindakan', rm.tindakan || '-'],
            ['Resep Obat', rm.resep_obat || '-'],
            ['Catatan Dokter', rm.catatan_dokter || '-'],
        ];
        let html = '';
        rows.forEach(function(r) {
            html += '<div class="rw-view-row"><div class="rw-view-label">' + r[0] + '</div><div class="rw-view-value">' + r[1] + '</div></div>';
        });
        document.getElementById('rwViewBody').innerHTML = html;
        openModal('rwViewModal');
    }

    document.querySelectorAll('.rw-modal-overlay').forEach(function(el) {
        el.addEventListener('click', function(e) {
            if (e.target === this) this.classList.remove('open');
        });
    });
</script>
@endpush

@endsection
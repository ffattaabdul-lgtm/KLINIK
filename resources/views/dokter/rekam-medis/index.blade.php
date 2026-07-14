@extends('layouts.dokter')

@section('title', 'Rekam Medis')
@section('page-title', 'Rekam Medis')

@push('styles')
<style>
.rm-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
.rm-header h2 { font-size: 22px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
.rm-header p  { font-size: 13px; color: #64748B; }
.btn-tambah-rm {
    display: flex; align-items: center; gap: 6px; white-space: nowrap;
    padding: 10px 18px; background: #2563EB; color: #fff;
    border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer;
}
.btn-tambah-rm:hover { background: #1D4ED8; }
.btn-tambah-rm:disabled { background: #CBD5E1; cursor: not-allowed; }

.rm-layout { display: grid; grid-template-columns: 1.7fr 1fr; gap: 20px; align-items: start; }

.rm-toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
.rm-search { position: relative; flex: 1; min-width: 220px; }
.rm-search input {
    width: 100%; padding: 10px 14px 10px 38px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #0F172A; background: #fff; outline: none;
}
.rm-search input:focus { border-color: #3B82F6; }
.rm-search i { position: absolute; left: 13px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px; }
.rm-select {
    padding: 10px 32px 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #374151; background: #fff; outline: none; cursor: pointer; min-width: 150px;
}
.rm-btn-toggle {
    padding: 10px 16px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff;
    color: #374151; font-size: 13px; font-weight: 500; cursor: pointer; display: flex; align-items: center; gap: 6px;
}
.rm-btn-toggle.active { background: #EFF6FF; border-color: #BFDBFE; color: #2563EB; }
.rm-extra-filter { display: none; margin-bottom: 14px; }
.rm-extra-filter.open { display: flex; gap: 10px; }

.rm-table-wrap { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; }
.rm-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.rm-table thead tr { background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
.rm-table th { padding: 12px 14px; text-align: left; font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap; }
.rm-table tbody tr { border-bottom: 1px solid #F1F5F9; }
.rm-table tbody tr:last-child { border-bottom: none; }
.rm-table tbody tr:hover { background: #F8FAFC; }
.rm-table td { padding: 12px 14px; color: #1E293B; vertical-align: top; }

.rm-pasien-cell { display: flex; align-items: center; gap: 10px; white-space: nowrap; }
.rm-avatar {
    width: 36px; height: 36px; border-radius: 50%; background: #DBEAFE; color: #1D4ED8;
    font-size: 12px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.rm-nama { font-size: 13px; font-weight: 600; color: #0F172A; }
.rm-meta { font-size: 11px; color: #94A3B8; margin-top: 1px; }
.rm-tanggal { white-space: nowrap; }
.rm-jam { font-size: 11px; color: #94A3B8; }
.rm-text-clip { max-width: 180px; }

.rm-aksi { display: flex; align-items: center; gap: 6px; white-space: nowrap; }
.rm-btn-aksi {
    width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center;
    border: 1px solid #E2E8F0; cursor: pointer; text-decoration: none; font-size: 13px; background: none;
}
.rm-btn-aksi.view { color: #2563EB; background: #EFF6FF; border-color: #BFDBFE; }
.rm-btn-aksi.edit { color: #D97706; background: #FFFBEB; border-color: #FDE68A; }
.rm-btn-aksi.del  { color: #DC2626; background: #FEF2F2; border-color: #FECACA; }
.rm-btn-aksi:hover { opacity: .75; }

.rm-footer { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-top: 1px solid #E2E8F0; flex-wrap: wrap; gap: 10px; }
.rm-footer-info { font-size: 12px; color: #64748B; }
.rm-pagination { display: flex; align-items: center; gap: 4px; }
.rm-page-btn {
    width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 7px;
    font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid #E2E8F0; color: #374151;
    text-decoration: none; background: #fff;
}
.rm-page-btn.active { background: #2563EB; color: #fff; border-color: #2563EB; }
.rm-page-btn:hover:not(.active) { background: #F1F5F9; }
.rm-page-dots { padding: 0 4px; color: #94A3B8; font-size: 13px; }
.rm-per-page { padding: 8px 30px 8px 10px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 12px; color: #374151; background: #fff; outline: none; cursor: pointer; }

/* Sidebar */
.rm-side-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
.rm-side-header { padding: 16px 18px 8px; font-size: 16px; font-weight: 700; color: #0F172A; }
.rm-ringkasan-item { display: flex; align-items: center; gap: 12px; padding: 10px 18px; }
.rm-ringkasan-icon { width: 40px; height: 40px; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.rm-ringkasan-icon.blue   { background: #DBEAFE; color: #2563EB; }
.rm-ringkasan-icon.green  { background: #DCFCE7; color: #16A34A; }
.rm-ringkasan-icon.orange { background: #FEF3C7; color: #D97706; }
.rm-ringkasan-icon.purple { background: #EDE9FE; color: #7C3AED; }
.rm-ringkasan-label { font-size: 12px; color: #64748B; font-weight: 500; }
.rm-ringkasan-value { font-size: 20px; font-weight: 700; color: #0F172A; line-height: 1.2; }
.rm-side-spacer { height: 8px; }

.rm-diagnosa-item { display: flex; align-items: center; justify-content: space-between; padding: 10px 18px; font-size: 13px; color: #374151; border-top: 1px solid #F1F5F9; }
.rm-diagnosa-item .badge-count { background: #EFF6FF; color: #2563EB; font-size: 12px; font-weight: 700; padding: 2px 10px; border-radius: 20px; }
.rm-lihat-selengkapnya { display: block; text-align: center; padding: 12px; font-size: 12px; font-weight: 600; color: #2563EB; text-decoration: none; border-top: 1px solid #F1F5F9; cursor: pointer; background: none; width: 100%; border-left: none; border-right: none; border-bottom: none; }
.rm-lihat-selengkapnya:hover { background: #F8FAFC; }

.rm-info-box { display: flex; gap: 10px; background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 12px; padding: 14px 16px; font-size: 12px; color: #1E40AF; line-height: 1.5; }
.rm-info-box i { color: #2563EB; margin-top: 2px; }

/* Modals */
.rm-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 500; align-items: center; justify-content: center; padding: 20px; }
.rm-modal-overlay.open { display: flex; }
.rm-modal { background: #fff; border-radius: 14px; width: 100%; max-width: 480px; max-height: 88vh; overflow-y: auto; }
.rm-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #F1F5F9; position: sticky; top: 0; background: #fff; }
.rm-modal-header h3 { font-size: 16px; font-weight: 700; color: #0F172A; }
.rm-modal-close { background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; }
.rm-modal-body { padding: 20px 22px; display: flex; flex-direction: column; gap: 14px; }
.rm-field label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
.rm-field input, .rm-field textarea, .rm-field select {
    width: 100%; padding: 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #0F172A; outline: none; font-family: inherit;
}
.rm-field input:focus, .rm-field textarea:focus { border-color: #3B82F6; }
.rm-modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #F1F5F9; position: sticky; bottom: 0; background: #fff; }
.rm-btn-cancel { padding: 9px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; }
.rm-btn-save   { padding: 9px 18px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
.rm-btn-save:hover { background: #1D4ED8; }

.rm-antrian-list { display: flex; flex-direction: column; gap: 8px; max-height: 340px; overflow-y: auto; }
.rm-antrian-item { display: flex; align-items: center; gap: 12px; padding: 12px; border: 1px solid #E2E8F0; border-radius: 10px; cursor: pointer; }
.rm-antrian-item:hover { border-color: #93C5FD; background: #F8FAFC; }
.rm-antrian-item input[type=radio] { width: 16px; height: 16px; accent-color: #2563EB; }
.rm-antrian-no { font-size: 11px; font-weight: 700; color: #2563EB; background: #DBEAFE; padding: 2px 8px; border-radius: 6px; }
.rm-antrian-empty { text-align: center; padding: 30px; color: #94A3B8; font-size: 13px; }

.rm-view-row { display: flex; gap: 10px; padding: 8px 0; border-bottom: 1px solid #F1F5F9; font-size: 13px; }
.rm-view-row:last-child { border-bottom: none; }
.rm-view-label { width: 130px; flex-shrink: 0; color: #64748B; font-weight: 600; }
.rm-view-value { color: #0F172A; }

@media (max-width: 1200px) { .rm-layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

<div class="rm-header">
    <div>
        <h2>Data Rekam Medis</h2>
        <p>Kelola dan lihat data rekam medis pasien Anda.</p>
    </div>
    <button type="button" class="btn-tambah-rm" onclick="openPilihPasienModal()">
        <i class="fa-solid fa-plus"></i> Tambah Rekam Medis
    </button>
</div>

<div class="rm-layout">
    {{-- ===================== KOLOM KIRI ===================== --}}
    <div>
        <form method="GET" action="{{ route('dokter.rekam-medis.index') }}" class="rm-toolbar" id="rmFilterForm">
            <div class="rm-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari nama pasien, diagnosa, atau keluhan..." value="{{ request('search') }}">
            </div>
            <select name="tanggal" class="rm-select" onchange="this.form.submit()">
                <option value="">Semua Tanggal</option>
                <option value="hari_ini" {{ request('tanggal') == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                <option value="minggu_ini" {{ request('tanggal') == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                <option value="bulan_ini" {{ request('tanggal') == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
            </select>
            <button type="button" class="rm-btn-toggle {{ request('urutan') ? 'active' : '' }}" onclick="document.getElementById('rmExtraFilter').classList.toggle('open')">
                <i class="fa-solid fa-filter"></i> Filter Lainnya
            </button>
        </form>

        <div class="rm-extra-filter" id="rmExtraFilter">
            <select name="urutan" form="rmFilterForm" class="rm-select" onchange="this.form.submit()">
                <option value="terbaru" {{ request('urutan', 'terbaru') == 'terbaru' ? 'selected' : '' }}>Terbaru Dulu</option>
                <option value="terlama" {{ request('urutan') == 'terlama' ? 'selected' : '' }}>Terlama Dulu</option>
            </select>
        </div>

        <div class="rm-table-wrap">
            <table class="rm-table">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Pasien</th>
                        <th>Tanggal Periksa</th>
                        <th>Keluhan</th>
                        <th>Diagnosa</th>
                        <th style="width:96px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis as $i => $rm)
                        @php
                            $inisial = collect(explode(' ', $rm->pasien->nama_lengkap))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
                            $umur = \Carbon\Carbon::parse($rm->pasien->tanggal_lahir)->age;
                            $genderLabel = $rm->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
                        @endphp
                        <tr>
                            <td>{{ ($rekamMedis->currentPage() - 1) * $rekamMedis->perPage() + $i + 1 }}</td>
                            <td>
                                <div class="rm-pasien-cell">
                                    <div class="rm-avatar">{{ $inisial }}</div>
                                    <div>
                                        <div class="rm-nama">{{ $rm->pasien->nama_lengkap }}</div>
                                        <div class="rm-meta">{{ $umur }} Th &bull; {{ $genderLabel }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="rm-tanggal">
                                {{ $rm->tanggal_periksa->translatedFormat('d M Y') }}
                                <div class="rm-jam">{{ $rm->tanggal_periksa->format('H:i') }}</div>
                            </td>
                            <td class="rm-text-clip">{{ \Illuminate\Support\Str::limit($rm->keluhan, 40) }}</td>
                            <td class="rm-text-clip">{{ \Illuminate\Support\Str::limit($rm->diagnosa, 40) }}</td>
                            <td>
                                <div class="rm-aksi">
                                    <button type="button" class="rm-btn-aksi view" title="Lihat"
                                        onclick='openViewModal(@json($rm))'>
                                        <i class="fa-solid fa-eye"></i>
                                    </button>
                                    <button type="button" class="rm-btn-aksi edit" title="Edit"
                                        onclick='openEditModal(@json($rm))'>
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="{{ route('dokter.rekam-medis.destroy', $rm->id) }}"
                                          onsubmit="return confirm('Yakin hapus rekam medis ini? Status pendaftaran akan dikembalikan menjadi diperiksa.')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rm-btn-aksi del" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:48px; color:#94A3B8;">
                                <i class="fa-solid fa-file-medical fa-2x" style="display:block; margin-bottom:10px;"></i>
                                Belum ada data rekam medis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="rm-footer">
                <span class="rm-footer-info">
                    @if($rekamMedis->total() > 0)
                        Menampilkan {{ $rekamMedis->firstItem() }}-{{ $rekamMedis->lastItem() }} dari {{ $rekamMedis->total() }} data
                    @else
                        Tidak ada data
                    @endif
                </span>

                <div style="display:flex; align-items:center; gap:14px;">
                    @if($rekamMedis->hasPages())
                    <div class="rm-pagination">
                        @if($rekamMedis->onFirstPage())
                            <span class="rm-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-left"></i></span>
                        @else
                            <a href="{{ $rekamMedis->previousPageUrl() }}" class="rm-page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                        @endif

                        @php $last = $rekamMedis->lastPage(); $curr = $rekamMedis->currentPage(); @endphp
                        @foreach(range(1, $last) as $page)
                            @if($page == 1 || $page == $last || abs($page - $curr) <= 1)
                                <a href="{{ $rekamMedis->url($page) }}" class="rm-page-btn {{ $page == $curr ? 'active' : '' }}">{{ $page }}</a>
                            @elseif(abs($page - $curr) == 2)
                                <span class="rm-page-dots">...</span>
                            @endif
                        @endforeach

                        @if($rekamMedis->hasMorePages())
                            <a href="{{ $rekamMedis->nextPageUrl() }}" class="rm-page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                        @else
                            <span class="rm-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-right"></i></span>
                        @endif
                    </div>
                    @endif

                    <form method="GET" action="{{ route('dokter.rekam-medis.index') }}">
                        @foreach(request()->except('per_page', 'page') as $key => $val)
                            <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                        @endforeach
                        <select name="per_page" class="rm-per-page" onchange="this.form.submit()">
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
        <div class="rm-side-card">
            <div class="rm-side-header">Ringkasan Rekam Medis</div>
            <div class="rm-ringkasan-item">
                <div class="rm-ringkasan-icon blue"><i class="fa-solid fa-file-medical"></i></div>
                <div>
                    <div class="rm-ringkasan-label">Total Rekam Medis</div>
                    <div class="rm-ringkasan-value">{{ $totalRekamMedis }}</div>
                </div>
            </div>
            <div class="rm-ringkasan-item">
                <div class="rm-ringkasan-icon green"><i class="fa-solid fa-calendar-check"></i></div>
                <div>
                    <div class="rm-ringkasan-label">Rekam Medis Bulan Ini</div>
                    <div class="rm-ringkasan-value">{{ $bulanIni }}</div>
                </div>
            </div>
            <div class="rm-ringkasan-item">
                <div class="rm-ringkasan-icon orange"><i class="fa-solid fa-user-injured"></i></div>
                <div>
                    <div class="rm-ringkasan-label">Pasien dengan Rekam Medis</div>
                    <div class="rm-ringkasan-value">{{ $pasienUnik }}</div>
                </div>
            </div>
            <div class="rm-ringkasan-item">
                <div class="rm-ringkasan-icon purple"><i class="fa-solid fa-clock"></i></div>
                <div>
                    <div class="rm-ringkasan-label">Pemeriksaan Hari Ini</div>
                    <div class="rm-ringkasan-value">{{ $hariIni }}</div>
                </div>
            </div>
            <div class="rm-side-spacer"></div>
        </div>

        <div class="rm-side-card">
            <div class="rm-side-header">Diagnosa Terbanyak</div>
            @forelse($diagnosaTerbanyak->take(5) as $idx => $d)
                <div class="rm-diagnosa-item">
                    <span>{{ $idx + 1 }}. {{ $d->diagnosa }}</span>
                    <span class="badge-count">{{ $d->jumlah }}</span>
                </div>
            @empty
                <div class="rm-diagnosa-item" style="color:#94A3B8;">Belum ada data.</div>
            @endforelse
            @if($diagnosaTerbanyak->count() > 5)
                <button type="button" class="rm-lihat-selengkapnya" onclick="openDiagnosaModal()">
                    Lihat Selengkapnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            @endif
        </div>

        <div class="rm-info-box">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Informasi</strong><br>
                Rekam medis berisi catatan pemeriksaan, diagnosa, tindakan, dan pengobatan pasien. Pastikan data diisi dengan lengkap dan akurat.
            </div>
        </div>
    </div>
</div>

{{-- ===================== MODAL 1: PILIH PASIEN DARI ANTRIAN ===================== --}}
<div class="rm-modal-overlay" id="rmPilihModal">
    <div class="rm-modal">
        <div class="rm-modal-header">
            <h3>Pilih Pasien dari Antrian Hari Ini</h3>
            <button type="button" class="rm-modal-close" onclick="closeModal('rmPilihModal')">&times;</button>
        </div>
        <div class="rm-modal-body">
            <div class="rm-antrian-list">
                @forelse($antrianHariIni as $a)
                    <label class="rm-antrian-item" onclick="pilihAntrian({{ $a->id }}, '{{ addslashes($a->pasien->nama_lengkap) }}')">
                        <input type="radio" name="antrian_pilih">
                        <span class="rm-antrian-no">{{ $a->nomor_antrian ?? '-' }}</span>
                        <div>
                            <div class="rm-nama">{{ $a->pasien->nama_lengkap }}</div>
                            <div class="rm-meta">{{ ucfirst($a->status_pendaftaran) }}</div>
                        </div>
                    </label>
                @empty
                    <div class="rm-antrian-empty">
                        <i class="fa-solid fa-calendar-xmark fa-2x" style="display:block; margin-bottom:8px;"></i>
                        Tidak ada antrian pasien hari ini yang belum diisi rekam medisnya.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- ===================== MODAL 2: FORM TAMBAH / EDIT REKAM MEDIS ===================== --}}
<div class="rm-modal-overlay" id="rmFormModal">
    <div class="rm-modal">
        <div class="rm-modal-header">
            <h3 id="rmFormTitle">Tambah Rekam Medis</h3>
            <button type="button" class="rm-modal-close" onclick="closeModal('rmFormModal')">&times;</button>
        </div>
        <form id="rmForm" method="POST" action="{{ route('dokter.rekam-medis.store') }}">
            @csrf
            <div id="rmMethodField"></div>
            <input type="hidden" name="pendaftaran_id" id="rmPendaftaranId">
            <div class="rm-modal-body">
                <div class="rm-field" id="rmPasienInfoWrap" style="display:none;">
                    <label>Pasien</label>
                    <input type="text" id="rmPasienInfo" disabled>
                </div>
                <div class="rm-field">
                    <label>Keluhan</label>
                    <textarea name="keluhan" id="rmKeluhan" rows="2" required></textarea>
                </div>
                <div class="rm-field">
                    <label>Diagnosa</label>
                    <textarea name="diagnosa" id="rmDiagnosa" rows="2" required></textarea>
                </div>
                <div class="rm-field">
                    <label>Tindakan</label>
                    <textarea name="tindakan" id="rmTindakan" rows="2"></textarea>
                </div>
                <div class="rm-field">
                    <label>Resep Obat</label>
                    <textarea name="resep_obat" id="rmResepObat" rows="2"></textarea>
                </div>
                <div class="rm-field">
                    <label>Catatan Dokter</label>
                    <textarea name="catatan_dokter" id="rmCatatanDokter" rows="2"></textarea>
                </div>
            </div>
            <div class="rm-modal-footer">
                <button type="button" class="rm-btn-cancel" onclick="closeModal('rmFormModal')">Batal</button>
                <button type="submit" class="rm-btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- ===================== MODAL 3: LIHAT DETAIL (READ-ONLY) ===================== --}}
<div class="rm-modal-overlay" id="rmViewModal">
    <div class="rm-modal">
        <div class="rm-modal-header">
            <h3>Detail Rekam Medis</h3>
            <button type="button" class="rm-modal-close" onclick="closeModal('rmViewModal')">&times;</button>
        </div>
        <div class="rm-modal-body" id="rmViewBody"></div>
    </div>
</div>

{{-- ===================== MODAL 4: SEMUA DIAGNOSA ===================== --}}
<div class="rm-modal-overlay" id="rmDiagnosaModal">
    <div class="rm-modal">
        <div class="rm-modal-header">
            <h3>Semua Diagnosa</h3>
            <button type="button" class="rm-modal-close" onclick="closeModal('rmDiagnosaModal')">&times;</button>
        </div>
        <div class="rm-modal-body">
            @foreach($diagnosaTerbanyak as $idx => $d)
                <div class="rm-diagnosa-item">
                    <span>{{ $idx + 1 }}. {{ $d->diagnosa }}</span>
                    <span class="badge-count">{{ $d->jumlah }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>

@push('scripts')
<script>
const rmStoreUrl  = "{{ route('dokter.rekam-medis.store') }}";
const rmUpdateUrl = "{{ route('dokter.rekam-medis.update', ['rekamMedis' => '__ID__']) }}";

function openModal(id) { document.getElementById(id).classList.add('open'); }
function closeModal(id) { document.getElementById(id).classList.remove('open'); }

function openPilihPasienModal() { openModal('rmPilihModal'); }

function pilihAntrian(pendaftaranId, namaPasien) {
    closeModal('rmPilihModal');
    document.getElementById('rmFormTitle').textContent = 'Tambah Rekam Medis';
    document.getElementById('rmForm').action = rmStoreUrl;
    document.getElementById('rmMethodField').innerHTML = '';
    document.getElementById('rmPendaftaranId').value = pendaftaranId;
    document.getElementById('rmPasienInfoWrap').style.display = 'block';
    document.getElementById('rmPasienInfo').value = namaPasien;
    document.getElementById('rmKeluhan').value = '';
    document.getElementById('rmDiagnosa').value = '';
    document.getElementById('rmTindakan').value = '';
    document.getElementById('rmResepObat').value = '';
    document.getElementById('rmCatatanDokter').value = '';
    openModal('rmFormModal');
}

function openEditModal(rm) {
    document.getElementById('rmFormTitle').textContent = 'Edit Rekam Medis';
    document.getElementById('rmForm').action = rmUpdateUrl.replace('__ID__', rm.id);
    document.getElementById('rmMethodField').innerHTML = '@method('PUT')';
    document.getElementById('rmPendaftaranId').value = '';
    document.getElementById('rmPasienInfoWrap').style.display = 'block';
    document.getElementById('rmPasienInfo').value = rm.pasien ? rm.pasien.nama_lengkap : '';
    document.getElementById('rmKeluhan').value = rm.keluhan || '';
    document.getElementById('rmDiagnosa').value = rm.diagnosa || '';
    document.getElementById('rmTindakan').value = rm.tindakan || '';
    document.getElementById('rmResepObat').value = rm.resep_obat || '';
    document.getElementById('rmCatatanDokter').value = rm.catatan_dokter || '';
    openModal('rmFormModal');
}

function openViewModal(rm) {
    const nama = rm.pasien ? rm.pasien.nama_lengkap : '-';
    const tgl = rm.tanggal_periksa ? rm.tanggal_periksa.replace('T', ' ').substring(0, 16) : '-';
    const rows = [
        ['Pasien', nama],
        ['Tanggal Periksa', tgl],
        ['Keluhan', rm.keluhan || '-'],
        ['Diagnosa', rm.diagnosa || '-'],
        ['Tindakan', rm.tindakan || '-'],
        ['Resep Obat', rm.resep_obat || '-'],
        ['Catatan Dokter', rm.catatan_dokter || '-'],
    ];
    let html = '';
    rows.forEach(function (r) {
        html += '<div class="rm-view-row"><div class="rm-view-label">' + r[0] + '</div><div class="rm-view-value">' + r[1] + '</div></div>';
    });
    document.getElementById('rmViewBody').innerHTML = html;
    openModal('rmViewModal');
}

function openDiagnosaModal() { openModal('rmDiagnosaModal'); }

document.querySelectorAll('.rm-modal-overlay').forEach(function (el) {
    el.addEventListener('click', function (e) {
        if (e.target === this) this.classList.remove('open');
    });
});

// Auto-buka modal edit kalau datang dari dashboard (?edit=ID)
@if(request('edit'))
    (function () {
        const targetId = {{ (int) request('edit') }};
        const rows = @json($rekamMedis->items());
        const found = rows.find(r => r.id === targetId);
        if (found) { openEditModal(found); }
    })();
@endif
</script>
@endpush

@endsection
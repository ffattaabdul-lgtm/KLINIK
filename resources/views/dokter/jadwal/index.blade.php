@extends('layouts.dokter')

@section('title', 'Jadwal Praktik')
@section('page-title', 'Jadwal Praktik Dokter')

@push('styles')
<style>
.jp-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
.jp-header h2 { font-size: 22px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
.jp-header p  { font-size: 13px; color: #64748B; }
.btn-tambah-jadwal {
    display: flex; align-items: center; gap: 6px; white-space: nowrap;
    padding: 10px 18px; background: #2563EB; color: #fff;
    border: none; border-radius: 8px; font-size: 13px;
    font-weight: 600; cursor: pointer;
}
.btn-tambah-jadwal:hover { background: #1D4ED8; }

.jp-layout { display: grid; grid-template-columns: 1.7fr 1fr; gap: 20px; align-items: start; }

.jp-toolbar { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; flex-wrap: wrap; }
.jp-select {
    padding: 9px 32px 9px 12px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #374151; background: #fff; outline: none; cursor: pointer; min-width: 150px;
}
.jp-search { position: relative; flex: 1; min-width: 180px; }
.jp-search input {
    width: 100%; padding: 9px 14px 9px 38px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #0F172A; background: #fff; outline: none;
}
.jp-search input:focus { border-color: #3B82F6; }
.jp-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #94A3B8; font-size: 14px; }

.jp-table-wrap { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; }
.jp-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.jp-table thead tr { background: #F8FAFC; border-bottom: 1px solid #E2E8F0; }
.jp-table th { padding: 12px 14px; text-align: left; font-size: 12px; font-weight: 600; color: #64748B; white-space: nowrap; }
.jp-table tbody tr { border-bottom: 1px solid #F1F5F9; }
.jp-table tbody tr:last-child { border-bottom: none; }
.jp-table tbody tr:hover { background: #F8FAFC; }
.jp-table td { padding: 12px 14px; color: #1E293B; vertical-align: middle; }
.jp-table td.muted { color: #94A3B8; }

.jp-badge { display: inline-flex; align-items: center; gap: 4px; padding: 3px 12px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.jp-badge.aktif    { background: #DCFCE7; color: #15803D; }
.jp-badge.nonaktif { background: #FEF3C7; color: #B45309; }
.jp-badge.libur    { background: #F1F5F9; color: #64748B; }

.jp-aksi { display: flex; align-items: center; gap: 6px; }
.jp-btn-aksi {
    width: 30px; height: 30px; border-radius: 6px; display: flex; align-items: center; justify-content: center;
    border: 1px solid #E2E8F0; cursor: pointer; text-decoration: none; font-size: 13px; background: none;
}
.jp-btn-aksi.edit { color: #2563EB; background: #EFF6FF; border-color: #BFDBFE; }
.jp-btn-aksi.del  { color: #DC2626; background: #FEF2F2; border-color: #FECACA; }
.jp-btn-aksi.add  { color: #16A34A; background: #F0FDF4; border-color: #BBF7D0; }
.jp-btn-aksi:hover { opacity: .75; }

.jp-footer { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px; border-top: 1px solid #E2E8F0; }
.jp-footer-info { font-size: 12px; color: #64748B; }
.jp-pagination { display: flex; align-items: center; gap: 4px; }
.jp-page-btn {
    width: 32px; height: 32px; display: flex; align-items: center; justify-content: center; border-radius: 7px;
    font-size: 13px; font-weight: 500; cursor: pointer; border: 1px solid #E2E8F0; color: #374151;
    text-decoration: none; background: #fff;
}
.jp-page-btn.active { background: #2563EB; color: #fff; border-color: #2563EB; }
.jp-page-btn:hover:not(.active) { background: #F1F5F9; }

/* Sidebar cards */
.jp-side-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; overflow: hidden; margin-bottom: 16px; }
.jp-side-header { padding: 14px 16px; border-bottom: 1px solid #E2E8F0; font-size: 14px; font-weight: 700; color: #0F172A; }
.jp-cal-nav { display: flex; align-items: center; justify-content: space-between; padding: 14px 16px 8px; }
.jp-cal-nav a { color: #64748B; font-size: 14px; text-decoration: none; }
.jp-cal-nav a:hover { color: #2563EB; }
.jp-cal-month { font-size: 13px; font-weight: 700; color: #0F172A; }
.jp-cal-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 2px; text-align: center; padding: 0 12px 14px; }
.jp-cal-dow { font-size: 10px; font-weight: 700; color: #94A3B8; padding: 4px 0; }
.jp-cal-day { position: relative; aspect-ratio: 1; display: flex; align-items: center; justify-content: center; border-radius: 7px; font-size: 12px; color: #374151; }
.jp-cal-day.muted { color: #CBD5E1; }
.jp-cal-day.today { background: #2563EB; color: #fff; font-weight: 700; }
.jp-cal-day .dot { position: absolute; bottom: 3px; width: 4px; height: 4px; border-radius: 50%; background: #2563EB; }
.jp-cal-day.today .dot { background: #fff; }

.jp-ringkasan-item { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #F1F5F9; }
.jp-ringkasan-item:last-child { border-bottom: none; }
.jp-ringkasan-icon {
    width: 34px; height: 34px; border-radius: 9px; display: flex; align-items: center; justify-content: center;
    font-size: 14px; flex-shrink: 0;
}
.jp-ringkasan-icon.blue   { background: #DBEAFE; color: #2563EB; }
.jp-ringkasan-icon.orange { background: #FEF3C7; color: #D97706; }
.jp-ringkasan-icon.gray   { background: #F1F5F9; color: #64748B; }
.jp-ringkasan-icon.green  { background: #DCFCE7; color: #16A34A; }
.jp-ringkasan-label { flex: 1; font-size: 12px; color: #475569; font-weight: 500; }
.jp-ringkasan-value { font-size: 14px; font-weight: 700; color: #0F172A; }

.jp-info-box { display: flex; gap: 10px; background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 12px; padding: 14px 16px; font-size: 12px; color: #1E40AF; line-height: 1.5; }
.jp-info-box i { color: #2563EB; margin-top: 2px; }

/* Modal */
.jp-modal-overlay {
    display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5);
    z-index: 500; align-items: center; justify-content: center; padding: 20px;
}
.jp-modal-overlay.open { display: flex; }
.jp-modal { background: #fff; border-radius: 14px; width: 100%; max-width: 420px; overflow: hidden; }
.jp-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #F1F5F9; }
.jp-modal-header h3 { font-size: 16px; font-weight: 700; color: #0F172A; }
.jp-modal-close { background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; }
.jp-modal-body { padding: 20px 22px; display: flex; flex-direction: column; gap: 14px; }
.jp-field label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
.jp-field select, .jp-field input {
    width: 100%; padding: 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px;
    font-size: 13px; color: #0F172A; outline: none;
}
.jp-field select:focus, .jp-field input:focus { border-color: #3B82F6; }
.jp-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.jp-modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #F1F5F9; }
.jp-btn-cancel { padding: 9px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; }
.jp-btn-save   { padding: 9px 18px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
.jp-btn-save:hover { background: #1D4ED8; }

@media (max-width: 1200px) { .jp-layout { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

<div class="jp-header">
    <div>
        <h2>Jadwal Praktik Dokter</h2>
        <p>Kelola jadwal praktik dan waktu layanan Anda.</p>
    </div>
    <button type="button" class="btn-tambah-jadwal" onclick="openTambahModal()">
        <i class="fa-solid fa-plus"></i> Tambah Jadwal
    </button>
</div>

<div class="jp-layout">
    {{-- ===================== KOLOM KIRI ===================== --}}
    <div>
        <form method="GET" action="{{ route('dokter.jadwal.index') }}" class="jp-toolbar">
            <select name="hari" class="jp-select" onchange="this.form.submit()">
                <option value="">Semua Hari</option>
                @foreach($hariList as $hari)
                    <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                @endforeach
            </select>

            <select name="status" class="jp-select" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') == 'nonaktif' ? 'selected' : '' }}>Tidak Aktif</option>
            </select>

            <div class="jp-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input type="text" name="search" placeholder="Cari jadwal..." value="{{ request('search') }}">
            </div>
        </form>

        <div class="jp-table-wrap">
            <table class="jp-table">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Kuota Pasien</th>
                        <th>Status</th>
                        <th style="width:90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $i => $row)
                    <tr>
                        <td>{{ ($jadwals->currentPage() - 1) * $jadwals->perPage() + $i + 1 }}</td>
                        <td>{{ $row->hari }}</td>
                        @if($row->status === 'libur')
                            <td class="muted">-</td>
                            <td class="muted">-</td>
                            <td class="muted">0 Pasien</td>
                            <td><span class="jp-badge libur">Libur</span></td>
                            <td>
                                <div class="jp-aksi">
                                    <button type="button" class="jp-btn-aksi add" title="Tambah jadwal {{ $row->hari }}"
                                            onclick="openTambahModal('{{ $row->hari }}')">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </td>
                        @else
                            <td>{{ \Carbon\Carbon::parse($row->jam_mulai)->format('H:i') }}</td>
                            <td>{{ \Carbon\Carbon::parse($row->jam_selesai)->format('H:i') }}</td>
                            <td>{{ $row->kuota }} Pasien</td>
                            <td><span class="jp-badge {{ $row->status }}">{{ $row->status === 'aktif' ? 'Aktif' : 'Tidak Aktif' }}</span></td>
                            <td>
                                <div class="jp-aksi">
                                    <button type="button" class="jp-btn-aksi edit" title="Edit"
                                            onclick="openEditModal({{ $row->id }}, '{{ $row->hari }}', '{{ \Carbon\Carbon::parse($row->jam_mulai)->format('H:i') }}', '{{ \Carbon\Carbon::parse($row->jam_selesai)->format('H:i') }}', {{ $row->kuota }}, '{{ $row->status }}')">
                                        <i class="fa-solid fa-pen"></i>
                                    </button>
                                    <form method="POST" action="{{ route('dokter.jadwal.destroy', $row->id) }}" onsubmit="return confirm('Yakin hapus jadwal ini?')" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="jp-btn-aksi del" title="Hapus">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" style="text-align:center; padding:48px; color:#94A3B8;">
                            <i class="fa-solid fa-calendar-xmark fa-2x" style="display:block; margin-bottom:10px;"></i>
                            Belum ada jadwal praktik.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="jp-footer">
                <span class="jp-footer-info">
                    @if($jadwals->total() > 0)
                        Menampilkan {{ $jadwals->firstItem() }}-{{ $jadwals->lastItem() }} dari {{ $jadwals->total() }} data
                    @else
                        Tidak ada data
                    @endif
                </span>

                @if($jadwals->hasPages())
                <div class="jp-pagination">
                    @if($jadwals->onFirstPage())
                        <span class="jp-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-left"></i></span>
                    @else
                        <a href="{{ $jadwals->previousPageUrl() }}" class="jp-page-btn"><i class="fa-solid fa-chevron-left"></i></a>
                    @endif

                    @foreach($jadwals->getUrlRange(1, $jadwals->lastPage()) as $page => $url)
                        <a href="{{ $url }}" class="jp-page-btn {{ $page == $jadwals->currentPage() ? 'active' : '' }}">{{ $page }}</a>
                    @endforeach

                    @if($jadwals->hasMorePages())
                        <a href="{{ $jadwals->nextPageUrl() }}" class="jp-page-btn"><i class="fa-solid fa-chevron-right"></i></a>
                    @else
                        <span class="jp-page-btn" style="opacity:.4;"><i class="fa-solid fa-chevron-right"></i></span>
                    @endif
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- ===================== KOLOM KANAN ===================== --}}
    <div>
        <div class="jp-side-card">
            <div class="jp-side-header">Kalender</div>
            <div class="jp-cal-nav">
                <a href="{{ route('dokter.jadwal.index', array_merge(request()->query(), ['bulan_kalender' => $bulanKalender->copy()->subMonth()->format('Y-m')])) }}">
                    <i class="fa-solid fa-chevron-left"></i>
                </a>
                <span class="jp-cal-month">{{ $bulanKalender->translatedFormat('F Y') }}</span>
                <a href="{{ route('dokter.jadwal.index', array_merge(request()->query(), ['bulan_kalender' => $bulanKalender->copy()->addMonth()->format('Y-m')])) }}">
                    <i class="fa-solid fa-chevron-right"></i>
                </a>
            </div>
            <div class="jp-cal-grid">
                @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $dow)
                    <div class="jp-cal-dow">{{ $dow }}</div>
                @endforeach

                @php
                    $startOffset = $bulanKalender->copy()->startOfMonth()->dayOfWeek;
                    $daysInMonth = $bulanKalender->daysInMonth;
                    $todayStr = now()->format('Y-m-d');
                @endphp

                @for($i = 0; $i < $startOffset; $i++)
                    <span class="jp-cal-day muted"></span>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $thisDateStr = $bulanKalender->copy()->day($day)->format('Y-m-d');
                        $isToday = $thisDateStr === $todayStr;
                        $hasJadwal = in_array($thisDateStr, $tanggalBertanda);
                    @endphp
                    <span class="jp-cal-day {{ $isToday ? 'today' : '' }}">
                        {{ $day }}
                        @if($hasJadwal)<span class="dot"></span>@endif
                    </span>
                @endfor
            </div>
        </div>

        <div class="jp-side-card">
            <div class="jp-side-header">Ringkasan Jadwal</div>
            <div class="jp-ringkasan-item">
                <div class="jp-ringkasan-icon blue"><i class="fa-solid fa-calendar-check"></i></div>
                <span class="jp-ringkasan-label">Total Jadwal Aktif</span>
                <span class="jp-ringkasan-value">{{ $totalAktif }}</span>
            </div>
            <div class="jp-ringkasan-item">
                <div class="jp-ringkasan-icon orange"><i class="fa-solid fa-calendar-xmark"></i></div>
                <span class="jp-ringkasan-label">Total Jadwal Tidak Aktif</span>
                <span class="jp-ringkasan-value">{{ $totalNonAktif }}</span>
            </div>
            <div class="jp-ringkasan-item">
                <div class="jp-ringkasan-icon gray"><i class="fa-solid fa-mug-hot"></i></div>
                <span class="jp-ringkasan-label">Hari Libur</span>
                <span class="jp-ringkasan-value">{{ $hariLibur }}</span>
            </div>
            <div class="jp-ringkasan-item">
                <div class="jp-ringkasan-icon green"><i class="fa-solid fa-users"></i></div>
                <span class="jp-ringkasan-label">Total Kuota per Hari</span>
                <span class="jp-ringkasan-value">{{ $totalKuotaHari }} Pasien</span>
            </div>
        </div>

        <div class="jp-info-box">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Informasi</strong><br>
                Kuota pasien dapat diubah sesuai kebutuhan. Pastikan jadwal Anda selalu diperbarui.
            </div>
        </div>
    </div>
</div>

{{-- ===================== MODAL TAMBAH / EDIT JADWAL ===================== --}}
<div class="jp-modal-overlay" id="jpModalOverlay">
    <div class="jp-modal">
        <div class="jp-modal-header">
            <h3 id="jpModalTitle">Tambah Jadwal</h3>
            <button type="button" class="jp-modal-close" onclick="closeJpModal()">&times;</button>
        </div>
        <form id="jpForm" method="POST" action="{{ route('dokter.jadwal.store') }}">
            @csrf
            <div id="jpMethodField"></div>
            <div class="jp-modal-body">
                <div class="jp-field">
                    <label>Hari</label>
                    <select name="hari" id="jpHari" required>
                        @foreach($hariList as $hari)
                            <option value="{{ $hari }}">{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="jp-field-row">
                    <div class="jp-field">
                        <label>Jam Mulai</label>
                        <input type="time" name="jam_mulai" id="jpJamMulai" required>
                    </div>
                    <div class="jp-field">
                        <label>Jam Selesai</label>
                        <input type="time" name="jam_selesai" id="jpJamSelesai" required>
                    </div>
                </div>
                <div class="jp-field-row">
                    <div class="jp-field">
                        <label>Kuota Pasien</label>
                        <input type="number" name="kuota" id="jpKuota" min="1" max="50" value="20" required>
                    </div>
                    <div class="jp-field">
                        <label>Status</label>
                        <select name="status" id="jpStatus" required>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Tidak Aktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="jp-modal-footer">
                <button type="button" class="jp-btn-cancel" onclick="closeJpModal()">Batal</button>
                <button type="submit" class="jp-btn-save">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
const jpStoreUrl  = "{{ route('dokter.jadwal.store') }}";
const jpUpdateUrl = "{{ route('dokter.jadwal.update', ['jadwal' => '__ID__']) }}";

function openTambahModal(hariPrefill) {
    document.getElementById('jpModalTitle').textContent = 'Tambah Jadwal';
    document.getElementById('jpForm').action = jpStoreUrl;
    document.getElementById('jpMethodField').innerHTML = '';
    document.getElementById('jpHari').value = hariPrefill || '';
    document.getElementById('jpJamMulai').value = '';
    document.getElementById('jpJamSelesai').value = '';
    document.getElementById('jpKuota').value = 20;
    document.getElementById('jpStatus').value = 'aktif';
    document.getElementById('jpModalOverlay').classList.add('open');
}

function openEditModal(id, hari, jamMulai, jamSelesai, kuota, status) {
    document.getElementById('jpModalTitle').textContent = 'Edit Jadwal';
    document.getElementById('jpForm').action = jpUpdateUrl.replace('__ID__', id);
    document.getElementById('jpMethodField').innerHTML = '@method('PUT')';
    document.getElementById('jpHari').value = hari;
    document.getElementById('jpJamMulai').value = jamMulai;
    document.getElementById('jpJamSelesai').value = jamSelesai;
    document.getElementById('jpKuota').value = kuota;
    document.getElementById('jpStatus').value = status;
    document.getElementById('jpModalOverlay').classList.add('open');
}

function closeJpModal() {
    document.getElementById('jpModalOverlay').classList.remove('open');
}

document.getElementById('jpModalOverlay').addEventListener('click', function (e) {
    if (e.target === this) closeJpModal();
});
</script>
@endpush

@endsection
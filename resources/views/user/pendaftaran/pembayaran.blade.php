@extends('layouts.user')

@section('title', 'Pembayaran')
@section('page-title', 'Pembayaran')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    .page-header {
        margin-bottom: 20px;
    }

    .page-header h2 {
        font-size: 22px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 6px;
    }

    .breadcrumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        color: #64748B;
    }

    .breadcrumb a {
        color: #3B82F6;
        text-decoration: none;
    }

    .breadcrumb a:hover {
        text-decoration: underline;
    }

    .breadcrumb .sep {
        color: #CBD5E1;
    }

    /* ===== INFO BANNER ===== */
    .info-banner {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 0;
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 24px;
    }

    .info-banner-left {
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 20px 24px;
    }

    .info-banner-left .ib-icon {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #2563EB;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 17px;
        flex-shrink: 0;
    }

    .info-banner-left .ib-title {
        font-size: 14px;
        font-weight: 700;
        color: #2563EB;
        margin-bottom: 6px;
    }

    .info-banner-left .ib-desc {
        font-size: 13px;
        color: #64748B;
        line-height: 1.6;
    }

    .info-banner-right {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 20px 28px;
        border-left: 1px solid #E2E8F0;
        background: #F8FAFC;
        min-width: 260px;
    }

    .info-banner-right .bank-logo {
        width: 56px;
        height: 56px;
        border-radius: 10px;
        background: #1D4ED8;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
        flex-shrink: 0;
        flex-direction: column;
        gap: 1px;
    }

    .info-banner-right .bank-info .metode-label {
        font-size: 11px;
        color: #94A3B8;
        margin-bottom: 4px;
    }

    .info-banner-right .bank-info .no-rek {
        font-size: 17px;
        font-weight: 700;
        color: #0F172A;
        letter-spacing: .5px;
    }

    .info-banner-right .bank-info .atas-nama {
        font-size: 12px;
        color: #64748B;
        margin-top: 2px;
    }

    /* ===== TABLE SECTION ===== */
    .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 16px;
    }

    .table-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
    }

    .bayar-table-wrap {
        overflow-x: auto;
    }

    .bayar-table {
        width: 100%;
        min-width: 1000px;
        border-collapse: collapse;
        font-size: 13px;
    }

    .bayar-table thead tr {
        background: #F8FAFC;
    }

    .bayar-table th {
        padding: 12px 16px;
        text-align: left;
        font-size: 12px;
        font-weight: 600;
        color: #64748B;
        border-bottom: 1px solid #E2E8F0;
        white-space: nowrap;
    }

    .bayar-table tbody tr {
        border-bottom: 1px solid #F1F5F9;
        transition: background .12s;
    }

    .bayar-table tbody tr:last-child {
        border-bottom: none;
    }

    .bayar-table tbody tr:hover {
        background: #F8FAFC;
    }

    .bayar-table td {
        padding: 14px 16px;
        color: #1E293B;
        vertical-align: middle;
    }

    /* Kolom No */
    .td-no {
        color: #94A3B8;
        font-weight: 500;
        text-align: center;
        width: 48px;
    }

    /* Tanggal */
    .tgl-main {
        font-weight: 600;
        color: #0F172A;
    }

    .tgl-jam {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Dokter */
    .dokter-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dokter-av {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #DBEAFE;
        color: #1D4ED8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        flex-shrink: 0;
        border: 2px solid #BFDBFE;
    }

    .dokter-nama {
        font-weight: 600;
        color: #0F172A;
    }

    .dokter-spes {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 1px;
    }

    /* Poli */
    .td-poli {
        font-weight: 500;
        color: #374151;
    }

    /* Total Biaya */
    .td-biaya {
        font-weight: 700;
        color: #0F172A;
    }

    /* Metode */
    .td-metode .metode-nama {
        font-weight: 500;
        color: #0F172A;
    }

    .td-metode .metode-sub {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Status Pembayaran */
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
        border: 1px solid transparent;
    }

    .badge-lunas {
        background: #F0FDF4;
        color: #15803D;
        border-color: #BBF7D0;
    }

    .badge-menunggu {
        background: #FFF7ED;
        color: #C2410C;
        border-color: #FED7AA;
    }

    .badge-ditolak {
        background: #FEF2F2;
        color: #DC2626;
        border-color: #FECACA;
    }

    .status-tgl {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 5px;
    }

    /* Bukti Pembayaran */
    .bukti-cell {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .bukti-thumb {
        width: 42px;
        height: 42px;
        border-radius: 6px;
        background: #F1F5F9;
        border: 1px solid #E2E8F0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        color: #94A3B8;
        flex-shrink: 0;
        overflow: hidden;
    }

    .bukti-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .bukti-info .bukti-nama {
        font-size: 12px;
        font-weight: 500;
        color: #374151;
    }

    .bukti-info .bukti-tgl {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 2px;
    }

    .bukti-info .bukti-lihat {
        font-size: 11px;
        font-weight: 600;
        color: #2563EB;
        text-decoration: none;
        display: inline-block;
        margin-top: 2px;
    }

    .bukti-info .bukti-lihat:hover {
        text-decoration: underline;
    }

    .bukti-upload {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 12px;
        border: 1px dashed #BFDBFE;
        border-radius: 7px;
        background: #EFF6FF;
        color: #2563EB;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: all .15s;
    }

    .bukti-upload:hover {
        background: #DBEAFE;
    }

    /* Aksi */
    .btn-detail {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 7px 14px;
        border: 1px solid #BFDBFE;
        border-radius: 7px;
        background: #fff;
        color: #2563EB;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
        transition: all .15s;
    }

    .btn-detail:hover {
        background: #EFF6FF;
        border-color: #93C5FD;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #94A3B8;
    }

    .empty-state i {
        font-size: 36px;
        margin-bottom: 12px;
        display: block;
        color: #CBD5E1;
    }

    .empty-state p {
        font-size: 14px;
    }

    /* Catatan footer */
    .catatan-bar {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        background: #FFFBEB;
        border-top: 1px solid #FDE68A;
        padding: 14px 18px;
        font-size: 12.5px;
        color: #92400E;
    }

    .catatan-bar i {
        color: #D97706;
        flex-shrink: 0;
        margin-top: 1px;
    }

    /* Modal Upload Bukti */
    .modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-overlay.show {
        display: flex;
    }

    .modal-box {
        background: #fff;
        border-radius: 12px;
        width: 420px;
        max-width: 92vw;
        overflow: hidden;
    }

    .modal-header {
        padding: 16px 20px;
        border-bottom: 1px solid #E2E8F0;
        font-size: 14px;
        font-weight: 600;
        color: #0F172A;
    }

    .modal-body {
        padding: 20px;
    }

    .upload-area {
        border: 2px dashed #BFDBFE;
        border-radius: 10px;
        padding: 36px 20px;
        text-align: center;
        cursor: pointer;
        background: #F8FAFF;
        transition: all .15s;
    }

    .upload-area:hover {
        border-color: #3B82F6;
        background: #EFF6FF;
    }

    .upload-area.has-file {
        border-color: #22C55E;
        background: #F0FDF4;
        border-style: solid;
    }

    .upload-area i {
        font-size: 28px;
        color: #93C5FD;
        margin-bottom: 10px;
        display: block;
    }

    .upload-area .ua-title {
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
    }

    .upload-area .ua-sub {
        font-size: 11px;
        color: #94A3B8;
    }

    .upload-area .ua-file {
        font-size: 12px;
        font-weight: 600;
        color: #15803D;
        margin-top: 8px;
    }

    .modal-footer {
        padding: 14px 20px;
        border-top: 1px solid #E2E8F0;
        display: flex;
        justify-content: flex-end;
        gap: 8px;
    }

    .btn-modal-cancel {
        padding: 8px 16px;
        border: 1px solid #E2E8F0;
        background: #fff;
        border-radius: 8px;
        font-size: 13px;
        cursor: pointer;
        color: #374151;
    }

    .btn-modal-save {
        padding: 8px 18px;
        border: none;
        background: #2563EB;
        color: #fff;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-modal-save:hover {
        background: #1D4ED8;
    }
</style>
@endpush

@section('content')

{{-- PAGE HEADER --}}
<div class="page-header">
    <div class="breadcrumb">
        <a href="{{ route('user.dashboard') }}">Dashboard</a>
        <span class="sep">/</span>
        <span>Pembayaran</span>
    </div>
</div>

{{-- INFO BANNER --}}
<div class="info-banner">
    <div class="info-banner-left">
        <div class="ib-icon"><i class="fa-solid fa-circle-info"></i></div>
        <div>
            <div class="ib-title">Informasi Pembayaran</div>
            <div class="ib-desc">
                Lakukan pembayaran sesuai dengan metode yang dipilih saat pendaftaran.<br>
                Setelah melakukan pembayaran, unggah bukti pembayaran agar dapat diverifikasi oleh admin.
            </div>
        </div>
    </div>
    <div class="info-banner-right">
        <div class="bank-logo">
            <span style="font-size:9px; opacity:.8;">BANK</span>
            <span style="font-size:13px;">BCA</span>
        </div>
        <div class="bank-info">
            <div class="metode-label">No. Rekening</div>
            <div class="no-rek">1234 5678 9012</div>
            <div class="atas-nama">a.n Klinik Sehat</div>
        </div>
    </div>
</div>

{{-- TABLE --}}
<div class="section-title">Daftar Pembayaran</div>
<div class="table-card">
    <div class="bayar-table-wrap">
        <table class="bayar-table">
            <thead>
                <tr>
                    <th style="text-align:center;">No</th>
                    <th>Tanggal Daftar</th>
                    <th>Dokter</th>
                    <th>Poli</th>
                    <th>Total Biaya</th>
                    <th>Metode Pembayaran</th>
                    <th>Status Pembayaran</th>
                    <th>Bukti Pembayaran</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarans as $i => $p)
                @php
                // Badge status pembayaran
                $bp = match($p->status_pembayaran) {
                'lunas' => ['text' => 'Lunas', 'class' => 'badge-lunas'],
                'ditolak' => ['text' => 'Ditolak', 'class' => 'badge-ditolak'],
                default => ['text' => 'Menunggu', 'class' => 'badge-menunggu'],
                };

                // Label metode pembayaran
                $metodeLabel = match($p->metode_pembayaran) {
                'transfer' => ['nama' => 'Transfer Bank', 'sub' => 'BCA'],
                'qris' => ['nama' => 'QRIS', 'sub' => 'GoPay / OVO / Dana'],
                'tunai' => ['nama' => 'Tunai', 'sub' => 'Bayar di kasir'],
                default => ['nama' => ucfirst($p->metode_pembayaran ?? '-'), 'sub' => ''],
                };

                // Poli dari spesialisasi dokter
                $spes = $p->dokter->spesialisasi ?? '-';
                $poliLabel = str_replace(['Spesialis ', 'Dokter '], '', $spes);

                // Nama file bukti
                $buktiNama = $p->bukti_pembayaran ? basename($p->bukti_pembayaran) : null;
                $buktiUrl = $p->bukti_pembayaran ? asset('storage/' . $p->bukti_pembayaran) : null;

                // Cek apakah gambar
                $isImage = $buktiNama && preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $buktiNama);
                @endphp
                <tr>
                    <td class="td-no">{{ ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() + $i + 1 }}</td>

                    <td>
                        <div class="tgl-main">
                            {{ \Carbon\Carbon::parse($p->tanggal_daftar)->locale('id')->isoFormat('D MMMM YYYY') }}
                        </div>
                        <div class="tgl-jam">{{ $p->jadwal->jam_mulai ?? '-' }}</div>
                    </td>

                    <td>
                        <div class="dokter-cell">
                            <div class="dokter-av">
                                {{ strtoupper(substr($p->dokter->nama_lengkap ?? 'DK', 0, 2)) }}
                            </div>
                            <div>
                                <div class="dokter-nama">dr. {{ $p->dokter->nama_lengkap ?? '-' }}</div>
                                <div class="dokter-spes">{{ $p->dokter->spesialisasi ?? '-' }}</div>
                            </div>
                        </div>
                    </td>

                    <td class="td-poli">{{ $poliLabel }}</td>

                    <td class="td-biaya">Rp150.000</td>

                    <td class="td-metode">
                        <div class="metode-nama">{{ $metodeLabel['nama'] }}</div>
                        @if($metodeLabel['sub'])
                        <div class="metode-sub">{{ $metodeLabel['sub'] }}</div>
                        @endif
                    </td>

                    <td>
                        <span class="badge {{ $bp['class'] }}">{{ $bp['text'] }}</span>
                        <div class="status-tgl">
                            {{ \Carbon\Carbon::parse($p->updated_at)->locale('id')->isoFormat('D MMM YYYY') }}<br>
                            {{ \Carbon\Carbon::parse($p->updated_at)->format('H:i') }}
                        </div>
                    </td>

                    <td>
                        @if($buktiNama)
                        <div class="bukti-cell">
                            <div class="bukti-thumb">
                                @if($isImage)
                                <img src="{{ $buktiUrl }}" alt="Bukti" />
                                @else
                                <i class="fa-solid fa-file-pdf" style="color:#EF4444;"></i>
                                @endif
                            </div>
                            <div class="bukti-info">
                                <div class="bukti-nama">{{ Str::limit($buktiNama, 20) }}</div>
                                <div class="bukti-tgl">
                                    {{ \Carbon\Carbon::parse($p->updated_at)->locale('id')->isoFormat('D MMM YYYY') }}
                                </div>
                                <a href="{{ $buktiUrl }}" target="_blank" class="bukti-lihat">Lihat</a>
                            </div>
                        </div>
                        @else
                        {{-- Belum ada bukti, tampilkan tombol upload --}}
                        @if($p->status_pembayaran === 'menunggu')
                        <a href="#" class="bukti-upload"
                            onclick="openUploadModal({{ $p->id }}); return false;">
                            <i class="fa-solid fa-upload"></i> Upload Bukti
                        </a>
                        @else
                        <span style="color:#CBD5E1; font-size:12px;">Tidak ada</span>
                        @endif
                        @endif
                    </td>

                    <td style="text-align:center;">
                        <a href="{{ route('user.pendaftaran.show', $p->id) }}" class="btn-detail">
                            <i class="fa-solid fa-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="fa-solid fa-credit-card"></i>
                            <p>Belum ada data pembayaran.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- CATATAN FOOTER --}}
    <div class="catatan-bar">
        <i class="fa-solid fa-circle-exclamation"></i>
        <span><strong>Catatan:</strong> Lakukan pembayaran sesuai nominal yang tertera. Setelah pembayaran selesai, unggah bukti pembayaran agar dapat diverifikasi.</span>
    </div>
</div>

{{-- MODAL UPLOAD BUKTI --}}
<div class="modal-overlay" id="uploadModal">
    <div class="modal-box">
        <div class="modal-header">Upload Bukti Pembayaran</div>
        <form method="POST" id="uploadForm" enctype="multipart/form-data">
            @csrf
            <div class="modal-body">
                <div class="upload-area" id="modalUploadArea" onclick="document.getElementById('modalBuktiInput').click()">
                    <i class="fa-solid fa-cloud-arrow-up" id="modalUploadIcon"></i>
                    <div class="ua-title">Klik untuk upload bukti pembayaran</div>
                    <div class="ua-sub">Format: JPG, PNG, PDF — Maks. 2MB</div>
                    <div class="ua-file" id="modalFileName"></div>
                </div>
                <input type="file" id="modalBuktiInput" name="bukti_pembayaran"
                    accept="image/jpg,image/jpeg,image/png,application/pdf"
                    style="display:none;" onchange="previewModalBukti(this)" />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-modal-cancel" onclick="closeUploadModal()">Batal</button>
                <button type="submit" class="btn-modal-save">
                    <i class="fa-solid fa-upload"></i> Upload
                </button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    function openUploadModal(pendaftaranId) {
        const baseUrl = '{{ url("user/pendaftaran") }}';
        document.getElementById('uploadForm').action = `${baseUrl}/${pendaftaranId}/bukti`;
        // Reset
        document.getElementById('modalBuktiInput').value = '';
        document.getElementById('modalFileName').textContent = '';
        document.getElementById('modalUploadArea').classList.remove('has-file');
        document.getElementById('modalUploadIcon').className = 'fa-solid fa-cloud-arrow-up';
        document.getElementById('modalUploadIcon').style.color = '#93C5FD';
        document.getElementById('uploadModal').classList.add('show');
    }

    function closeUploadModal() {
        document.getElementById('uploadModal').classList.remove('show');
    }

    function previewModalBukti(input) {
        if (input.files && input.files[0]) {
            document.getElementById('modalUploadArea').classList.add('has-file');
            document.getElementById('modalUploadIcon').className = 'fa-solid fa-circle-check fa-2x';
            document.getElementById('modalUploadIcon').style.color = '#22C55E';
            document.getElementById('modalFileName').textContent = input.files[0].name;
        }
    }

    // Tutup modal klik di luar
    document.getElementById('uploadModal').addEventListener('click', function(e) {
        if (e.target === this) closeUploadModal();
    });
</script>
@endpush
@extends('layouts.user')

@section('title', 'Pendaftaran Online')
@section('page-title', 'Pendaftaran Online')

@push('styles')
<style>
    * {
        box-sizing: border-box;
    }

    /* ===== LAYOUT WIZARD ===== */
    .wizard-layout {
        display: grid;
        grid-template-columns: 1fr 320px;
        gap: 20px;
        align-items: start;
    }

    @media (max-width: 1024px) {
        .wizard-layout {
            grid-template-columns: 1fr;
        }
    }

    /* ===== STEPPER ===== */
    .stepper-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 28px 24px 20px;
        margin-bottom: 20px;
    }

    .stepper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }

    .step-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        flex: 1;
        position: relative;
        z-index: 1;
    }

    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        top: 18px;
        left: 50%;
        width: 100%;
        height: 2px;
        background: #E2E8F0;
        z-index: 0;
    }

    .step-item.done::after {
        background: #2563EB;
    }

    .step-item.active::after {
        background: #E2E8F0;
    }

    .step-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        font-weight: 700;
        background: #F1F5F9;
        color: #94A3B8;
        border: 2px solid #E2E8F0;
        position: relative;
        z-index: 1;
        transition: all .2s;
    }

    .step-item.done .step-circle {
        background: #2563EB;
        color: #fff;
        border-color: #2563EB;
    }

    .step-item.active .step-circle {
        background: #2563EB;
        color: #fff;
        border-color: #2563EB;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, .15);
    }

    .step-label {
        margin-top: 8px;
        font-size: 10px;
        font-weight: 500;
        color: #94A3B8;
        text-align: center;
        white-space: nowrap;
    }

    .step-item.active .step-label {
        color: #2563EB;
        font-weight: 600;
    }

    .step-item.done .step-label {
        color: #374151;
    }

    /* ===== STEP CARD ===== */
    .step-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 28px 24px;
        margin-bottom: 20px;
        display: none;
    }

    .step-card.active {
        display: block;
    }

    .step-card-title {
        font-size: 17px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 4px;
    }

    .step-card-sub {
        font-size: 13px;
        color: #64748B;
        margin-bottom: 24px;
    }

    /* ===== FORM ===== */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .form-grid.col-1 {
        grid-template-columns: 1fr;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .form-group.full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 13px;
        font-weight: 500;
        color: #374151;
    }

    .form-label .req {
        color: #EF4444;
    }

    .form-control {
        padding: 10px 12px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        color: #0F172A;
        background: #fff;
        outline: none;
        transition: border-color .2s;
        width: 100%;
    }

    .form-control:focus {
        border-color: #3B82F6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .form-control[readonly] {
        background: #F8FAFC;
        color: #64748B;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    select.form-control {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%2394A3B8' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        padding-right: 36px;
        cursor: pointer;
    }

    .form-hint {
        font-size: 11px;
        color: #94A3B8;
    }

    .invalid-feedback {
        font-size: 11px;
        color: #EF4444;
    }

    /* Radio jenis kelamin */
    .radio-group {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .radio-item {
        display: flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
        font-size: 13px;
        color: #374151;
    }

    .radio-item input {
        accent-color: #2563EB;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    /* Catatan info */
    .info-box {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: #EFF6FF;
        border: 1px solid #BFDBFE;
        border-radius: 10px;
        padding: 14px 16px;
        margin-top: 16px;
    }

    .info-box i {
        color: #3B82F6;
        margin-top: 1px;
        font-size: 15px;
        flex-shrink: 0;
    }

    .info-box .info-title {
        font-size: 13px;
        font-weight: 600;
        color: #1E40AF;
        margin-bottom: 2px;
    }

    .info-box .info-desc {
        font-size: 12px;
        color: #1D4ED8;
    }

    /* Poli/Dokter/Jadwal Pilih Card */
    .option-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .option-card {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 16px 14px;
        cursor: pointer;
        transition: all .15s;
        background: #fff;
        text-align: center;
    }

    .option-card:hover {
        border-color: #93C5FD;
        background: #F0F9FF;
    }

    .option-card.selected {
        border-color: #2563EB;
        background: #EFF6FF;
    }

    .option-card .oc-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: #EFF6FF;
        color: #2563EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        margin: 0 auto 10px;
    }

    .option-card.selected .oc-icon {
        background: #2563EB;
        color: #fff;
    }

    .option-card .oc-name {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .option-card .oc-sub {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Jadwal card */
    .jadwal-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 10px;
    }

    .jadwal-card {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 14px 16px;
        cursor: pointer;
        transition: all .15s;
        background: #fff;
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .jadwal-card:hover {
        border-color: #93C5FD;
        background: #F0F9FF;
    }

    .jadwal-card.selected {
        border-color: #2563EB;
        background: #EFF6FF;
    }

    .jadwal-card .jc-icon {
        width: 38px;
        height: 38px;
        border-radius: 8px;
        background: #EFF6FF;
        color: #2563EB;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        flex-shrink: 0;
    }

    .jadwal-card.selected .jc-icon {
        background: #2563EB;
        color: #fff;
    }

    .jadwal-card .jc-hari {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .jadwal-card .jc-jam {
        font-size: 11px;
        color: #64748B;
    }

    .jadwal-card .jc-kuota {
        font-size: 10px;
        color: #22C55E;
        font-weight: 600;
        margin-top: 2px;
    }

    .jadwal-card.disabled {
        opacity: .62;
        cursor: not-allowed;
        background: #F8FAFC;
        border-color: #E2E8F0;
    }

    .jadwal-card.disabled:hover {
        background: #F8FAFC;
        border-color: #E2E8F0;
    }

    .jadwal-card.disabled .jc-icon {
        background: #F1F5F9;
        color: #94A3B8;
    }

    .jadwal-card .jc-kuota.penuh {
        color: #DC2626;
    }

    /* Metode pembayaran */
    .bayar-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .bayar-card {
        border: 2px solid #E2E8F0;
        border-radius: 10px;
        padding: 18px 14px;
        cursor: pointer;
        transition: all .15s;
        background: #fff;
        text-align: center;
    }

    .bayar-card:hover {
        border-color: #93C5FD;
    }

    .bayar-card.selected {
        border-color: #2563EB;
        background: #EFF6FF;
    }

    .bayar-card .bc-icon {
        font-size: 28px;
        margin-bottom: 8px;
    }

    .bayar-card .bc-name {
        font-size: 13px;
        font-weight: 600;
        color: #0F172A;
    }

    .bayar-card .bc-sub {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 2px;
    }

    /* Upload bukti */
    .upload-area {
        border: 2px dashed #BFDBFE;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        cursor: pointer;
        transition: all .15s;
        background: #F8FAFF;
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
        font-size: 32px;
        color: #93C5FD;
        margin-bottom: 10px;
        display: block;
    }

    .upload-area .ua-title {
        font-size: 14px;
        font-weight: 600;
        color: #374151;
        margin-bottom: 4px;
    }

    .upload-area .ua-sub {
        font-size: 12px;
        color: #94A3B8;
    }

    .upload-area .ua-file {
        font-size: 13px;
        font-weight: 600;
        color: #15803D;
        margin-top: 8px;
    }

    /* Konfirmasi (step 8) */
    .konfirmasi-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 16px;
    }

    .konfirmasi-section {
        background: #F8FAFC;
        border-radius: 10px;
        padding: 16px;
    }

    .konfirmasi-section-title {
        font-size: 12px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 10px;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .konfirmasi-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
        font-size: 12.5px;
        border-bottom: 1px solid #F1F5F9;
    }

    .konfirmasi-row:last-child {
        border-bottom: none;
    }

    .konfirmasi-row .kr-label {
        color: #94A3B8;
    }

    .konfirmasi-row .kr-value {
        font-weight: 600;
        color: #0F172A;
        text-align: right;
    }

    /* Loading overlay poli/dokter/jadwal */
    .loading-state {
        text-align: center;
        padding: 40px;
        color: #94A3B8;
    }

    .loading-state i {
        font-size: 28px;
        margin-bottom: 10px;
        display: block;
    }

    /* Nav buttons */
    .step-nav {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-prev {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 500;
        color: #374151;
        background: #fff;
        cursor: pointer;
    }

    .btn-prev:hover {
        background: #F8FAFC;
    }

    .btn-next,
    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 24px;
        background: #2563EB;
        color: #fff;
        border: none;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }

    .btn-next:hover,
    .btn-submit:hover {
        background: #1D4ED8;
    }

    .btn-next:disabled,
    .btn-submit:disabled {
        background: #93C5FD;
        cursor: not-allowed;
    }

    /* BOTTOM STEPPER INFO */
    .bottom-stepper {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 20px 24px;
    }

    .bs-grid {
        display: grid;
        grid-template-columns: repeat(8, 1fr);
        gap: 4px;
    }

    .bs-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 6px;
        padding: 12px 8px;
        text-align: center;
    }

    .bs-item .bs-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #F1F5F9;
        color: #94A3B8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }

    .bs-item.active .bs-icon {
        background: #2563EB;
        color: #fff;
    }

    .bs-item.done .bs-icon {
        background: #DCFCE7;
        color: #15803D;
    }

    .bs-item .bs-num {
        font-size: 10px;
        font-weight: 600;
        color: #94A3B8;
    }

    .bs-item.active .bs-num {
        color: #2563EB;
    }

    .bs-item .bs-name {
        font-size: 10px;
        font-weight: 600;
        color: #374151;
    }

    .bs-item .bs-desc {
        font-size: 9px;
        color: #94A3B8;
    }

    .bs-arrow {
        display: flex;
        align-items: center;
        justify-content: center;
        color: #CBD5E1;
        font-size: 12px;
        padding-top: 18px;
    }

    /* RINGKASAN (kanan) */
    .ringkasan-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        overflow: hidden;
        position: sticky;
        top: 16px;
    }

    .ringkasan-header {
        padding: 16px;
        border-bottom: 1px solid #E2E8F0;
    }

    .ringkasan-header h3 {
        font-size: 14px;
        font-weight: 700;
        color: #0F172A;
    }

    .ringkasan-body {
        padding: 16px;
    }

    .rs-row {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 9px 0;
        border-bottom: 1px solid #F1F5F9;
        font-size: 12.5px;
    }

    .rs-row:last-child {
        border-bottom: none;
    }

    .rs-row i {
        color: #3B82F6;
        width: 16px;
        text-align: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    .rs-label {
        color: #94A3B8;
        min-width: 80px;
    }

    .rs-value {
        color: #0F172A;
        font-weight: 600;
    }

    .keamanan-box {
        margin: 16px;
        padding: 12px 14px;
        background: #F0FDF4;
        border: 1px solid #BBF7D0;
        border-radius: 10px;
    }

    .keamanan-box .kb-title {
        font-size: 12px;
        font-weight: 700;
        color: #15803D;
        margin-bottom: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .keamanan-box .kb-desc {
        font-size: 11px;
        color: #166534;
    }

    .bantuan-box {
        margin: 0 16px 16px;
        padding: 14px;
        border: 1px solid #E2E8F0;
        border-radius: 10px;
    }

    .bantuan-box .bb-title {
        font-size: 12px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 4px;
    }

    .bantuan-box .bb-desc {
        font-size: 11px;
        color: #64748B;
        margin-bottom: 10px;
    }

    .bantuan-box .bb-phone {
        font-size: 14px;
        font-weight: 700;
        color: #2563EB;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .bantuan-box .bb-jam {
        font-size: 11px;
        color: #94A3B8;
        margin-top: 3px;
    }
</style>
@endpush

@section('content')

@if ($errors->any())
<div class="alert alert-error" style="margin-bottom:16px;">
    <i class="fa-solid fa-circle-xmark"></i>
    <div>
        <strong>Pendaftaran belum berhasil dikirim.</strong>
        <ul style="margin:6px 0 0 18px; font-size:13px;">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
</div>
@endif

{{-- STEPPER ATAS --}}
<div class="stepper-card">
    <div class="stepper" id="topStepper">
        @php
        $steps = ['Data Pasien','Pilih Poli','Pilih Dokter','Pilih Jadwal','Keluhan','Pembayaran','Upload Bukti','Konfirmasi'];
        @endphp
        @foreach($steps as $i => $label)
        <div class="step-item {{ $i === 0 ? 'active' : '' }}" id="step-item-{{ $i }}">
            <div class="step-circle">
                <span class="step-num">{{ $i + 1 }}</span>
                <i class="fa-solid fa-check" style="display:none;"></i>
            </div>
            <span class="step-label">{{ $label }}</span>
        </div>
        @endforeach
    </div>
</div>

<div class="wizard-layout">

    {{-- ===== KOLOM KIRI: FORM ===== --}}
    <div>

        {{-- ===== STEP 1: DATA PASIEN ===== --}}
        <div class="step-card active" id="step-1">
            <div class="step-card-title">1. Data Pasien</div>
            <div class="step-card-sub">Pastikan data diri Anda sudah benar.</div>
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" value="{{ $pasien->nama_lengkap }}" readonly />
                </div>
                <div class="form-group">
                    <label class="form-label">No. KTP (NIK)</label>
                    <input type="text" class="form-control" value="{{ $pasien->nik }}" readonly />
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="text" class="form-control"
                        value="{{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->locale('id')->isoFormat('D MMMM YYYY') }}"
                        readonly />
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin</label>
                    <div class="radio-group" style="margin-top:4px;">
                        <label class="radio-item">
                            <input type="radio" disabled {{ $pasien->jenis_kelamin == 'L' ? 'checked' : '' }} />
                            Laki-laki
                        </label>
                        <label class="radio-item">
                            <input type="radio" disabled {{ $pasien->jenis_kelamin == 'P' ? 'checked' : '' }} />
                            Perempuan
                        </label>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" class="form-control" value="{{ $pasien->no_hp }}" readonly />
                </div>
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="text" class="form-control" value="{{ $pasien->user->email ?? '-' }}" readonly />
                </div>
                <div class="form-group full">
                    <label class="form-label">Alamat</label>
                    <textarea class="form-control" readonly>{{ $pasien->alamat }}</textarea>
                </div>
            </div>
            <div class="info-box">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <div class="info-title">Catatan</div>
                    <div class="info-desc">Pastikan data yang Anda masukkan sudah benar. Data ini akan digunakan untuk pendaftaran dan rekam medis.</div>
                </div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-next" onclick="goStep(2)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 2: PILIH POLI ===== --}}
        <div class="step-card" id="step-2">
            <div class="step-card-title">2. Pilih Poli</div>
            <div class="step-card-sub">Pilih poliklinik sesuai kebutuhan Anda.</div>
            <div class="option-grid" id="poliGrid">
                <div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data poli...</div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(1)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" id="btnNextPoli" disabled onclick="goStep(3)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 3: PILIH DOKTER ===== --}}
        <div class="step-card" id="step-3">
            <div class="step-card-title">3. Pilih Dokter</div>
            <div class="step-card-sub">Pilih dokter yang tersedia pada poli yang dipilih.</div>
            <div class="option-grid" id="dokterGrid">
                <div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data dokter...</div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(2)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" id="btnNextDokter" disabled onclick="goStep(4)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 4: PILIH JADWAL ===== --}}
        <div class="step-card" id="step-4">
            <div class="step-card-title">4. Pilih Jadwal</div>
            <div class="step-card-sub">Pilih tanggal dan jam praktek dokter.</div>
            <div class="form-group" style="margin-bottom:16px;">
                <label class="form-label">Tanggal Kunjungan <span class="req">*</span></label>
                <input type="date" class="form-control" id="inputTanggal"
                    min="{{ date('Y-m-d') }}"
                    oninput="wizard.tanggal_daftar = this.value; updateRingkasan();" />
            </div>
            <div class="jadwal-grid" id="jadwalGrid">
                <div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat jadwal...</div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(3)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" id="btnNextJadwal" disabled onclick="goStep(5)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 5: KELUHAN ===== --}}
        <div class="step-card" id="step-5">
            <div class="step-card-title">5. Keluhan</div>
            <div class="step-card-sub">Tuliskan keluhan atau gejala yang Anda alami.</div>
            <div class="form-group">
                <label class="form-label">Keluhan Utama <span class="req">*</span></label>
                <textarea class="form-control" id="inputKeluhan" rows="5"
                    placeholder="Ceritakan keluhan Anda secara detail..."
                    oninput="wizard.keluhan_awal = this.value; updateRingkasan();"></textarea>
                <span class="form-hint">Minimal 10 karakter. Semakin detail, semakin baik.</span>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(4)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" onclick="if(validateKeluhan()) goStep(6);">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 6: PEMBAYARAN ===== --}}
        <div class="step-card" id="step-6">
            <div class="step-card-title">6. Metode Pembayaran</div>
            <div class="step-card-sub">Pilih metode pembayaran yang Anda inginkan.</div>
            <div class="bayar-grid">
                <div class="bayar-card" onclick="selectBayar('transfer', this)">
                    <div class="bc-icon">🏦</div>
                    <div class="bc-name">Transfer Bank</div>
                    <div class="bc-sub">BCA, BRI, BNI, Mandiri</div>
                </div>
                <div class="bayar-card" onclick="selectBayar('tunai', this)">
                    <div class="bc-icon">💵</div>
                    <div class="bc-name">Tunai</div>
                    <div class="bc-sub">Bayar di kasir klinik</div>
                </div>
                <div class="bayar-card" onclick="selectBayar('qris', this)">
                    <div class="bc-icon">📱</div>
                    <div class="bc-name">QRIS</div>
                    <div class="bc-sub">GoPay, OVO, Dana, dll</div>
                </div>
            </div>
            <div id="infoTransfer" style="display:none; margin-top:16px;">
                <div class="info-box">
                    <i class="fa-solid fa-building-columns"></i>
                    <div>
                        <div class="info-title">Info Rekening Transfer</div>
                        <div class="info-desc">
                            BCA: <strong>1234567890</strong> a.n. Klinik Sehat<br>
                            BRI: <strong>0987654321</strong> a.n. Klinik Sehat<br>
                            Nominal: <span id="infoNominal">Rp 0 (biaya konsultasi)</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(5)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" id="btnNextBayar" disabled onclick="goStep(7)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 7: UPLOAD BUKTI ===== --}}
        <div class="step-card" id="step-7">
            <div class="step-card-title">7. Upload Bukti Pembayaran</div>
            <div class="step-card-sub">Upload foto/screenshot bukti pembayaran Anda.</div>
            <div class="upload-area" id="uploadArea" onclick="document.getElementById('inputBukti').click()">
                <i class="fa-solid fa-cloud-arrow-up" id="uploadIcon"></i>
                <div class="ua-title">Klik untuk upload bukti pembayaran</div>
                <div class="ua-sub">Format: JPG, PNG, PDF — Maks. 2MB</div>
                <div class="ua-file" id="uploadFileName"></div>
            </div>
            <input type="file" id="inputBukti" name="bukti_pembayaran_preview"
                accept="image/jpg,image/jpeg,image/png,application/pdf"
                style="display:none;" onchange="previewBukti(this)" />
            <div class="info-box" style="margin-top:14px;" id="tunaiInfo" style="display:none;">
                <i class="fa-solid fa-circle-info"></i>
                <div>
                    <div class="info-title">Pembayaran Tunai / QRIS</div>
                    <div class="info-desc">Untuk metode tunai atau QRIS, upload bukti pembayaran bersifat opsional. Anda bisa skip langkah ini.</div>
                </div>
            </div>
            <div class="step-nav">
                <button type="button" class="btn-prev" onclick="goStep(6)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                <button type="button" class="btn-next" onclick="goStep(8)">
                    Selanjutnya <i class="fa-solid fa-arrow-right"></i>
                </button>
            </div>
        </div>

        {{-- ===== STEP 8: KONFIRMASI ===== --}}
        <div class="step-card" id="step-8">
            <div class="step-card-title">8. Konfirmasi Pendaftaran</div>
            <div class="step-card-sub">Periksa kembali data pendaftaran Anda sebelum dikirim.</div>

            {{-- FORM SUBMIT KE CONTROLLER --}}
            <form method="POST" action="{{ route('user.pendaftaran.store') }}" enctype="multipart/form-data" id="formPendaftaran" onsubmit="return prepareSubmit()">
                @csrf
                <input type="hidden" name="dokter_id" id="hiddenDokterId" />
                <input type="hidden" name="jadwal_id" id="hiddenJadwalId" />
                <input type="hidden" name="tanggal_daftar" id="hiddenTanggal" />
                <input type="hidden" name="keluhan_awal" id="hiddenKeluhan" />
                <input type="hidden" name="metode_pembayaran" id="hiddenMetode" />
                <input type="file" name="bukti_pembayaran" id="hiddenBukti" style="display:none;" />

                <div class="konfirmasi-grid">
                    <div class="konfirmasi-section">
                        <div class="konfirmasi-section-title">Data Pasien</div>
                        <div class="konfirmasi-row"><span class="kr-label">Nama</span><span class="kr-value">{{ $pasien->nama_lengkap }}</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">NIK</span><span class="kr-value">{{ $pasien->nik }}</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">No. HP</span><span class="kr-value">{{ $pasien->no_hp }}</span></div>
                    </div>
                    <div class="konfirmasi-section">
                        <div class="konfirmasi-section-title">Data Dokter</div>
                        <div class="konfirmasi-row"><span class="kr-label">Poli</span><span class="kr-value" id="konfPoli">-</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">Dokter</span><span class="kr-value" id="konfDokter">-</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">Jadwal</span><span class="kr-value" id="konfJadwal">-</span></div>
                    </div>
                    <div class="konfirmasi-section">
                        <div class="konfirmasi-section-title">Jadwal Kunjungan</div>
                        <div class="konfirmasi-row"><span class="kr-label">Tanggal</span><span class="kr-value" id="konfTanggal">-</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">Jam</span><span class="kr-value" id="konfJam">-</span></div>
                    </div>
                    <div class="konfirmasi-section">
                        <div class="konfirmasi-section-title">Pembayaran</div>
                        <div class="konfirmasi-row"><span class="kr-label">Metode</span><span class="kr-value" id="konfMetode">-</span></div>
                        <div class="konfirmasi-row"><span class="kr-label">Bukti</span><span class="kr-value" id="konfBukti">Belum upload</span></div>
                    </div>
                </div>

                <div class="konfirmasi-section" style="margin-top:16px;">
                    <div class="konfirmasi-section-title">Keluhan</div>
                    <div style="font-size:13px; color:#374151; padding:4px 0;" id="konfKeluhan">-</div>
                </div>

                <div class="step-nav">
                    <button type="button" class="btn-prev" onclick="goStep(7)"><i class="fa-solid fa-arrow-left"></i> Sebelumnya</button>
                    <button type="submit" class="btn-submit" id="btnSubmit">
                        <i class="fa-solid fa-paper-plane"></i> Kirim Pendaftaran
                    </button>
                </div>
            </form>
        </div>

        {{-- BOTTOM STEPPER --}}
        <div class="bottom-stepper" style="margin-top:20px;">
            <div class="bs-grid" id="bottomStepper">
                @php
                $bsSteps = [
                ['icon'=>'fa-user', 'name'=>'Data Pasien', 'desc'=>'Isi data diri Anda'],
                ['icon'=>'fa-hospital', 'name'=>'Pilih Poli', 'desc'=>'Pilih poliklinik tujuan'],
                ['icon'=>'fa-user-doctor', 'name'=>'Pilih Dokter', 'desc'=>'Pilih dokter yang tersedia'],
                ['icon'=>'fa-calendar-days', 'name'=>'Pilih Jadwal', 'desc'=>'Pilih tanggal & jam'],
                ['icon'=>'fa-comment-medical', 'name'=>'Keluhan', 'desc'=>'Tuliskan keluhan Anda'],
                ['icon'=>'fa-credit-card', 'name'=>'Pembayaran', 'desc'=>'Pilih metode pembayaran'],
                ['icon'=>'fa-upload', 'name'=>'Upload Bukti', 'desc'=>'Upload bukti pembayaran'],
                ['icon'=>'fa-circle-check', 'name'=>'Konfirmasi', 'desc'=>'Cek kembali & konfirmasi'],
                ];
                @endphp
                @foreach($bsSteps as $i => $bs)
                <div class="bs-item {{ $i === 0 ? 'active' : '' }}" id="bs-item-{{ $i }}">
                    <div class="bs-icon"><i class="fa-solid {{ $bs['icon'] }}"></i></div>
                    <div class="bs-num">{{ $i + 1 }}</div>
                    <div class="bs-name">{{ $bs['name'] }}</div>
                    <div class="bs-desc">{{ $bs['desc'] }}</div>
                </div>
                @if($i < 7)
                    <div class="bs-arrow">→
            </div>
            @endif
            @endforeach
        </div>
    </div>

</div>{{-- /kolom kiri --}}

{{-- ===== KOLOM KANAN: RINGKASAN ===== --}}
<div>
    <div class="ringkasan-card">
        <div class="ringkasan-header">
            <h3>Ringkasan Pendaftaran</h3>
        </div>
        <div class="ringkasan-body">
            <div class="rs-row">
                <i class="fa-solid fa-user"></i>
                <span class="rs-label">Pasien</span>
                <span class="rs-value">{{ $pasien->nama_lengkap }}</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-hospital"></i>
                <span class="rs-label">Poli</span>
                <span class="rs-value" id="rsPoli">-</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-user-doctor"></i>
                <span class="rs-label">Dokter</span>
                <span class="rs-value" id="rsDokter">-</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-calendar-days"></i>
                <span class="rs-label">Jadwal</span>
                <span class="rs-value" id="rsJadwal">-</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-comment-medical"></i>
                <span class="rs-label">Keluhan</span>
                <span class="rs-value" id="rsKeluhan">-</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-credit-card"></i>
                <span class="rs-label">Metode Pembayaran</span>
                <span class="rs-value" id="rsMetode">-</span>
            </div>
            <div class="rs-row">
                <i class="fa-solid fa-dollar-sign"></i>
                <span class="rs-label">Total Biaya</span>
                <span class="rs-value" id="rsBiaya">Rp 0</span>
            </div>
        </div>
        <div class="keamanan-box">
            <div class="kb-title"><i class="fa-solid fa-shield-halved"></i> Keamanan Data</div>
            <div class="kb-desc">Data yang Anda masukkan aman dan hanya digunakan untuk keperluan pelayanan di Klinik Sehat.</div>
        </div>
        <div class="bantuan-box">
            <div class="bb-title">Butuh Bantuan?</div>
            <div class="bb-desc">Jika mengalami kendala saat mendaftar, silakan hubungi kami.</div>
            <div class="bb-phone"><i class="fa-solid fa-phone"></i> (021) 1234-5678</div>
            <div class="bb-jam">Senin - Sabtu, 08.00 - 17.00 WIB</div>
        </div>
    </div>
</div>

</div>{{-- /wizard-layout --}}

@endsection

@push('scripts')
<script>
    // ===== STATE WIZARD =====
    const wizard = {
        currentStep: 1,
        totalSteps: 8,
        poli: null,
        poli_id: null,
        dokter_id: null,
        dokterNama: null,
        tarif: 0,
        jadwal_id: null,
        jadwalText: null,
        jadwalJam: null,
        tanggal_daftar: null,
        keluhan_awal: null,
        metode_pembayaran: null,
        buktiFile: null,
    };

    // ===== NAVIGASI STEP =====
    function goStep(step) {
        if (step < 1 || step > wizard.totalSteps) return;

        // Sembunyikan semua step
        document.querySelectorAll('.step-card').forEach(c => c.classList.remove('active'));
        document.getElementById(`step-${step}`).classList.add('active');

        // Update top stepper
        document.querySelectorAll('.step-item').forEach((el, i) => {
            el.classList.remove('active', 'done');
            const circle = el.querySelector('.step-circle');
            const num = circle.querySelector('.step-num');
            const check = circle.querySelector('.fa-check');
            if (i + 1 < step) {
                el.classList.add('done');
                num.style.display = 'none';
                check.style.display = '';
            } else if (i + 1 === step) {
                el.classList.add('active');
                num.style.display = '';
                check.style.display = 'none';
            } else {
                num.style.display = '';
                check.style.display = 'none';
            }
        });

        // Update bottom stepper
        document.querySelectorAll('[id^="bs-item-"]').forEach((el, i) => {
            el.classList.remove('active', 'done');
            if (i + 1 < step) el.classList.add('done');
            else if (i + 1 === step) el.classList.add('active');
        });

        wizard.currentStep = step;

        // Load data sesuai step
        if (step === 2 && document.getElementById('poliGrid').children.length <= 1) loadPoli();
        if (step === 3) loadDokter();
        if (step === 4) loadJadwal();
        if (step === 7) updateTunaiInfo();
        if (step === 8) fillKonfirmasi();

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }

    // ===== LOAD POLI =====
    function loadPoli() {
        const grid = document.getElementById('poliGrid');
        grid.innerHTML = '<div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data poli...</div>';

        fetch('{{ route("user.pendaftaran.api.poli") }}')
            .then(r => r.json())
            .then(polis => {
                if (!polis.length) {
                    grid.innerHTML = '<div class="loading-state">Tidak ada poli tersedia.</div>';
                    return;
                }
                const icons = {
                    default: 'fa-hospital',
                    'Spesialis Gigi': 'fa-tooth',
                    'Spesialis Anak': 'fa-baby',
                    'Spesialis Mata': 'fa-eye',
                    'Spesialis Jantung': 'fa-heart-pulse',
                    'Dokter Umum': 'fa-stethoscope',
                    'Spesialis Kandungan': 'fa-venus',
                    'Spesialis Saraf': 'fa-brain',
                    'Spesialis Kulit & Kelamin': 'fa-hand-dots',
                    'Spesialis THT': 'fa-ear-listen',
                    'Spesialis Bedah': 'fa-syringe',
                    'Spesialis Penyakit Dalam': 'fa-lungs'
                };
                grid.innerHTML = polis.map(p => `
                <div class="option-card" onclick="selectPoli(${p.id}, '${p.nama_poli}', this)">
                    <div class="oc-icon"><i class="fa-solid ${icons[p.nama_poli] || icons.default}"></i></div>
                    <div class="oc-name">${p.nama_poli}</div>
                    <div class="oc-sub">Rp ${Number(p.tarif_konsultasi).toLocaleString('id-ID')}</div>
                </div>
            `).join('');
            })
            .catch(() => {
                grid.innerHTML = '<div class="loading-state">Gagal memuat data poli.</div>';
            });
    }

    function selectPoli(poliId, poliNama, el) {
        document.querySelectorAll('#poliGrid .option-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        wizard.poli_id = poliId;
        wizard.poli = poliNama;
        wizard.dokter_id = null;
        wizard.dokterNama = null;
        wizard.tarif = 0;
        wizard.jadwal_id = null;
        wizard.jadwalText = null;
        document.getElementById('btnNextPoli').disabled = false;
        updateRingkasan();
    }

    // ===== LOAD DOKTER =====
    function loadDokter() {
        if (!wizard.poli_id) {
            goStep(2);
            return;
        }
        const grid = document.getElementById('dokterGrid');
        grid.innerHTML = '<div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat data dokter...</div>';

        fetch(`{{ route("user.pendaftaran.api.dokter") }}?poli_id=${encodeURIComponent(wizard.poli_id)}`)
            .then(r => r.json())
            .then(dokters => {
                if (!dokters.length) {
                    grid.innerHTML = '<div class="loading-state">Tidak ada dokter tersedia.</div>';
                    return;
                }
                grid.innerHTML = dokters.map(d => `
                <div class="option-card" onclick="selectDokter(${d.id}, 'dr. ${d.nama_lengkap}', ${d.tarif_konsultasi}, this)">
                    <div class="oc-icon"><i class="fa-solid fa-user-doctor"></i></div>
                    <div class="oc-name">dr. ${d.nama_lengkap}</div>
                    <div class="oc-sub">${d.spesialisasi} &middot; Rp ${Number(d.tarif_konsultasi).toLocaleString('id-ID')}</div>
                </div>
            `).join('');

                // Re-select jika sudah pernah dipilih
                if (wizard.dokter_id) {
                    const cards = grid.querySelectorAll('.option-card');
                    // Highlight kembali jika id cocok
                }
            })
            .catch(() => {
                grid.innerHTML = '<div class="loading-state">Gagal memuat data dokter.</div>';
            });
    }

    function selectDokter(id, nama, tarif, el) {
        document.querySelectorAll('#dokterGrid .option-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        wizard.dokter_id = id;
        wizard.dokterNama = nama;
        wizard.tarif = tarif;
        wizard.jadwal_id = null;
        wizard.jadwalText = null;
        document.getElementById('btnNextDokter').disabled = false;
        updateRingkasan();
    }

    // ===== LOAD JADWAL =====
    function loadJadwal() {
        if (!wizard.dokter_id) {
            goStep(3);
            return;
        }
        const grid = document.getElementById('jadwalGrid');
        grid.innerHTML = '<div class="loading-state"><i class="fa-solid fa-spinner fa-spin"></i> Memuat jadwal...</div>';

        const params = new URLSearchParams({
            dokter_id: wizard.dokter_id
        });
        if (wizard.tanggal_daftar) params.set('tanggal_daftar', wizard.tanggal_daftar);

        fetch(`{{ route("user.pendaftaran.api.jadwal") }}?${params.toString()}`)
            .then(r => r.json())
            .then(jadwals => {
                if (!jadwals.length) {
                    grid.innerHTML = '<div class="loading-state">Tidak ada jadwal tersedia untuk tanggal ini.</div>';
                    return;
                }

                grid.innerHTML = jadwals.map(j => {
                    const penuh = j.status === 'penuh';
                    const kuotaText = penuh ?
                        `Kuota: ${j.terisi}/${j.kuota} pasien (Kuota Penuh)` :
                        `Kuota: ${j.terisi}/${j.kuota} pasien`;
                    const clickHandler = penuh ?
                        '' :
                        `onclick="selectJadwal(${j.id}, '${j.hari}', '${j.jam_mulai} - ${j.jam_selesai}', this)"`;

                    return `
                    <div class="jadwal-card ${penuh ? 'disabled' : ''}" ${clickHandler} aria-disabled="${penuh}">
                        <div class="jc-icon"><i class="fa-solid fa-calendar-day"></i></div>
                        <div>
                            <div class="jc-hari">${j.hari}</div>
                            <div class="jc-jam">${j.jam_mulai} - ${j.jam_selesai}</div>
                            <div class="jc-kuota ${penuh ? 'penuh' : ''}">${kuotaText}</div>
                        </div>
                    </div>
                `;
                }).join('');
            })
            .catch(() => {
                grid.innerHTML = '<div class="loading-state">Gagal memuat jadwal.</div>';
            });
    }

    function selectJadwal(id, hari, jam, el) {
        if (el.classList.contains('disabled')) return;

        document.querySelectorAll('#jadwalGrid .jadwal-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        wizard.jadwal_id = id;
        wizard.jadwalText = hari;
        wizard.jadwalJam = jam;
        const tanggalOk = !!wizard.tanggal_daftar;
        document.getElementById('btnNextJadwal').disabled = !tanggalOk;
        updateRingkasan();
    }

    // Cek tanggal + jadwal keduanya harus ada
    document.addEventListener('DOMContentLoaded', () => {
        const inputTanggal = document.getElementById('inputTanggal');
        if (inputTanggal) {
            inputTanggal.addEventListener('input', () => {
                wizard.tanggal_daftar = inputTanggal.value;
                wizard.jadwal_id = null;
                wizard.jadwalText = null;
                wizard.jadwalJam = null;
                document.getElementById('btnNextJadwal').disabled = true;
                updateRingkasan();
                if (wizard.dokter_id && wizard.currentStep === 4) loadJadwal();
            });
        }
    });
    // ===== KELUHAN =====
    function validateKeluhan() {
        const val = document.getElementById('inputKeluhan').value.trim();
        if (val.length < 10) {
            alert('Keluhan minimal 10 karakter.');
            return false;
        }
        wizard.keluhan_awal = val;
        return true;
    }

    // ===== PEMBAYARAN =====
    function selectBayar(metode, el) {
        document.querySelectorAll('.bayar-card').forEach(c => c.classList.remove('selected'));
        el.classList.add('selected');
        wizard.metode_pembayaran = metode;
        document.getElementById('btnNextBayar').disabled = false;
        document.getElementById('infoTransfer').style.display = metode === 'transfer' ? 'block' : 'none';
        updateRingkasan();
    }

    function updateTunaiInfo() {
        const box = document.getElementById('tunaiInfo');
        if (box) box.style.display = (wizard.metode_pembayaran === 'tunai' || wizard.metode_pembayaran === 'qris') ? 'block' : 'none';
    }

    // ===== UPLOAD BUKTI =====
    function previewBukti(input) {
        if (input.files && input.files[0]) {
            wizard.buktiFile = input.files[0];
            const area = document.getElementById('uploadArea');
            area.classList.add('has-file');
            document.getElementById('uploadIcon').className = 'fa-solid fa-circle-check fa-2x';
            document.getElementById('uploadIcon').style.color = '#22C55E';
            document.getElementById('uploadFileName').textContent = input.files[0].name;
        }
    }

    // ===== KONFIRMASI =====
    function fillKonfirmasi() {
        document.getElementById('konfPoli').textContent = wizard.poli || '-';
        document.getElementById('konfDokter').textContent = wizard.dokterNama || '-';
        document.getElementById('konfJadwal').textContent = wizard.jadwalText || '-';
        document.getElementById('konfJam').textContent = wizard.jadwalJam || '-';
        document.getElementById('konfTanggal').textContent = wizard.tanggal_daftar ?
            new Date(wizard.tanggal_daftar).toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric'
            }) :
            '-';
        document.getElementById('konfMetode').textContent = wizard.metode_pembayaran ? ucfirst(wizard.metode_pembayaran) : '-';
        document.getElementById('konfKeluhan').textContent = wizard.keluhan_awal || '-';
        document.getElementById('konfBukti').textContent = wizard.buktiFile ? wizard.buktiFile.name : 'Belum upload';
    }

    function prepareSubmit() {
        const missing = [];
        if (!wizard.dokter_id) missing.push('dokter');
        if (!wizard.jadwal_id) missing.push('jadwal');
        if (!wizard.tanggal_daftar) missing.push('tanggal kunjungan');
        if (!wizard.keluhan_awal) missing.push('keluhan');
        if (!wizard.metode_pembayaran) missing.push('metode pembayaran');

        if (missing.length) {
            alert('Lengkapi data berikut sebelum mengirim pendaftaran: ' + missing.join(', ') + '.');
            return false;
        }

        document.getElementById('hiddenDokterId').value = wizard.dokter_id || '';
        document.getElementById('hiddenJadwalId').value = wizard.jadwal_id || '';
        document.getElementById('hiddenTanggal').value = wizard.tanggal_daftar || '';
        document.getElementById('hiddenKeluhan').value = wizard.keluhan_awal || '';
        document.getElementById('hiddenMetode').value = wizard.metode_pembayaran || '';

        // Transfer file dari input preview ke hidden input
        if (wizard.buktiFile) {
            const dt = new DataTransfer();
            dt.items.add(wizard.buktiFile);
            document.getElementById('hiddenBukti').files = dt.files;
        }

        return true;
    }

    // ===== RINGKASAN (kanan) =====
    function updateRingkasan() {
        document.getElementById('rsPoli').textContent = wizard.poli || '-';
        document.getElementById('rsDokter').textContent = wizard.dokterNama || '-';
        document.getElementById('rsJadwal').textContent = wizard.jadwalText ? `${wizard.jadwalText} ${wizard.jadwalJam}` : '-';
        document.getElementById('rsKeluhan').textContent = wizard.keluhan_awal ? (wizard.keluhan_awal.length > 30 ? wizard.keluhan_awal.substring(0, 30) + '...' : wizard.keluhan_awal) : '-';
        document.getElementById('rsMetode').textContent = wizard.metode_pembayaran ? ucfirst(wizard.metode_pembayaran) : '-';
        document.getElementById('rsBiaya').textContent = 'Rp ' + Number(wizard.tarif || 0).toLocaleString('id-ID');

        const infoNominal = document.getElementById('infoNominal');
        if (infoNominal) {
            infoNominal.textContent = 'Rp ' + Number(wizard.tarif || 0).toLocaleString('id-ID') + ' (biaya konsultasi)';
        }
    }

    function ucfirst(str) {
        return str ? str.charAt(0).toUpperCase() + str.slice(1) : '';
    }
</script>
@endpush
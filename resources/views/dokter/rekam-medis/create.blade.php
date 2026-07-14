@extends('layouts.dokter')

@section('title', 'Tambah Rekam Medis')
@section('page-title', 'Tambah Rekam Medis')

@push('styles')
<style>
.rmc-back { display: inline-flex; align-items: center; gap: 6px; font-size: 13px; color: #64748B; text-decoration: none; margin-bottom: 18px; font-weight: 500; }
.rmc-back:hover { color: #2563EB; }

.rmc-banner {
    display: flex; align-items: center; gap: 16px;
    background: linear-gradient(135deg, #2563EB 0%, #1D4ED8 100%);
    border-radius: 14px; padding: 22px 26px; margin-bottom: 20px; color: #fff;
}
.rmc-banner-icon { width: 52px; height: 52px; border-radius: 12px; background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center; font-size: 22px; flex-shrink: 0; }
.rmc-banner h3 { font-size: 18px; font-weight: 700; margin-bottom: 3px; }
.rmc-banner p { font-size: 13px; color: rgba(255,255,255,0.85); }

.rmc-layout { display: grid; grid-template-columns: 1.7fr 1fr; gap: 20px; align-items: start; }

.rmc-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; box-shadow: 0 1px 3px rgba(15,23,42,0.04); }

.rmc-section-label { display: flex; align-items: center; gap: 8px; padding: 18px 24px 0; font-size: 12px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .04em; }

.rmc-body { padding: 16px 24px 6px; display: flex; flex-direction: column; gap: 18px; }
.rmc-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 18px; }
.rmc-field label { display: flex; align-items: center; gap: 7px; font-size: 13px; font-weight: 600; color: #1E293B; margin-bottom: 8px; }
.rmc-field label i { color: #2563EB; font-size: 13px; width: 16px; text-align: center; }
.rmc-field label .rmc-required { color: #DC2626; font-weight: 700; }
.rmc-field textarea {
    width: 100%; padding: 12px 14px; border: 1.5px solid #E2E8F0; border-radius: 10px;
    font-size: 13px; color: #0F172A; outline: none; font-family: inherit; resize: vertical;
    background: #FCFDFE; transition: border-color .15s, box-shadow .15s;
}
.rmc-field textarea:focus { border-color: #3B82F6; background: #fff; box-shadow: 0 0 0 3px rgba(59,130,246,0.12); }
.rmc-field textarea::placeholder { color: #B0B9C6; }
.rmc-hint { font-size: 11px; color: #94A3B8; margin-top: 5px; }

.rmc-divider { height: 1px; background: #F1F5F9; margin: 4px 24px; }

.rmc-error-box {
    margin: 18px 24px 0; background: #FEF2F2; border: 1px solid #FECACA; color: #B91C1C;
    padding: 12px 16px; border-radius: 10px; font-size: 12px; display: flex; gap: 10px;
}
.rmc-error-box i { margin-top: 2px; }
.rmc-error-box ul { margin: 0; padding-left: 16px; }

.rmc-footer { display: flex; justify-content: space-between; align-items: center; gap: 10px; padding: 18px 24px; border-top: 1px solid #F1F5F9; background: #FAFBFC; flex-wrap: wrap; margin-top: 14px; }
.rmc-footer-note { font-size: 11px; color: #94A3B8; display: flex; align-items: center; gap: 6px; }
.rmc-footer-actions { display: flex; gap: 10px; margin-left: auto; }
.rmc-btn-cancel { padding: 11px 22px; border-radius: 10px; border: 1.5px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; text-decoration: none; transition: background .15s; }
.rmc-btn-cancel:hover { background: #F1F5F9; }
.rmc-btn-save {
    display: flex; align-items: center; gap: 8px;
    padding: 11px 24px; border-radius: 10px; border: none;
    background: linear-gradient(135deg, #2563EB, #1D4ED8); color: #fff; font-size: 13px; font-weight: 700; cursor: pointer;
    box-shadow: 0 2px 8px rgba(37,99,235,0.3); transition: transform .1s, box-shadow .15s;
}
.rmc-btn-save:hover { box-shadow: 0 4px 12px rgba(37,99,235,0.4); transform: translateY(-1px); }

/* Sidebar */
.rmc-side-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 14px; overflow: hidden; margin-bottom: 16px; }
.rmc-pasien-box { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 10px; padding: 26px 20px; background: linear-gradient(180deg, #F8FAFC, #fff); }
.rmc-avatar {
    width: 64px; height: 64px; border-radius: 50%;
    background: linear-gradient(135deg, #DBEAFE, #BFDBFE); color: #1D4ED8;
    font-size: 20px; font-weight: 700; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    border: 3px solid #fff; box-shadow: 0 0 0 2px #BFDBFE;
}
.rmc-nama { font-size: 16px; font-weight: 700; color: #0F172A; }
.rmc-meta-list { width: 100%; margin-top: 6px; display: flex; flex-direction: column; gap: 0; border-top: 1px solid #F1F5F9; }
.rmc-meta-row { display: flex; justify-content: space-between; padding: 10px 4px; font-size: 12px; border-bottom: 1px solid #F1F5F9; }
.rmc-meta-row:last-child { border-bottom: none; }
.rmc-meta-row span:first-child { color: #94A3B8; font-weight: 500; }
.rmc-meta-row span:last-child { color: #1E293B; font-weight: 600; }
.rmc-antrian-chip { background: #EFF6FF; color: #2563EB; font-size: 12px; font-weight: 700; padding: 6px 14px; border-radius: 20px; white-space: nowrap; display: inline-flex; align-items: center; gap: 6px; }

.rmc-tips-box { padding: 18px 20px; }
.rmc-tips-box h4 { font-size: 13px; font-weight: 700; color: #0F172A; margin-bottom: 10px; display: flex; align-items: center; gap: 7px; }
.rmc-tips-box h4 i { color: #D97706; }
.rmc-tips-box ul { margin: 0; padding-left: 18px; display: flex; flex-direction: column; gap: 8px; }
.rmc-tips-box li { font-size: 12px; color: #64748B; line-height: 1.5; }

.rmc-info-box { display: flex; gap: 10px; background: #EFF6FF; border: 1px solid #DBEAFE; border-radius: 12px; padding: 14px 16px; font-size: 12px; color: #1E40AF; line-height: 1.5; }
.rmc-info-box i { color: #2563EB; margin-top: 2px; }

@media (max-width: 1100px) {
    .rmc-layout { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
    .rmc-field-row { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

<a href="{{ route('dokter.rekam-medis.index') }}" class="rmc-back">
    <i class="fa-solid fa-arrow-left"></i> Kembali ke Rekam Medis
</a>

<div class="rmc-banner">
    <div class="rmc-banner-icon"><i class="fa-solid fa-file-medical"></i></div>
    <div>
        <h3>Tambah Rekam Medis</h3>
        <p>Catat hasil pemeriksaan pasien dengan lengkap dan akurat.</p>
    </div>
</div>

@php
    $inisial = collect(explode(' ', $pendaftaran->pasien->nama_lengkap))->map(fn($w) => strtoupper(substr($w, 0, 1)))->take(2)->implode('');
    $umur = \Carbon\Carbon::parse($pendaftaran->pasien->tanggal_lahir)->age;
    $genderLabel = $pendaftaran->pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
@endphp

<div class="rmc-layout">
    {{-- ===================== KOLOM KIRI: FORM ===================== --}}
    <div class="rmc-card">
        @if($errors->any())
            <div class="rmc-error-box">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <ul>
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('dokter.rekam-medis.store') }}">
            @csrf
            <input type="hidden" name="pendaftaran_id" value="{{ $pendaftaran->id }}">

            <div class="rmc-section-label"><i class="fa-solid fa-stethoscope"></i> Hasil Pemeriksaan</div>
            <div class="rmc-body">
                <div class="rmc-field-row">
                    <div class="rmc-field">
                        <label><i class="fa-solid fa-comment-medical"></i> Keluhan <span class="rmc-required">*</span></label>
                        <textarea name="keluhan" rows="3" placeholder="Contoh: Demam sejak 2 hari, batuk berdahak..." required>{{ old('keluhan', $pendaftaran->keluhan_awal) }}</textarea>
                    </div>
                    <div class="rmc-field">
                        <label><i class="fa-solid fa-notes-medical"></i> Diagnosa <span class="rmc-required">*</span></label>
                        <textarea name="diagnosa" rows="3" placeholder="Contoh: ISPA Ringan" required>{{ old('diagnosa') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="rmc-divider"></div>

            <div class="rmc-section-label"><i class="fa-solid fa-clipboard-list"></i> Tindak Lanjut</div>
            <div class="rmc-body">
                <div class="rmc-field-row">
                    <div class="rmc-field">
                        <label><i class="fa-solid fa-syringe"></i> Tindakan</label>
                        <textarea name="tindakan" rows="4" placeholder="Contoh: Pemberian infus, nebulizer...">{{ old('tindakan') }}</textarea>
                    </div>
                    <div class="rmc-field">
                        <label><i class="fa-solid fa-pills"></i> Resep Obat</label>
                        <textarea name="resep_obat" rows="4" placeholder="Contoh: Paracetamol 3x500mg, Amoxicillin 3x500mg">{{ old('resep_obat') }}</textarea>
                    </div>
                </div>
                <div class="rmc-field">
                    <label><i class="fa-solid fa-pen-to-square"></i> Catatan Dokter</label>
                    <textarea name="catatan_dokter" rows="3" placeholder="Catatan tambahan, anjuran, atau jadwal kontrol...">{{ old('catatan_dokter') }}</textarea>
                    <div class="rmc-hint">Opsional — bisa diisi anjuran istirahat, kontrol ulang, atau info penting lainnya.</div>
                </div>
            </div>

            <div class="rmc-footer">
                <span class="rmc-footer-note"><i class="fa-solid fa-lock"></i> Data tersimpan aman &amp; hanya bisa diakses oleh dokter terkait</span>
                <div class="rmc-footer-actions">
                    <a href="{{ route('dokter.rekam-medis.index') }}" class="rmc-btn-cancel">Batal</a>
                    <button type="submit" class="rmc-btn-save"><i class="fa-solid fa-floppy-disk"></i> Simpan Rekam Medis</button>
                </div>
            </div>
        </form>
    </div>

    {{-- ===================== KOLOM KANAN: SIDEBAR ===================== --}}
    <div>
        <div class="rmc-side-card">
            <div class="rmc-pasien-box">
                <div class="rmc-avatar">{{ $inisial }}</div>
                <div class="rmc-nama">{{ $pendaftaran->pasien->nama_lengkap }}</div>
                <span class="rmc-antrian-chip">
                    <i class="fa-solid fa-hashtag"></i> {{ $pendaftaran->nomor_antrian ?? 'Tanpa antrian' }}
                </span>
                <div class="rmc-meta-list">
                    <div class="rmc-meta-row"><span>Usia</span><span>{{ $umur }} Tahun</span></div>
                    <div class="rmc-meta-row"><span>Jenis Kelamin</span><span>{{ $genderLabel }}</span></div>
                    <div class="rmc-meta-row"><span>No. HP</span><span>{{ $pendaftaran->pasien->no_hp }}</span></div>
                    <div class="rmc-meta-row"><span>Tanggal Periksa</span><span>{{ \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d M Y') }}</span></div>
                </div>
            </div>
        </div>

        <div class="rmc-side-card">
            <div class="rmc-tips-box">
                <h4><i class="fa-solid fa-lightbulb"></i> Tips Pengisian</h4>
                <ul>
                    <li>Tulis keluhan sesuai penuturan pasien secara ringkas dan jelas.</li>
                    <li>Diagnosa sebaiknya konsisten dengan istilah medis baku.</li>
                    <li>Cantumkan dosis pada resep obat agar mudah dibaca apoteker.</li>
                </ul>
            </div>
        </div>

        <div class="rmc-info-box">
            <i class="fa-solid fa-circle-info"></i>
            <div>
                <strong>Informasi</strong><br>
                Setelah disimpan, status pendaftaran pasien akan otomatis berubah menjadi "Selesai".
            </div>
        </div>
    </div>
</div>
@endsection
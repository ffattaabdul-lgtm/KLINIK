@extends('layouts.dokter')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@push('styles')
<style>
.pf-header { display: flex; align-items: flex-start; justify-content: space-between; gap: 16px; margin-bottom: 20px; }
.pf-header h2 { font-size: 22px; font-weight: 700; color: #0F172A; margin-bottom: 4px; }
.pf-header p  { font-size: 13px; color: #64748B; }
.btn-edit-profil { display: flex; align-items: center; gap: 6px; padding: 10px 18px; background: #2563EB; color: #fff; border: none; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; }
.btn-edit-profil:hover { background: #1D4ED8; }

.pf-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
.pf-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 22px 24px; }
.pf-card-title { font-size: 15px; font-weight: 700; color: #0F172A; margin-bottom: 18px; }

.pf-info-row { display: flex; padding: 9px 0; font-size: 13px; }
.pf-info-label { width: 190px; flex-shrink: 0; color: #64748B; }
.pf-info-value { color: #0F172A; font-weight: 500; }
.pf-info-empty { color: #CBD5E1; font-style: italic; font-weight: 400; }

.pf-profile-top { display: flex; gap: 20px; margin-bottom: 6px; }
.pf-foto { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #DBEAFE; }
.pf-info-list { flex: 1; }
.pf-badge-aktif { display: inline-block; background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }
.pf-badge-nonaktif { display: inline-block; background: #FEE2E2; color: #B91C1C; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }

.pf-divider { height: 1px; background: #F1F5F9; margin: 16px 0; }

.pf-contact-row { display: flex; align-items: center; gap: 10px; padding: 7px 0; font-size: 13px; color: #1E293B; }
.pf-contact-row i { color: #2563EB; width: 18px; text-align: center; }

.pf-bio { font-size: 13px; line-height: 1.7; color: #334155; }

.pf-jadwal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.pf-link { font-size: 12px; font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
.pf-link:hover { text-decoration: underline; }

.pf-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.pf-table thead tr { background: #F8FAFC; }
.pf-table th { padding: 10px 12px; text-align: left; font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; }
.pf-table td { padding: 10px 12px; border-top: 1px solid #F1F5F9; color: #1E293B; }
.pf-hari-chip { background: #EFF6FF; color: #2563EB; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; }
.pf-status-chip { font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; }
.pf-status-chip.aktif { background: #DCFCE7; color: #15803D; }
.pf-status-chip.nonaktif { background: #F1F5F9; color: #64748B; }

.pf-doc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.pf-doc-card { border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; display: flex; align-items: flex-start; gap: 10px; }
.pf-doc-icon { width: 34px; height: 34px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0; }
.pf-doc-icon.str { background: #DBEAFE; color: #2563EB; }
.pf-doc-icon.sip { background: #DCFCE7; color: #16A34A; }
.pf-doc-icon.ktp { background: #EDE9FE; color: #7C3AED; }
.pf-doc-icon.ijazah { background: #FFEDD5; color: #EA580C; }
.pf-doc-body { flex: 1; min-width: 0; }
.pf-doc-title { font-size: 12px; font-weight: 700; color: #0F172A; }
.pf-doc-sub { font-size: 11px; color: #94A3B8; margin: 2px 0 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.pf-doc-actions { display: flex; gap: 6px; }
.pf-doc-btn { font-size: 11px; font-weight: 600; padding: 4px 10px; border-radius: 6px; border: 1px solid #E2E8F0; background: #fff; color: #374151; cursor: pointer; text-decoration: none; display: inline-block; }
.pf-doc-btn:hover { background: #F8FAFC; }
.pf-doc-input { display: none; }

.pf-footer-copy { text-align: center; font-size: 12px; color: #94A3B8; padding: 20px 0 4px; }

/* Modal edit */
.pf-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 500; align-items: center; justify-content: center; padding: 20px; }
.pf-modal-overlay.open { display: flex; }
.pf-modal { background: #fff; border-radius: 14px; width: 100%; max-width: 520px; max-height: 88vh; overflow-y: auto; }
.pf-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #F1F5F9; position: sticky; top: 0; background: #fff; }
.pf-modal-header h3 { font-size: 16px; font-weight: 700; color: #0F172A; }
.pf-modal-close { background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; }
.pf-modal-body { padding: 20px 22px; display: flex; flex-direction: column; gap: 14px; }
.pf-foto-edit { display: flex; align-items: center; gap: 14px; }
.pf-foto-edit img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; background: #DBEAFE; }
.pf-section-label { font-size: 11px; font-weight: 700; color: #94A3B8; text-transform: uppercase; letter-spacing: .04em; margin-top: 4px; }
.pf-field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
.pf-field label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
.pf-field input, .pf-field select, .pf-field textarea { width: 100%; padding: 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; color: #0F172A; outline: none; font-family: inherit; }
.pf-field input:focus, .pf-field select:focus, .pf-field textarea:focus { border-color: #3B82F6; }
.pf-modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #F1F5F9; position: sticky; bottom: 0; background: #fff; }
.pf-btn-cancel { padding: 9px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save { padding: 9px 18px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save:hover { background: #1D4ED8; }

@media (max-width: 1100px) {
    .pf-grid { grid-template-columns: 1fr; }
    .pf-doc-grid { grid-template-columns: repeat(2, 1fr); }
    .pf-field-row { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

@if(session('success'))
    <div style="background:#DCFCE7; border:1px solid #86EFAC; color:#15803D; padding:10px 16px; border-radius:8px; font-size:13px; margin-bottom:16px;">
        {{ session('success') }}
    </div>
@endif

<div class="pf-header">
    <div>
        <h2>Profil Saya</h2>
        <p>Kelola informasi profil dan data pribadi Anda.</p>
    </div>
    <button type="button" class="btn-edit-profil" onclick="openEditProfil()">
        <i class="fa-solid fa-pen"></i> Edit Profil
    </button>
</div>

<div class="pf-grid">
    {{-- ===================== INFORMASI PRIBADI ===================== --}}
    <div class="pf-card">
        <div class="pf-card-title">Informasi Pribadi</div>

        <div class="pf-profile-top">
            <div style="position:relative; flex-shrink:0;">
                <img src="{{ $dokter->foto_profil_url }}" class="pf-foto" alt="Foto profil">
                <label for="pfUploadFoto" title="Ganti foto profil"
                       style="position:absolute; bottom:0; right:0; width:26px; height:26px; border-radius:50%; background:#2563EB; color:#fff; display:flex; align-items:center; justify-content:center; font-size:11px; cursor:pointer; border:2px solid #fff;">
                    <i class="fa-solid fa-camera"></i>
                </label>
            </div>
            <form id="pfFormFoto" action="{{ route('dokter.profil.foto') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                @csrf
                <input type="file" name="foto" id="pfUploadFoto" accept="image/*" onchange="document.getElementById('pfFormFoto').submit()">
            </form>
            <div class="pf-info-list">
                <div class="pf-info-row">
                    <div class="pf-info-label">Nama Lengkap</div>
                    <div class="pf-info-value">{{ $dokter->nama_lengkap }}</div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">ID Dokter</div>
                    <div class="pf-info-value">DOK-{{ str_pad($dokter->id, 3, '0', STR_PAD_LEFT) }}</div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Tempat, Tanggal Lahir</div>
                    <div class="pf-info-value">
                        @if($dokter->tempat_lahir || $dokter->user->tanggal_lahir)
                            {{ $dokter->tempat_lahir ?? '-' }}{{ $dokter->user->tanggal_lahir ? ', ' . \Carbon\Carbon::parse($dokter->user->tanggal_lahir)->translatedFormat('d F Y') : '' }}
                        @else
                            <span class="pf-info-empty">Belum diisi</span>
                        @endif
                    </div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Jenis Kelamin</div>
                    <div class="pf-info-value">{{ $dokter->user->jenis_kelamin ?? '-' }}</div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Agama</div>
                    <div class="pf-info-value">{{ $dokter->agama ?? '-' }}</div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Status</div>
                    <div class="pf-info-value">
                        @if($dokter->user->is_active)
                            <span class="pf-badge-aktif">Aktif</span>
                        @else
                            <span class="pf-badge-nonaktif">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="pf-divider"></div>

        <div class="pf-contact-row"><i class="fa-solid fa-envelope"></i> {{ $dokter->user->email }}</div>
        <div class="pf-contact-row"><i class="fa-solid fa-phone"></i> {{ $dokter->no_hp }}</div>
        <div class="pf-contact-row" style="align-items:flex-start;"><i class="fa-solid fa-location-dot" style="margin-top:3px;"></i> <span>{{ $dokter->alamat ?: 'Belum diisi' }}</span></div>
    </div>

    {{-- ===================== INFORMASI PROFESIONAL ===================== --}}
    <div class="pf-card">
        <div class="pf-card-title">Informasi Profesional</div>
        <div class="pf-info-row">
            <div class="pf-info-label">Spesialisasi / Poli</div>
            <div class="pf-info-value">{{ $dokter->spesialisasi ?? '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">STR (Surat Tanda Registrasi)</div>
            <div class="pf-info-value">{{ $dokter->str ?? '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">SIP (Surat Izin Praktik)</div>
            <div class="pf-info-value">{{ $dokter->sip }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Tanggal STR Berlaku</div>
            <div class="pf-info-value">{{ $dokter->tanggal_str_berlaku ? $dokter->tanggal_str_berlaku->translatedFormat('d F Y') : '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Tanggal STR Berakhir</div>
            <div class="pf-info-value">{{ $dokter->tanggal_str_berakhir ? $dokter->tanggal_str_berakhir->translatedFormat('d F Y') : '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Pengalaman Kerja</div>
            <div class="pf-info-value">{{ $dokter->pengalaman_kerja !== null ? $dokter->pengalaman_kerja . ' Tahun' : '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Status Kepegawaian</div>
            <div class="pf-info-value">{{ $dokter->status_kepegawaian ?? '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Tarif Konsultasi</div>
            <div class="pf-info-value">Rp {{ number_format($dokter->tarif_konsultasi, 0, ',', '.') }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Bergabung Sejak</div>
            <div class="pf-info-value">{{ $dokter->created_at->translatedFormat('d F Y') }}</div>
        </div>
    </div>
</div>

{{-- ===================== TENTANG SAYA ===================== --}}
<div class="pf-card" style="margin-bottom:20px;">
    <div class="pf-card-title" style="display:flex; align-items:center; gap:8px;">
        <i class="fa-solid fa-clipboard" style="color:#2563EB;"></i> Tentang Saya
    </div>
    <div class="pf-bio">
        @if($dokter->tentang_saya)
            {{ $dokter->tentang_saya }}
        @else
            <span class="pf-info-empty">Belum ada deskripsi. Tambahkan lewat tombol "Edit Profil".</span>
        @endif
    </div>
</div>

{{-- ===================== JADWAL PRAKTIK SAYA ===================== --}}
<div class="pf-card" style="margin-bottom:20px;">
    <div class="pf-jadwal-header">
        <div class="pf-card-title" style="margin-bottom:0;">Jadwal Praktik Saya</div>
        <a href="{{ route('dokter.jadwal.index') }}" class="pf-link">Lihat Semua Jadwal <i class="fa-solid fa-arrow-right"></i></a>
    </div>
    <table class="pf-table">
        <thead>
            <tr>
                <th>Hari</th>
                <th>Jam Mulai</th>
                <th>Jam Selesai</th>
                <th>Lokasi</th>
                <th>Kuota</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal->take(6) as $j)
                <tr>
                    <td><span class="pf-hari-chip">{{ $j->hari }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                    <td>{{ $j->lokasi ?? '-' }}</td>
                    <td>{{ $j->kuota }} pasien</td>
                    <td><span class="pf-status-chip {{ $j->status }}">{{ ucfirst($j->status) }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6" style="text-align:center; color:#94A3B8; padding:20px;">Belum ada jadwal praktik.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ===================== DOKUMEN & BERKAS ===================== --}}
<div class="pf-card" style="margin-bottom:20px;">
    <div class="pf-card-title">Dokumen & Berkas</div>
    <div class="pf-doc-grid">
        @php
            $dokumenList = [
                'str'    => ['label' => 'STR (Surat Tanda Registrasi)', 'icon' => 'fa-file-lines', 'sub' => $dokter->str, 'file' => $dokter->str_file],
                'sip'    => ['label' => 'SIP (Surat Izin Praktik)',     'icon' => 'fa-file-lines', 'sub' => $dokter->sip, 'file' => $dokter->sip_file],
                'ktp'    => ['label' => 'KTP',                          'icon' => 'fa-id-card',    'sub' => null,          'file' => $dokter->ktp_file],
                'ijazah' => ['label' => 'Ijazah',                       'icon' => 'fa-file-lines', 'sub' => $dokter->nama_lengkap . '.pdf', 'file' => $dokter->ijazah_file],
            ];
        @endphp
        @foreach($dokumenList as $jenis => $doc)
            <div class="pf-doc-card">
                <div class="pf-doc-icon {{ $jenis }}"><i class="fa-solid {{ $doc['icon'] }}"></i></div>
                <div class="pf-doc-body">
                    <div class="pf-doc-title">{{ $doc['label'] }}</div>
                    <div class="pf-doc-sub">{{ $doc['sub'] ?? ($doc['file'] ? 'Berkas tersimpan' : 'Belum diunggah') }}</div>
                    <div class="pf-doc-actions">
                        @if($doc['file'])
                            <a href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url('dokumen-dokter/' . $doc['file']) }}" target="_blank" class="pf-doc-btn">Lihat</a>
                        @endif
                        <label class="pf-doc-btn" style="cursor:pointer;">
                            {{ $doc['file'] ? 'Ganti' : 'Unggah' }}
                            <input type="file" class="pf-doc-input" accept=".pdf,.jpg,.jpeg,.png" onchange="submitDokumen(this, '{{ $jenis }}')">
                        </label>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <form id="pfFormDokumen" action="{{ route('dokter.profil.dokumen') }}" method="POST" enctype="multipart/form-data" style="display:none;">
        @csrf
        <input type="hidden" name="jenis" id="pfDokumenJenis">
        <input type="file" name="file" id="pfDokumenFile">
    </form>
</div>

<div class="pf-footer-copy">&copy; {{ now()->year }} Klinik Sehat. Semua hak dilindungi.</div>

{{-- ===================== MODAL EDIT PROFIL ===================== --}}
<div class="pf-modal-overlay" id="pfModalOverlay">
    <div class="pf-modal">
        <div class="pf-modal-header">
            <h3>Edit Profil</h3>
            <button type="button" class="pf-modal-close" onclick="closePfModal()">&times;</button>
        </div>
        <form method="POST" action="{{ route('dokter.profil.update') }}">
            @csrf
            @method('PUT')
            <div class="pf-modal-body">
                <div class="pf-foto-edit">
                    <img src="{{ $dokter->foto_profil_url }}" alt="Foto">
                    <span style="font-size:11px; color:#94A3B8;">Ganti foto lewat ikon kamera di foto profil (di luar form ini).</span>
                </div>

                <div class="pf-section-label">Data Pribadi</div>
                <div class="pf-field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $dokter->nama_lengkap) }}" required>
                </div>
                <div class="pf-field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $dokter->user->email) }}" required>
                </div>
                <div class="pf-field-row">
                    <div class="pf-field">
                        <label>Tempat Lahir</label>
                        <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $dokter->tempat_lahir) }}">
                    </div>
                    <div class="pf-field">
                        <label>Tanggal Lahir</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($dokter->user->tanggal_lahir)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="pf-field-row">
                    <div class="pf-field">
                        <label>Jenis Kelamin</label>
                        <select name="jenis_kelamin">
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki" {{ old('jenis_kelamin', $dokter->user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="Perempuan" {{ old('jenis_kelamin', $dokter->user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="pf-field">
                        <label>Agama</label>
                        <input type="text" name="agama" value="{{ old('agama', $dokter->agama) }}">
                    </div>
                </div>
                <div class="pf-field">
                    <label>No. Telepon</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $dokter->no_hp) }}" required>
                </div>
                <div class="pf-field">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="2" required>{{ old('alamat', $dokter->alamat) }}</textarea>
                </div>

                <div class="pf-section-label">Data Profesional</div>
                <div class="pf-field">
                    <label>Spesialisasi / Poli</label>
                    <input type="text" value="{{ $dokter->spesialisasi }}" disabled
                           style="background:#F8FAFC; color:#64748B; cursor:not-allowed;">
                    <p style="font-size:11px; color:#94A3B8; margin-top:4px;">
                        Ditentukan oleh Poli yang ditetapkan admin, tidak bisa diubah dari sini.
                    </p>
                </div>
                <div class="pf-field">
                    <label>STR (Surat Tanda Registrasi)</label>
                    <input type="text" name="str" value="{{ old('str', $dokter->str) }}">
                </div>
                <div class="pf-field-row">
                    <div class="pf-field">
                        <label>Tanggal STR Berlaku</label>
                        <input type="date" name="tanggal_str_berlaku" value="{{ old('tanggal_str_berlaku', optional($dokter->tanggal_str_berlaku)->format('Y-m-d')) }}">
                    </div>
                    <div class="pf-field">
                        <label>Tanggal STR Berakhir</label>
                        <input type="date" name="tanggal_str_berakhir" value="{{ old('tanggal_str_berakhir', optional($dokter->tanggal_str_berakhir)->format('Y-m-d')) }}">
                    </div>
                </div>
                <div class="pf-field-row">
                    <div class="pf-field">
                        <label>Pengalaman Kerja (tahun)</label>
                        <input type="number" min="0" max="80" name="pengalaman_kerja" value="{{ old('pengalaman_kerja', $dokter->pengalaman_kerja) }}">
                    </div>
                    <div class="pf-field">
                        <label>Status Kepegawaian</label>
                        <select name="status_kepegawaian">
                            @foreach(['Tetap', 'Kontrak', 'Paruh Waktu', 'Magang'] as $opt)
                                <option value="{{ $opt }}" {{ old('status_kepegawaian', $dokter->status_kepegawaian) == $opt ? 'selected' : '' }}>{{ $opt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="pf-field">
                    <label>Tentang Saya</label>
                    <textarea name="tentang_saya" rows="3" maxlength="1000" placeholder="Ceritakan pengalaman & keahlian Anda...">{{ old('tentang_saya', $dokter->tentang_saya) }}</textarea>
                </div>

                @if($errors->any())
                    <div style="background:#FEF2F2; border:1px solid #FECACA; color:#DC2626; padding:10px 14px; border-radius:8px; font-size:12px;">
                        <ul style="margin:0; padding-left:16px;">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>
            <div class="pf-modal-footer">
                <button type="button" class="pf-btn-cancel" onclick="closePfModal()">Batal</button>
                <button type="submit" class="pf-btn-save">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditProfil() { document.getElementById('pfModalOverlay').classList.add('open'); }
function closePfModal() { document.getElementById('pfModalOverlay').classList.remove('open'); }
document.getElementById('pfModalOverlay').addEventListener('click', function (e) {
    if (e.target === this) closePfModal();
});

function submitDokumen(input, jenis) {
    if (!input.files.length) return;
    document.getElementById('pfDokumenJenis').value = jenis;
    const fileInput = document.getElementById('pfDokumenFile');
    fileInput.files = input.files;
    document.getElementById('pfFormDokumen').submit();
}

@if($errors->any())
    openEditProfil();
@endif
</script>
@endpush

@endsection
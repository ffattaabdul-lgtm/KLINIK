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
.pf-info-label { width: 170px; flex-shrink: 0; color: #64748B; }
.pf-info-value { color: #0F172A; font-weight: 500; }

.pf-profile-top { display: flex; gap: 20px; margin-bottom: 6px; }
.pf-foto { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #DBEAFE; }
.pf-info-list { flex: 1; }
.pf-badge-aktif { display: inline-block; background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }

.pf-divider { height: 1px; background: #F1F5F9; margin: 16px 0; }

.pf-contact-row { display: flex; align-items: center; gap: 10px; padding: 7px 0; font-size: 13px; color: #1E293B; }
.pf-contact-row i { color: #2563EB; width: 18px; text-align: center; }

.pf-about-card { background: #fff; border: 1px solid #E2E8F0; border-radius: 12px; padding: 20px 24px; margin-bottom: 20px; display: flex; gap: 14px; }
.pf-about-icon { width: 38px; height: 38px; border-radius: 10px; background: #DBEAFE; color: #2563EB; display: flex; align-items: center; justify-content: center; font-size: 15px; flex-shrink: 0; }
.pf-about-icon-title { font-size: 14px; font-weight: 700; color: #0F172A; margin-bottom: 6px; }
.pf-about-text { font-size: 13px; color: #475569; line-height: 1.7; }

.pf-jadwal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.pf-link { font-size: 12px; font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
.pf-link:hover { text-decoration: underline; }

.pf-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.pf-table thead tr { background: #F8FAFC; }
.pf-table th { padding: 10px 12px; text-align: left; font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; }
.pf-table td { padding: 10px 12px; border-top: 1px solid #F1F5F9; color: #1E293B; }
.pf-hari-chip { background: #EFF6FF; color: #2563EB; font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; }

.pf-doc-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
.pf-doc-card { display: flex; align-items: center; gap: 12px; border: 1px solid #E2E8F0; border-radius: 10px; padding: 14px; }
.pf-doc-icon { width: 40px; height: 40px; border-radius: 9px; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.pf-doc-icon.blue { background: #DBEAFE; color: #2563EB; }
.pf-doc-icon.green { background: #DCFCE7; color: #16A34A; }
.pf-doc-icon.purple { background: #EDE9FE; color: #7C3AED; }
.pf-doc-icon.orange { background: #FFEDD5; color: #EA580C; }
.pf-doc-name { font-size: 12px; font-weight: 700; color: #0F172A; }
.pf-doc-meta { font-size: 11px; color: #94A3B8; margin-top: 2px; }
.pf-doc-lihat { margin-left: auto; font-size: 11px; font-weight: 600; color: #2563EB; background: #EFF6FF; border: 1px solid #BFDBFE; padding: 5px 12px; border-radius: 7px; cursor: pointer; white-space: nowrap; }
.pf-doc-lihat:hover { background: #DBEAFE; }

.pf-example-note {
    display: flex; gap: 10px; background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 12px;
    padding: 12px 16px; font-size: 12px; color: #92400E; line-height: 1.5; margin-bottom: 20px;
}
.pf-example-note i { margin-top: 2px; }

.pf-footer-copy { text-align: center; font-size: 12px; color: #94A3B8; padding: 20px 0 4px; }

/* Modal edit */
.pf-modal-overlay { display: none; position: fixed; inset: 0; background: rgba(15,23,42,0.5); z-index: 500; align-items: center; justify-content: center; padding: 20px; }
.pf-modal-overlay.open { display: flex; }
.pf-modal { background: #fff; border-radius: 14px; width: 100%; max-width: 460px; max-height: 88vh; overflow-y: auto; }
.pf-modal-header { display: flex; align-items: center; justify-content: space-between; padding: 18px 22px; border-bottom: 1px solid #F1F5F9; position: sticky; top: 0; background: #fff; }
.pf-modal-header h3 { font-size: 16px; font-weight: 700; color: #0F172A; }
.pf-modal-close { background: none; border: none; font-size: 18px; color: #94A3B8; cursor: pointer; }
.pf-modal-body { padding: 20px 22px; display: flex; flex-direction: column; gap: 14px; }
.pf-foto-edit { display: flex; align-items: center; gap: 14px; }
.pf-foto-edit img { width: 64px; height: 64px; border-radius: 50%; object-fit: cover; background: #DBEAFE; }
.pf-btn-ganti-foto { padding: 8px 14px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 12px; font-weight: 600; cursor: not-allowed; opacity: .7; }
.pf-field label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
.pf-field input, .pf-field textarea { width: 100%; padding: 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; color: #0F172A; outline: none; font-family: inherit; }
.pf-field input:focus, .pf-field textarea:focus { border-color: #3B82F6; }
.pf-modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #F1F5F9; position: sticky; bottom: 0; background: #fff; }
.pf-btn-cancel { padding: 9px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save { padding: 9px 18px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save:hover { background: #1D4ED8; }

@media (max-width: 1100px) {
    .pf-grid { grid-template-columns: 1fr; }
    .pf-doc-grid { grid-template-columns: 1fr 1fr; }
}
</style>
@endpush

@section('content')

<div class="pf-example-note">
    <i class="fa-solid fa-circle-info"></i>
    <div>
        <strong>Catatan untuk developer:</strong> Field bertanda <code>(contoh)</code> di bawah ini (NIP, tanggal lahir, agama, STR, dokumen, dsb.) belum ada kolomnya di tabel <code>dokters</code> — datanya statis untuk kebutuhan tampilan. Field lain (Nama, SIP, Spesialisasi, No. HP, Alamat, Email, Jadwal) sudah dari database asli dan bisa diedit.
    </div>
</div>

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
                <div class="pf-info-row"><div class="pf-info-label">Nama Lengkap</div><div class="pf-info-value">{{ $dokter->nama_lengkap }}</div></div>
                <div class="pf-info-row"><div class="pf-info-label">NIP / ID Dokter</div><div class="pf-info-value">DOK-{{ now()->year }}-{{ str_pad($dokter->id, 3, '0', STR_PAD_LEFT) }} <span style="color:#CBD5E1;">(contoh)</span></div></div>
                <div class="pf-info-row"><div class="pf-info-label">Tempat, Tanggal Lahir</div><div class="pf-info-value">Jakarta, 15 Mei 1988 <span style="color:#CBD5E1;">(contoh)</span></div></div>
                <div class="pf-info-row"><div class="pf-info-label">Jenis Kelamin</div><div class="pf-info-value">Laki-laki <span style="color:#CBD5E1;">(contoh)</span></div></div>
                <div class="pf-info-row"><div class="pf-info-label">Agama</div><div class="pf-info-value">Islam <span style="color:#CBD5E1;">(contoh)</span></div></div>
                <div class="pf-info-row"><div class="pf-info-label">Status</div><div class="pf-info-value"><span class="pf-badge-aktif">Aktif</span> <span style="color:#CBD5E1;">(contoh)</span></div></div>
            </div>
        </div>

        <div class="pf-divider"></div>

        <div class="pf-contact-row"><i class="fa-solid fa-envelope"></i> {{ $dokter->user->email }}</div>
        <div class="pf-contact-row"><i class="fa-solid fa-phone"></i> {{ $dokter->no_hp }}</div>
        <div class="pf-contact-row" style="align-items:flex-start;"><i class="fa-solid fa-location-dot" style="margin-top:3px;"></i> <span>{{ $dokter->alamat }}</span></div>
    </div>

    {{-- ===================== INFORMASI PROFESIONAL ===================== --}}
    <div class="pf-card">
        <div class="pf-card-title">Informasi Profesional</div>
        <div class="pf-info-row"><div class="pf-info-label">Spesialisasi</div><div class="pf-info-value">{{ $dokter->spesialisasi }}</div></div>
        <div class="pf-info-row"><div class="pf-info-label">SIP (Surat Izin Praktik)</div><div class="pf-info-value">{{ $dokter->sip }}</div></div>
        <div class="pf-info-row"><div class="pf-info-label">STR (Surat Tanda Registrasi)</div><div class="pf-info-value">123456/STR/DR/2023 <span style="color:#CBD5E1;">(contoh)</span></div></div>
        <div class="pf-info-row"><div class="pf-info-label">Tanggal STR Berlaku</div><div class="pf-info-value">10 Januari 2023 <span style="color:#CBD5E1;">(contoh)</span></div></div>
        <div class="pf-info-row"><div class="pf-info-label">Tanggal STR Berakhir</div><div class="pf-info-value">09 Januari 2028 <span style="color:#CBD5E1;">(contoh)</span></div></div>
        <div class="pf-info-row"><div class="pf-info-label">Pengalaman Kerja</div><div class="pf-info-value">8 Tahun <span style="color:#CBD5E1;">(contoh)</span></div></div>
        <div class="pf-info-row"><div class="pf-info-label">Status Kepegawaian</div><div class="pf-info-value">Dokter Tetap <span style="color:#CBD5E1;">(contoh)</span></div></div>
    </div>
</div>

{{-- ===================== TENTANG SAYA ===================== --}}
<div class="pf-about-card">
    <div class="pf-about-icon"><i class="fa-solid fa-user"></i></div>
    <div>
        <div class="pf-about-icon-title">Tentang Saya <span style="color:#CBD5E1; font-weight:500;">(contoh)</span></div>
        <div class="pf-about-text">
            Dokter {{ strtolower($dokter->spesialisasi) }} dengan pengalaman di bidang pelayanan kesehatan primer.
            Berkomitmen memberikan pelayanan terbaik dengan pendekatan yang ramah, profesional, dan berorientasi pada pasien.
        </div>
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
            </tr>
        </thead>
        <tbody>
            @forelse($jadwal->take(6) as $j)
                <tr>
                    <td><span class="pf-hari-chip">{{ $j->hari }}</span></td>
                    <td>{{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }}</td>
                    <td>{{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</td>
                    <td>Klinik Sehat - Ruang 1 <span style="color:#CBD5E1;">(contoh)</span></td>
                </tr>
            @empty
                <tr><td colspan="4" style="text-align:center; color:#94A3B8; padding:20px;">Belum ada jadwal praktik.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- ===================== DOKUMEN & BERKAS ===================== --}}
<div class="pf-card" style="margin-bottom:20px;">
    <div class="pf-card-title">Dokumen &amp; Berkas <span style="color:#CBD5E1; font-weight:500; font-size:12px;">(contoh — belum ada fungsi upload)</span></div>
    <div class="pf-doc-grid">
        <div class="pf-doc-card">
            <div class="pf-doc-icon blue"><i class="fa-solid fa-file-lines"></i></div>
            <div><div class="pf-doc-name">STR</div><div class="pf-doc-meta">123456/STR/DR/2023</div></div>
            <button type="button" class="pf-doc-lihat" onclick="alert('Fitur upload & lihat dokumen belum tersedia.')">Lihat</button>
        </div>
        <div class="pf-doc-card">
            <div class="pf-doc-icon green"><i class="fa-solid fa-file-lines"></i></div>
            <div><div class="pf-doc-name">SIP</div><div class="pf-doc-meta">{{ $dokter->sip }}</div></div>
            <button type="button" class="pf-doc-lihat" onclick="alert('Fitur upload & lihat dokumen belum tersedia.')">Lihat</button>
        </div>
        <div class="pf-doc-card">
            <div class="pf-doc-icon purple"><i class="fa-solid fa-file-lines"></i></div>
            <div><div class="pf-doc-name">KTP</div><div class="pf-doc-meta">3174041505880001</div></div>
            <button type="button" class="pf-doc-lihat" onclick="alert('Fitur upload & lihat dokumen belum tersedia.')">Lihat</button>
        </div>
        <div class="pf-doc-card">
            <div class="pf-doc-icon orange"><i class="fa-solid fa-file-lines"></i></div>
            <div><div class="pf-doc-name">Ijazah</div><div class="pf-doc-meta">{{ Str::slug($dokter->nama_lengkap) }}.pdf</div></div>
            <button type="button" class="pf-doc-lihat" onclick="alert('Fitur upload & lihat dokumen belum tersedia.')">Lihat</button>
        </div>
    </div>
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
                <div class="pf-field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $dokter->nama_lengkap) }}" required>
                </div>
                <div class="pf-field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $dokter->user->email) }}" required>
                </div>
                <div class="pf-field">
                    <label>Spesialisasi / Poli</label>
                    <input type="text" value="{{ $dokter->spesialisasi }}" disabled
                           style="background:#F8FAFC; color:#64748B; cursor:not-allowed;">
                    <p style="font-size:11px; color:#94A3B8; margin-top:4px;">
                        Spesialisasi ditentukan oleh Poli yang ditetapkan admin, tidak bisa diubah dari halaman ini.
                    </p>
                </div>
                <div class="pf-field">
                    <label>No. Telepon</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $dokter->no_hp) }}" required>
                </div>
                <div class="pf-field">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3" required>{{ old('alamat', $dokter->alamat) }}</textarea>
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
@if($errors->any())
    openEditProfil();
@endif
</script>
@endpush

@endsection
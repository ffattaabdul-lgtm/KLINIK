@extends('layouts.user')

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
.pf-info-empty { color: #CBD5E1; font-style: italic; }

.pf-profile-top { display: flex; gap: 20px; margin-bottom: 6px; }
.pf-foto { width: 92px; height: 92px; border-radius: 50%; object-fit: cover; flex-shrink: 0; background: #DBEAFE; }
.pf-info-list { flex: 1; }
.pf-badge-aktif { display: inline-block; background: #DCFCE7; color: #15803D; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }
.pf-badge-nonaktif { display: inline-block; background: #FEE2E2; color: #B91C1C; font-size: 11px; font-weight: 700; padding: 3px 12px; border-radius: 20px; }

.pf-divider { height: 1px; background: #F1F5F9; margin: 16px 0; }

.pf-contact-row { display: flex; align-items: center; gap: 10px; padding: 7px 0; font-size: 13px; color: #1E293B; }
.pf-contact-row i { color: #2563EB; width: 18px; text-align: center; }

.pf-jadwal-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 14px; }
.pf-link { font-size: 12px; font-weight: 600; color: #2563EB; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; }
.pf-link:hover { text-decoration: underline; }

.pf-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.pf-table thead tr { background: #F8FAFC; }
.pf-table th { padding: 10px 12px; text-align: left; font-size: 11px; font-weight: 700; color: #64748B; text-transform: uppercase; }
.pf-table td { padding: 10px 12px; border-top: 1px solid #F1F5F9; color: #1E293B; }
.pf-status-chip { font-size: 11px; font-weight: 700; padding: 3px 10px; border-radius: 6px; }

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
.pf-field label { display: block; font-size: 12px; font-weight: 600; color: #374151; margin-bottom: 6px; }
.pf-field input, .pf-field select, .pf-field textarea { width: 100%; padding: 10px 12px; border: 1px solid #E2E8F0; border-radius: 8px; font-size: 13px; color: #0F172A; outline: none; font-family: inherit; }
.pf-field input:focus, .pf-field select:focus, .pf-field textarea:focus { border-color: #3B82F6; }
.pf-modal-footer { display: flex; justify-content: flex-end; gap: 10px; padding: 16px 22px; border-top: 1px solid #F1F5F9; position: sticky; bottom: 0; background: #fff; }
.pf-btn-cancel { padding: 9px 18px; border-radius: 8px; border: 1px solid #E2E8F0; background: #fff; color: #374151; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save { padding: 9px 18px; border-radius: 8px; border: none; background: #2563EB; color: #fff; font-size: 13px; font-weight: 600; cursor: pointer; }
.pf-btn-save:hover { background: #1D4ED8; }

@media (max-width: 1100px) {
    .pf-grid { grid-template-columns: 1fr; }
}
</style>
@endpush

@section('content')

<div class="pf-header">
    <div>
        <p>Kelola informasi profil dan data pribadi Anda.</p>
    </div>
    <button type="button" class="btn-edit-profil" onclick="openEditProfil()">
        <i class="fa-solid fa-pen"></i> Edit Profil
    </button>
</div>

<div class="pf-grid">
    {{-- ===================== INFORMASI AKUN (dari tabel users) ===================== --}}
    <div class="pf-card">
        <div class="pf-card-title">Informasi Akun</div>

        <div class="pf-profile-top">
            <div style="position:relative; flex-shrink:0;">
                <img src="{{ $user->foto_profil_url }}" class="pf-foto" alt="Foto profil">
                <label for="pfUploadFoto" title="Ganti foto profil"
                       style="position:absolute; bottom:0; right:0; width:26px; height:26px; border-radius:50%; background:#2563EB; color:#fff; display:flex; align-items:center; justify-content:center; font-size:11px; cursor:pointer; border:2px solid #fff;">
                    <i class="fa-solid fa-camera"></i>
                </label>
            </div>
            <form id="pfFormFoto" action="{{ route('user.profil.foto') }}" method="POST" enctype="multipart/form-data" style="display:none;">
                @csrf
                <input type="file" name="foto" id="pfUploadFoto" accept="image/*" onchange="document.getElementById('pfFormFoto').submit()">
            </form>
            <div class="pf-info-list">
                <div class="pf-info-row">
                    <div class="pf-info-label">Nama Lengkap</div>
                    <div class="pf-info-value">{{ $user->name }}</div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">ID Pasien</div>
                    <div class="pf-info-value">
                        @if($pasien)
                            PSN-{{ str_pad($pasien->id, 3, '0', STR_PAD_LEFT) }}
                        @else
                            <span class="pf-info-empty">Belum ada data pasien</span>
                        @endif
                    </div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Tanggal Lahir</div>
                    <div class="pf-info-value">
                        @if($user->tanggal_lahir)
                            {{ \Carbon\Carbon::parse($user->tanggal_lahir)->translatedFormat('d F Y') }}
                        @else
                            <span class="pf-info-empty">Belum diisi</span>
                        @endif
                    </div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Jenis Kelamin</div>
                    <div class="pf-info-value">
                        {{ $user->jenis_kelamin ?? '' }}
                        @unless($user->jenis_kelamin)
                            <span class="pf-info-empty">Belum diisi</span>
                        @endunless
                    </div>
                </div>
                <div class="pf-info-row">
                    <div class="pf-info-label">Status</div>
                    <div class="pf-info-value">
                        @if($user->is_active)
                            <span class="pf-badge-aktif">Aktif</span>
                        @else
                            <span class="pf-badge-nonaktif">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="pf-divider"></div>

        <div class="pf-contact-row"><i class="fa-solid fa-envelope"></i> {{ $user->email }}</div>
        <div class="pf-contact-row"><i class="fa-solid fa-phone"></i> {{ $user->no_hp ?: 'Belum diisi' }}</div>
        <div class="pf-contact-row" style="align-items:flex-start;"><i class="fa-solid fa-location-dot" style="margin-top:3px;"></i> <span>{{ $user->alamat ?: 'Belum diisi' }}</span></div>
    </div>

    {{-- ===================== DATA MEDIS SINGKAT (dari tabel pasiens) ===================== --}}
    <div class="pf-card">
        <div class="pf-card-title">Data Pasien</div>
        <div class="pf-info-row">
            <div class="pf-info-label">NIK</div>
            <div class="pf-info-value">{{ $pasien->nik ?? '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Tempat Lahir</div>
            <div class="pf-info-value">{{ $pasien->tempat_lahir ?? '-' }}</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Golongan Darah</div>
            <div class="pf-info-value"><span class="pf-info-empty">Belum diisi</span></div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Tinggi / Berat Badan</div>
            <div class="pf-info-value"><span class="pf-info-empty">Belum diisi</span></div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Alergi</div>
            <div class="pf-info-value">Tidak ada</div>
        </div>
        <div class="pf-info-row">
            <div class="pf-info-label">Riwayat Rekam Medis</div>
            <div class="pf-info-value">{{ $pasien ? $pasien->rekamMedis()->count() : 0 }} catatan</div>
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
        <form method="POST" action="{{ route('user.profil.update') }}">
            @csrf
            @method('PUT')
            <div class="pf-modal-body">
                <div class="pf-foto-edit">
                    <img src="{{ $user->foto_profil_url }}" alt="Foto">
                    <span style="font-size:11px; color:#94A3B8;">Ganti foto lewat ikon kamera di foto profil (di luar form ini).</span>
                </div>
                <div class="pf-field">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="pf-field">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="pf-field">
                    <label>No. Telepon</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required>
                </div>
                <div class="pf-field">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin">
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin', $user->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div class="pf-field">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', optional($user->tanggal_lahir)->format('Y-m-d')) }}">
                </div>
                <div class="pf-field">
                    <label>NIK</label>
                    <input type="text" name="nik" value="{{ old('nik', $pasien->nik ?? '') }}" maxlength="20">
                </div>
                <div class="pf-field">
                    <label>Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $pasien->tempat_lahir ?? '') }}">
                </div>
                <div class="pf-field">
                    <label>Alamat</label>
                    <textarea name="alamat" rows="3" required>{{ old('alamat', $user->alamat) }}</textarea>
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
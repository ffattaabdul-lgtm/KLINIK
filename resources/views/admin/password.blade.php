@extends('layouts.admin')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@push('styles')
<style>
    .password-container {
        font-family: 'Inter', sans-serif;
        color: #1E293B;
        padding: 24px;
    }

    .password-container>p.subtitle {
        font-size: 13px;
        color: #64748B;
        margin: -10px 0 20px;
    }

    .password-card {
        background: #fff;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 32px;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 40px;
    }

    @media (max-width: 900px) {
        .password-card {
            grid-template-columns: 1fr;
        }
    }

    /* Kolom kiri */
    .pw-left {
        text-align: center;
    }

    .pw-icon-wrap {
        width: 110px;
        height: 110px;
        border-radius: 50%;
        background: #EFF6FF;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        position: relative;
    }

    .pw-icon-wrap i.fa-lock {
        font-size: 36px;
        color: #0061FF;
    }

    .pw-icon-badge {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #10B981;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        border: 3px solid #fff;
    }

    .pw-left h4 {
        font-size: 15px;
        font-weight: 700;
        color: #0F172A;
        margin: 0 0 6px;
    }

    .pw-left p.desc {
        font-size: 12.5px;
        color: #64748B;
        margin: 0 0 20px;
        line-height: 1.5;
    }

    .pw-tips-box {
        background: #EFF6FF;
        border-radius: 10px;
        padding: 16px;
        text-align: left;
    }

    .pw-tips-title {
        font-size: 12.5px;
        font-weight: 700;
        color: #0061FF;
        margin: 0 0 10px;
    }

    .pw-tips-list {
        list-style: none;
        padding: 0;
        margin: 0;
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .pw-tips-list li {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        font-size: 12.5px;
        color: #334155;
    }

    .pw-tips-list li i {
        color: #10B981;
        font-size: 12px;
        margin-top: 2px;
    }

    /* Kolom kanan: form */
    .pw-form-group {
        margin-bottom: 20px;
    }

    .pw-form-group label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #0F172A;
        margin-bottom: 8px;
    }

    .pw-input-wrap {
        position: relative;
    }

    .pw-input-wrap i.fa-lock {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: #94A3B8;
        font-size: 14px;
    }

    .pw-input-wrap input {
        width: 100%;
        padding: 11px 44px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        font-size: 13.5px;
        color: #1E293B;
    }

    .pw-input-wrap input:focus {
        outline: none;
        border-color: #0061FF;
    }

    .pw-toggle-eye {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: #64748B;
        cursor: pointer;
        font-size: 14px;
    }

    .pw-hint {
        font-size: 11.5px;
        color: #94A3B8;
        margin-top: 6px;
    }

    .pw-error {
        font-size: 11.5px;
        color: #DC2626;
        margin-top: 6px;
    }

    .pw-strength-bar {
        height: 5px;
        background: #E2E8F0;
        border-radius: 4px;
        margin-top: 10px;
        overflow: hidden;
    }

    .pw-strength-fill {
        height: 100%;
        width: 0%;
        background: #E2E8F0;
        transition: width .2s, background .2s;
    }

    .pw-strength-label {
        font-size: 12px;
        color: #64748B;
        margin-top: 8px;
    }

    .pw-strength-label span {
        font-weight: 700;
    }

    .pw-actions {
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        margin-top: 24px;
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border: 1px solid #E2E8F0;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
    }

    .btn-save-pw {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        background: #0061FF;
        color: #fff;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
<div class="password-container">
    <p class="subtitle">Gunakan form berikut untuk mengubah password akun Anda secara aman.</p>

    <div class="password-card">
        {{-- KIRI: ILUSTRASI & TIPS --}}
        <div class="pw-left">
            <div class="pw-icon-wrap">
                <i class="fa-solid fa-lock"></i>
                <div class="pw-icon-badge"><i class="fa-solid fa-check"></i></div>
            </div>
            <h4>Jaga Keamanan Akun Anda</h4>
            <p class="desc">Gunakan password yang kuat dan jangan bagikan kepada siapapun.</p>

            <div class="pw-tips-box">
                <p class="pw-tips-title">Tips Password yang Aman</p>
                <ul class="pw-tips-list">
                    <li><i class="fa-solid fa-circle-check"></i> Minimal 8 karakter</li>
                    <li><i class="fa-solid fa-circle-check"></i> Gunakan kombinasi huruf besar, huruf kecil, angka, dan simbol</li>
                    <li><i class="fa-solid fa-circle-check"></i> Jangan gunakan informasi pribadi</li>
                    <li><i class="fa-solid fa-circle-check"></i> Ganti password secara berkala</li>
                </ul>
            </div>
        </div>

        {{-- KANAN: FORM --}}
        <div>
            <form method="POST" action="{{ route('password.update') }}" id="formUbahPassword">
                @csrf
                @method('PUT')

                <div class="pw-form-group">
                    <label>Password Saat Ini</label>
                    <div class="pw-input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="current_password" id="current_password" placeholder="Masukkan password saat ini">
                        <button type="button" class="pw-toggle-eye" onclick="togglePassword('current_password', this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    @error('current_password', 'updatePassword') <p class="pw-error">{{ $message }}</p> @enderror
                </div>

                <div class="pw-form-group">
                    <label>Password Baru</label>
                    <div class="pw-input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password" id="password" placeholder="Masukkan password baru" oninput="checkStrength(this.value)">
                        <button type="button" class="pw-toggle-eye" onclick="togglePassword('password', this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <p class="pw-hint">Minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</p>
                    <div class="pw-strength-bar">
                        <div class="pw-strength-fill" id="strengthFill"></div>
                    </div>
                    <p class="pw-strength-label">Kekuatan Password: <span id="strengthLabel" style="color:#DC2626;">Belum diisi</span></p>
                    @error('password', 'updatePassword') <p class="pw-error">{{ $message }}</p> @enderror
                </div>

                <div class="pw-form-group" style="margin-bottom:0;">
                    <label>Konfirmasi Password Baru</label>
                    <div class="pw-input-wrap">
                        <i class="fa-solid fa-lock"></i>
                        <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Masukkan ulang password baru">
                        <button type="button" class="pw-toggle-eye" onclick="togglePassword('password_confirmation', this)">
                            <i class="fa-solid fa-eye"></i>
                        </button>
                    </div>
                    <p class="pw-hint">Pastikan password baru yang Anda masukkan sama.</p>
                </div>

                <div class="pw-actions">
                    <a href="{{ route('admin.dashboard') }}" class="btn-cancel"><i class="fa-solid fa-xmark"></i> Batal</a>
                    <button type="submit" class="btn-save-pw"><i class="fa-solid fa-lock"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    function checkStrength(value) {
        const fill = document.getElementById('strengthFill');
        const label = document.getElementById('strengthLabel');

        if (value.length === 0) {
            fill.style.width = '0%';
            fill.style.background = '#E2E8F0';
            label.textContent = 'Belum diisi';
            label.style.color = '#DC2626';
            return;
        }

        let score = 0;
        if (value.length >= 8) score++;
        if (/[A-Z]/.test(value)) score++;
        if (/[0-9]/.test(value)) score++;
        if (/[^A-Za-z0-9]/.test(value)) score++;

        const levels = [{
                width: '25%',
                color: '#DC2626',
                label: 'Lemah'
            },
            {
                width: '50%',
                color: '#F97316',
                label: 'Cukup'
            },
            {
                width: '75%',
                color: '#FACC15',
                label: 'Baik'
            },
            {
                width: '100%',
                color: '#10B981',
                label: 'Kuat'
            },
        ];

        const level = levels[Math.max(score - 1, 0)];
        fill.style.width = level.width;
        fill.style.background = level.color;
        label.textContent = level.label;
        label.style.color = level.color;
    }
</script>
@endsection
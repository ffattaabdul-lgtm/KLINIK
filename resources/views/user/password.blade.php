@extends('layouts.user')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@push('styles')
<style>
  .breadcrumb-pwd {
    font-size: 12.5px;
    color: #94A3B8;
    margin: -10px 0 18px;
  }

  .breadcrumb-pwd a {
    color: #94A3B8;
    text-decoration: none;
  }

  .breadcrumb-pwd a:hover {
    text-decoration: underline;
  }

  /* ===== Banner atas ===== */
  .pwdu-banner {
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 14px;
    padding: 18px 22px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
    margin-bottom: 20px;
  }

  .pwdu-banner .ic {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #2563EB;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    flex-shrink: 0;
  }

  .pwdu-banner h4 {
    font-size: 14.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 3px;
  }

  .pwdu-banner p {
    font-size: 13px;
    color: #475569;
    line-height: 1.5;
  }

  /* ===== Card utama ===== */
  .pwdu-card {
    background: #fff;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    padding: 28px;
  }

  .pwdu-grid {
    display: grid;
    grid-template-columns: 1fr 1.5fr;
    gap: 36px;
  }

  @media (max-width: 900px) {
    .pwdu-grid {
      grid-template-columns: 1fr;
    }
  }

  /* -- kolom kiri: ilustrasi -- */
  .pwdu-left-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 26px;
  }

  .pwdu-left-title .ic {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: #EFF6FF;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }

  .pwdu-left-title h3 {
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
  }

  .pwdu-left-title p {
    font-size: 12.5px;
    color: #64748B;
    margin-top: 2px;
  }

  .pwdu-illust-wrap {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px 0 20px;
  }

  .pwdu-illust-circle {
    width: 210px;
    height: 210px;
    border-radius: 50%;
    background: radial-gradient(circle at 50% 40%, #EFF6FF 0%, #F8FAFF 70%, transparent 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
  }

  .pwdu-illust-circle svg {
    width: 130px;
    height: 130px;
  }

  .pwdu-dots-pill {
    margin-top: -30px;
    background: #fff;
    border-radius: 999px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.10);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    gap: 10px;
  }

  .pwdu-dots-pill .stars {
    color: #2563EB;
    font-size: 15px;
    letter-spacing: 3px;
  }

  .pwdu-dots-pill .refresh-btn {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: #EFF6FF;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    flex-shrink: 0;
  }

  .pwdu-illust-caption {
    text-align: center;
    font-size: 12.5px;
    color: #64748B;
    line-height: 1.6;
    margin-top: 22px;
    max-width: 220px;
  }

  /* -- kolom kanan: form -- */
  .pwdu-field {
    margin-bottom: 22px;
  }

  .pwdu-field label {
    display: block;
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 8px;
  }

  .pwdu-input-wrap {
    position: relative;
  }

  .pwdu-input-wrap input {
    width: 100%;
    padding: 11px 42px 11px 14px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 14px;
    color: #1E293B;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
  }

  .pwdu-input-wrap input:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
  }

  .pwdu-input-wrap input.is-invalid {
    border-color: #EF4444;
  }

  .pwdu-toggle-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #94A3B8;
    font-size: 14px;
    padding: 4px;
  }

  .pwdu-toggle-eye:hover {
    color: #475569;
  }

  .pwdu-hint {
    font-size: 12px;
    color: #64748B;
    margin-top: 7px;
  }

  .pwdu-error {
    font-size: 12px;
    color: #EF4444;
    margin-top: 7px;
  }

  .pwdu-strength {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
  }

  .pwdu-strength-label {
    font-size: 13px;
    font-weight: 700;
    color: #0F172A;
    white-space: nowrap;
  }

  .pwdu-strength-bars {
    flex: 1;
    display: flex;
    gap: 5px;
  }

  .pwdu-strength-bars span {
    height: 6px;
    flex: 1;
    border-radius: 4px;
    background: #E2E8F0;
    transition: background .2s;
  }

  .pwdu-strength-text {
    font-size: 13px;
    font-weight: 700;
    white-space: nowrap;
    min-width: 40px;
  }

  .pwdu-strength-text.lemah {
    color: #EF4444;
  }

  .pwdu-strength-text.sedang {
    color: #F59E0B;
  }

  .pwdu-strength-text.kuat {
    color: #16A34A;
  }

  .pwdu-strength-bars span.lemah {
    background: #EF4444;
  }

  .pwdu-strength-bars span.sedang {
    background: #F59E0B;
  }

  .pwdu-strength-bars span.kuat {
    background: #16A34A;
  }

  .pwdu-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 12px;
    margin-top: 8px;
  }

  .pwdu-status-saved {
    font-size: 13px;
    color: #16A34A;
    font-weight: 600;
    margin-right: auto;
    display: flex;
    align-items: center;
    gap: 6px;
  }

  .btn-pwdu-batal {
    padding: 10px 22px;
    border-radius: 9px;
    border: 1px solid #BFDBFE;
    background: #fff;
    color: #2563EB;
    font-weight: 700;
    font-size: 13.5px;
    text-decoration: none;
    cursor: pointer;
  }

  .btn-pwdu-batal:hover {
    background: #EFF6FF;
  }

  .btn-pwdu-simpan {
    padding: 10px 22px;
    border-radius: 9px;
    border: none;
    background: #2563EB;
    color: #fff;
    font-weight: 700;
    font-size: 13.5px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
  }

  .btn-pwdu-simpan:hover {
    background: #1D4ED8;
  }

  /* ===== Tips keamanan (bawah) ===== */
  .pwdu-tips {
    margin-top: 18px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 16px 22px;
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .pwdu-tips .ic {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #2563EB;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12.5px;
    flex-shrink: 0;
  }

  .pwdu-tips h4 {
    font-size: 13.5px;
    font-weight: 700;
    color: #0F172A;
    margin-bottom: 2px;
  }

  .pwdu-tips p {
    font-size: 12.5px;
    color: #64748B;
  }
</style>
@endpush

@section('content')

<div class="breadcrumb-pwd">
  <a href="{{ route('user.dashboard') }}">Dashboard</a> &nbsp;•&nbsp; Ubah Password
</div>

{{-- ===== BANNER KEAMANAN AKUN ===== --}}
<div class="pwdu-banner">
  <div class="ic"><i class="fa-solid fa-shield-halved"></i></div>
  <div>
    <h4>Keamanan Akun Anda</h4>
    <p>Pastikan password baru Anda kuat dan tidak digunakan pada akun lain untuk menjaga keamanan akun.</p>
  </div>
</div>

{{-- ===== CARD UTAMA ===== --}}
<div class="pwdu-card">
  <div class="pwdu-grid">

    {{-- KOLOM KIRI: ILUSTRASI --}}
    <div>
      <div class="pwdu-left-title">
        <div class="ic"><i class="fa-solid fa-lock"></i></div>
        <div>
          <h3>Ubah Password</h3>
          <p>Perbarui password Anda secara berkala</p>
        </div>
      </div>

      <div class="pwdu-illust-wrap">
        <div class="pwdu-illust-circle">
          <svg viewBox="0 0 120 120" xmlns="http://www.w3.org/2000/svg">
            <path d="M60 6 L108 22 V56 C108 86 88 106 60 116 C32 106 12 86 12 56 V22 Z" fill="#BFDBFE" />
            <path d="M60 14 L100 27 V56 C100 81 84 98 60 107 C36 98 20 81 20 56 V27 Z" fill="#2563EB" />
            <rect x="42" y="54" width="36" height="30" rx="6" fill="#EFF6FF" />
            <path d="M48 54 V44 a12 12 0 0 1 24 0 V54" stroke="#EFF6FF" stroke-width="6" fill="none" />
            <circle cx="60" cy="66" r="5" fill="#2563EB" />
            <rect x="57.5" y="69" width="5" height="9" rx="2.5" fill="#2563EB" />
          </svg>
        </div>
        <div class="pwdu-dots-pill">
          <span class="stars">&#9733;&#9733;&#9733;&#9733;&#9733;</span>
          <div class="refresh-btn"><i class="fa-solid fa-rotate"></i></div>
        </div>
      </div>

      <p class="pwdu-illust-caption">Gunakan kombinasi huruf, angka, dan simbol untuk password yang lebih kuat.</p>
    </div>

    {{-- KOLOM KANAN: FORM --}}
    <div>
      <form method="POST" action="{{ route('password.update') }}" id="formUbahPasswordUser">
        @csrf
        @method('put')

        <div class="pwdu-field">
          <label for="current_password">Password Saat Ini</label>
          <div class="pwdu-input-wrap">
            <input type="password" id="current_password" name="current_password"
              class="{{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}"
              autocomplete="current-password" placeholder="Masukkan password saat ini">
            <button type="button" class="pwdu-toggle-eye" data-target="current_password">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
          @if($errors->updatePassword->has('current_password'))
          <p class="pwdu-error">{{ $errors->updatePassword->first('current_password') }}</p>
          @else
          <p class="pwdu-hint">Masukkan password yang sedang Anda gunakan saat ini.</p>
          @endif
        </div>

        <div class="pwdu-field">
          <label for="password">Password Baru</label>
          <div class="pwdu-input-wrap">
            <input type="password" id="password" name="password"
              class="{{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}"
              autocomplete="new-password" placeholder="Masukkan password baru"
              oninput="cekKekuatanPasswordUser(this.value)">
            <button type="button" class="pwdu-toggle-eye" data-target="password">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
          @if($errors->updatePassword->has('password'))
          <p class="pwdu-error">{{ $errors->updatePassword->first('password') }}</p>
          @else
          <p class="pwdu-hint">Password baru minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</p>
          @endif

          <div class="pwdu-strength">
            <span class="pwdu-strength-label">Kekuatan Password:</span>
            <div class="pwdu-strength-bars">
              <span id="ubar1"></span><span id="ubar2"></span><span id="ubar3"></span><span id="ubar4"></span><span id="ubar5"></span>
            </div>
            <span class="pwdu-strength-text" id="strengthTextUser">-</span>
          </div>
        </div>

        <div class="pwdu-field" style="margin-bottom:8px;">
          <label for="password_confirmation">Konfirmasi Password Baru</label>
          <div class="pwdu-input-wrap">
            <input type="password" id="password_confirmation" name="password_confirmation"
              class="{{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}"
              autocomplete="new-password" placeholder="Ulangi password baru">
            <button type="button" class="pwdu-toggle-eye" data-target="password_confirmation">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
          @if($errors->updatePassword->has('password_confirmation'))
          <p class="pwdu-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
          @else
          <p class="pwdu-hint">Masukkan ulang password baru Anda.</p>
          @endif
        </div>

        <div class="pwdu-actions">
          @if(session('status') === 'password-updated')
          <span class="pwdu-status-saved"><i class="fa-solid fa-circle-check"></i> Password berhasil diperbarui.</span>
          @endif
          <button type="reset" class="btn-pwdu-batal">Batal</button>
          <button type="submit" class="btn-pwdu-simpan"><i class="fa-solid fa-lock"></i> Simpan Password</button>
        </div>
      </form>
    </div>

  </div>
</div>

{{-- ===== TIPS KEAMANAN ===== --}}
<div class="pwdu-tips">
  <div class="ic"><i class="fa-solid fa-circle-info"></i></div>
  <div>
    <h4>Tips Keamanan</h4>
    <p>Jangan bagikan password Anda kepada siapa pun. Klinik Sehat tidak akan pernah meminta password Anda.</p>
  </div>
</div>

@endsection

@push('scripts')
<script>
  document.querySelectorAll('.pwdu-toggle-eye').forEach(function(btn) {
    btn.addEventListener('click', function() {
      var input = document.getElementById(this.dataset.target);
      var icon = this.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    });
  });

  function cekKekuatanPasswordUser(value) {
    var bars = [1, 2, 3, 4, 5].map(function(n) {
      return document.getElementById('ubar' + n);
    });
    var text = document.getElementById('strengthTextUser');

    bars.forEach(function(b) {
      b.className = '';
    });

    if (!value) {
      text.textContent = '-';
      text.className = 'pwdu-strength-text';
      return;
    }

    var score = 0;
    if (value.length >= 8) score++;
    if (value.length >= 12) score++;
    if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    var level = 'lemah';
    if (score >= 4) level = 'kuat';
    else if (score >= 2) level = 'sedang';

    for (var i = 0; i < score; i++) {
      bars[i].className = level;
    }

    text.textContent = level.charAt(0).toUpperCase() + level.slice(1);
    text.className = 'pwdu-strength-text ' + level;
  }
</script>
@endpush
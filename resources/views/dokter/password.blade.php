@extends('layouts.dokter')

@section('title', 'Ubah Password')
@section('page-title', 'Ubah Password')

@push('styles')
<style>
  /* CSS sengaja ditulis menyatu di file ini, tidak dipisah ke dokter.css */
  .pwd-header {
    margin-bottom: 20px;
  }

  .pwd-header h2 {
    font-size: 22px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 4px;
  }

  .pwd-header p {
    font-size: 13px;
    color: #64748B;
  }

  .pwd-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
    align-items: start;
  }

  @media (max-width: 900px) {
    .pwd-grid {
      grid-template-columns: 1fr;
    }
  }

  .pwd-card {
    background: #fff;
    border: 1px solid #E2E8F0;
    border-radius: 12px;
    padding: 24px;
  }

  .pwd-card-title {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 22px;
  }

  .pwd-card-title .icon-circle {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #EFF6FF;
    color: #2563EB;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    flex-shrink: 0;
  }

  .pwd-card-title h3 {
    font-size: 16px;
    font-weight: 700;
    color: #1E293B;
  }

  .pwd-card-title p {
    font-size: 12.5px;
    color: #64748B;
    margin-top: 2px;
  }

  .pwd-field {
    margin-bottom: 18px;
  }

  .pwd-field label {
    display: block;
    font-size: 13.5px;
    font-weight: 600;
    color: #1E293B;
    margin-bottom: 8px;
  }

  .pwd-input-wrap {
    position: relative;
  }

  .pwd-input-wrap input {
    width: 100%;
    padding: 11px 42px 11px 14px;
    border: 1px solid #CBD5E1;
    border-radius: 8px;
    font-size: 14px;
    color: #1E293B;
    outline: none;
    transition: border-color .15s, box-shadow .15s;
  }

  .pwd-input-wrap input:focus {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
  }

  .pwd-input-wrap input.is-invalid {
    border-color: #EF4444;
  }

  .pwd-toggle-eye {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    cursor: pointer;
    color: #94A3B8;
    font-size: 15px;
    padding: 4px;
  }

  .pwd-toggle-eye:hover {
    color: #475569;
  }

  .pwd-hint {
    font-size: 12px;
    color: #64748B;
    margin-top: 7px;
  }

  .pwd-error {
    font-size: 12px;
    color: #EF4444;
    margin-top: 7px;
  }

  .pwd-strength {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-top: 12px;
  }

  .pwd-strength-label {
    font-size: 13px;
    font-weight: 600;
    color: #1E293B;
    white-space: nowrap;
  }

  .pwd-strength-bars {
    flex: 1;
    display: flex;
    gap: 5px;
  }

  .pwd-strength-bars span {
    height: 6px;
    flex: 1;
    border-radius: 4px;
    background: #E2E8F0;
    transition: background .2s;
  }

  .pwd-strength-text {
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    min-width: 44px;
  }

  .pwd-strength-text.lemah {
    color: #EF4444;
  }

  .pwd-strength-text.sedang {
    color: #F59E0B;
  }

  .pwd-strength-text.kuat {
    color: #16A34A;
  }

  .pwd-strength-bars span.lemah {
    background: #EF4444;
  }

  .pwd-strength-bars span.sedang {
    background: #F59E0B;
  }

  .pwd-strength-bars span.kuat {
    background: #16A34A;
  }

  .pwd-actions {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-top: 8px;
  }

  .btn-pwd-batal {
    padding: 11px 22px;
    border-radius: 8px;
    border: 1px solid #CBD5E1;
    background: #fff;
    color: #1E293B;
    font-weight: 600;
    font-size: 14px;
    text-decoration: none;
    cursor: pointer;
  }

  .btn-pwd-batal:hover {
    background: #F8FAFC;
  }

  .btn-pwd-simpan {
    padding: 11px 22px;
    border-radius: 8px;
    border: none;
    background: #2563EB;
    color: #fff;
    font-weight: 600;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
  }

  .btn-pwd-simpan:hover {
    background: #1D4ED8;
  }

  .pwd-status-saved {
    font-size: 13px;
    color: #16A34A;
    font-weight: 600;
  }

  .tips-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }

  .tips-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }

  .tips-item i.fa-circle-check {
    color: #16A34A;
    font-size: 15px;
    margin-top: 2px;
    flex-shrink: 0;
  }

  .tips-item span {
    font-size: 13.5px;
    color: #334155;
    line-height: 1.5;
  }

  .pwd-info-box {
    margin-top: 20px;
    background: #EFF6FF;
    border: 1px solid #DBEAFE;
    border-radius: 12px;
    padding: 20px 22px;
    display: flex;
    gap: 14px;
  }

  .pwd-info-box .icon-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: #2563EB;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 13px;
    flex-shrink: 0;
  }

  .pwd-info-box h4 {
    font-size: 14px;
    font-weight: 700;
    color: #1E293B;
    margin-bottom: 4px;
  }

  .pwd-info-box p {
    font-size: 13px;
    color: #475569;
    line-height: 1.6;
  }

  .pwd-footer {
    text-align: center;
    font-size: 12.5px;
    color: #94A3B8;
    margin-top: 26px;
    padding-bottom: 6px;
  }
</style>
@endpush

@section('content')

<div class="pwd-header">
  <h2>Ubah Password</h2>
  <p>Perbarui password akun Anda secara berkala untuk menjaga keamanan akun.</p>
</div>

<div class="pwd-grid">

  {{-- FORM UBAH PASSWORD --}}
  <div class="pwd-card">
    <div class="pwd-card-title">
      <div class="icon-circle"><i class="fa-solid fa-lock"></i></div>
      <div>
        <h3>Form Ubah Password</h3>
      </div>
    </div>

    <form method="POST" action="{{ route('password.update') }}" id="formUbahPassword">
      @csrf
      @method('put')

      <div class="pwd-field">
        <label for="current_password">Password Saat Ini</label>
        <div class="pwd-input-wrap">
          <input type="password" id="current_password" name="current_password"
            class="{{ $errors->updatePassword->has('current_password') ? 'is-invalid' : '' }}"
            autocomplete="current-password" placeholder="Masukkan password saat ini">
          <button type="button" class="pwd-toggle-eye" data-target="current_password">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        @if($errors->updatePassword->has('current_password'))
        <p class="pwd-error">{{ $errors->updatePassword->first('current_password') }}</p>
        @else
        <p class="pwd-hint">Masukkan password yang sedang Anda gunakan saat ini.</p>
        @endif
      </div>

      <div class="pwd-field">
        <label for="password">Password Baru</label>
        <div class="pwd-input-wrap">
          <input type="password" id="password" name="password"
            class="{{ $errors->updatePassword->has('password') ? 'is-invalid' : '' }}"
            autocomplete="new-password" placeholder="Masukkan password baru"
            oninput="cekKekuatanPassword(this.value)">
          <button type="button" class="pwd-toggle-eye" data-target="password">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        @if($errors->updatePassword->has('password'))
        <p class="pwd-error">{{ $errors->updatePassword->first('password') }}</p>
        @else
        <p class="pwd-hint">Password baru minimal 8 karakter, kombinasi huruf dan angka.</p>
        @endif

        <div class="pwd-strength">
          <span class="pwd-strength-label">Kekuatan Password:</span>
          <div class="pwd-strength-bars">
            <span id="bar1"></span><span id="bar2"></span><span id="bar3"></span><span id="bar4"></span>
          </div>
          <span class="pwd-strength-text" id="strengthText">-</span>
        </div>
      </div>

      <div class="pwd-field">
        <label for="password_confirmation">Konfirmasi Password Baru</label>
        <div class="pwd-input-wrap">
          <input type="password" id="password_confirmation" name="password_confirmation"
            class="{{ $errors->updatePassword->has('password_confirmation') ? 'is-invalid' : '' }}"
            autocomplete="new-password" placeholder="Ulangi password baru">
          <button type="button" class="pwd-toggle-eye" data-target="password_confirmation">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        @if($errors->updatePassword->has('password_confirmation'))
        <p class="pwd-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
        @else
        <p class="pwd-hint">Masukkan kembali password baru Anda.</p>
        @endif
      </div>

      <div class="pwd-actions">
        <button type="reset" class="btn-pwd-batal">Batal</button>
        <button type="submit" class="btn-pwd-simpan"><i class="fa-solid fa-lock"></i> Ubah Password</button>

        @if(session('status') === 'password-updated')
        <span class="pwd-status-saved"><i class="fa-solid fa-circle-check"></i> Password berhasil diperbarui.</span>
        @endif
      </div>
    </form>
  </div>

  {{-- TIPS KEAMANAN PASSWORD --}}
  <div class="pwd-card">
    <div class="pwd-card-title tips">
      <div class="icon-circle"><i class="fa-solid fa-shield-halved"></i></div>
      <div>
        <h3>Tips Keamanan Password</h3>
        <p>Gunakan password yang kuat untuk melindungi akun Anda.</p>
      </div>
    </div>

    <div class="tips-list">
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Gunakan minimal 8 karakter</span></div>
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Kombinasikan huruf besar dan kecil</span></div>
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Gunakan angka (0-9)</span></div>
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Gunakan simbol (!@#$%^&* dll)</span></div>
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Hindari menggunakan informasi pribadi</span></div>
      <div class="tips-item"><i class="fa-solid fa-circle-check"></i><span>Jangan gunakan password yang sama dengan akun lain</span></div>
    </div>
  </div>

</div>

<div class="pwd-info-box">
  <div class="icon-circle"><i class="fa-solid fa-info"></i></div>
  <div>
    <h4>Informasi</h4>
    <p>Password yang kuat membantu melindungi data pasien dan informasi penting lainnya di sistem klinik. Pastikan password Anda tidak dibagikan kepada siapapun.</p>
  </div>
</div>

<div class="pwd-footer">&copy; {{ date('Y') }} Klinik Sehat. Semua hak dilindungi.</div>

@endsection

@push('scripts')
<script>
  // Toggle tampil/sembunyi password
  document.querySelectorAll('.pwd-toggle-eye').forEach(function(btn) {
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

  // Indikator kekuatan password (dihitung di browser, sekadar bantu visual)
  function cekKekuatanPassword(value) {
    var bars = [document.getElementById('bar1'), document.getElementById('bar2'), document.getElementById('bar3'), document.getElementById('bar4')];
    var text = document.getElementById('strengthText');

    bars.forEach(function(b) {
      b.className = '';
    });

    if (!value) {
      text.textContent = '-';
      text.className = 'pwd-strength-text';
      return;
    }

    var score = 0;
    if (value.length >= 8) score++;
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
    text.className = 'pwd-strength-text ' + level;
  }
</script>
@endpush
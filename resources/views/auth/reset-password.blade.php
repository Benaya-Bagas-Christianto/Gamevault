@extends('layouts.auth')

@section('form')
@if (!empty($tokenInvalid))
  <div style="text-align:center;">
    <div style="width:64px; height:64px; margin:0 auto 20px; background:rgba(220,38,38,0.12); border:1px solid #dc2626; display:flex; align-items:center; justify-content:center; color:#dc2626; font-size:26px;">
      <i class="fas fa-exclamation-triangle"></i>
    </div>
    <h1>Link Tidak Valid</h1>
    <p class="subtitle" style="margin-bottom:20px;">Link reset password ini sudah tidak berlaku.</p>
  </div>

  <div style="background:rgba(220,38,38,0.08); border:1px solid rgba(220,38,38,0.4); border-left:4px solid #dc2626; padding:16px; margin-bottom:24px; font-size:0.9rem; color:#fca5a5; line-height:1.6;">
    @error('token')
      {{ $message }}
    @else
      Link reset password tidak valid, sudah pernah digunakan, atau telah kedaluwarsa (berlaku 60 menit). Silakan minta link reset password baru.
    @enderror
  </div>

  <a href="{{ route('password.request') }}" class="btn btn-primary w-full" style="justify-content:center;">
    <i class="fa fa-paper-plane"></i> Minta Link Reset Baru
  </a>

  <p style="text-align:center;margin-top:20px;color:var(--c-mute);font-size:14px;">
    Ingat password kamu?
    <a href="{{ route('login') }}" style="color:var(--c-primary);font-weight:700;">Masuk sekarang</a>
  </p>
@else
  <h1>Reset Password</h1>
  <p class="subtitle">Buat password baru yang kuat untuk akunmu.</p>

  <form method="POST" action="{{ route('password.store') }}" id="reset-password-form">
    @csrf

    {{-- Password Reset Token --}}
    <input type="hidden" name="token" value="{{ $token ?? $request->route('token') }}">

    @php $resetEmail = old('email', $email ?? $request->email); @endphp
    <div class="form-group">
      <label for="email" class="form-label">Alamat Email</label>
      <input id="email" type="email" name="email" value="{{ $resetEmail }}"
             class="form-control {{ $errors->has('email') ? 'input-error' : '' }}"
             placeholder="contoh@email.com" required readonly
             style="opacity:0.85; cursor:not-allowed; background:var(--c-surface-soft);">
      @error('email') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="password" class="form-label">Password Baru</label>
      <div style="position:relative;">
        <input id="password" type="password" name="password"
               class="form-control {{ $errors->has('password') ? 'input-error' : '' }}"
               placeholder="Minimal 8 karakter" required autofocus autocomplete="new-password" style="padding-right:44px;">
        <button type="button" onclick="toggleVisibility('password', this)"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--c-mute);cursor:pointer;padding:0;font-size:16px;line-height:1;transition:color 0.2s;">
          <i class="fas fa-eye"></i>
        </button>
      </div>
      @error('password') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    <div class="form-group">
      <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
      <div style="position:relative;">
        <input id="password_confirmation" type="password" name="password_confirmation"
               class="form-control {{ $errors->has('password_confirmation') ? 'input-error' : '' }}"
               placeholder="Ulangi password baru" required autocomplete="new-password" style="padding-right:44px;">
        <button type="button" onclick="toggleVisibility('password_confirmation', this)"
                style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:var(--c-mute);cursor:pointer;padding:0;font-size:16px;line-height:1;transition:color 0.2s;">
          <i class="fas fa-eye"></i>
        </button>
      </div>
      @error('password_confirmation') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    <button type="submit" id="reset-submit-btn" class="btn btn-primary w-full" style="justify-content:center; margin-top:8px;">
      <i class="fa fa-lock"></i> Simpan Password Baru
    </button>

    <p style="text-align:center;margin-top:24px;color:var(--c-mute);font-size:14px;">
      Ingat password kamu?
      <a href="{{ route('login') }}" style="color:var(--c-primary);font-weight:700;">Masuk sekarang</a>
    </p>
  </form>

  <script>
  function toggleVisibility(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
          input.type = 'text';
          icon.classList.replace('fa-eye', 'fa-eye-slash');
          btn.style.color = 'var(--c-primary)';
      } else {
          input.type = 'password';
          icon.classList.replace('fa-eye-slash', 'fa-eye');
          btn.style.color = 'var(--c-mute)';
      }
  }

  document.getElementById('reset-password-form')?.addEventListener('submit', function() {
      const btn = document.getElementById('reset-submit-btn');
      if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
      }
  });
  </script>
@endif
@endsection

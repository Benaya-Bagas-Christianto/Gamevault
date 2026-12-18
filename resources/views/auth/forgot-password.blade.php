@extends('layouts.auth')

@section('form')
@if (session('status'))
  <div style="text-align:center;">
    <div style="width:60px; height:60px; margin:0 auto 18px; background:rgba(118,185,0,0.12); border:1px solid var(--c-primary); display:flex; align-items:center; justify-content:center; color:var(--c-primary); font-size:24px;">
      <i class="fas fa-envelope-open-text"></i>
    </div>
    <h1>Cek Email Kamu!</h1>
    <p class="subtitle" style="margin-bottom:24px;">
      Instruksi reset password telah dikirimkan ke alamat email akun kamu.
    </p>
  </div>

  <div style="background:rgba(118,185,0,0.08); border:1px solid rgba(118,185,0,0.45); padding:18px 20px; margin-bottom:24px; text-align:left;">
    <div style="color:var(--c-primary); font-weight:700; font-size:0.95rem; margin-bottom:10px; display:flex; align-items:center; gap:8px;">
      <i class="fa fa-check-circle"></i>
      <span>Link Reset Password Terkirim</span>
    </div>
    <p style="margin:0 0 12px 0; font-size:0.9rem; color:var(--c-ink); line-height:1.65;">
      Silakan buka kotak masuk email
      @if (session('submitted_email'))
        <strong style="color:var(--c-primary); word-break:break-word;">{{ session('submitted_email') }}</strong>
      @else
        yang baru saja kamu masukkan
      @endif
      lalu klik tombol <strong>Reset Password Sekarang</strong> di dalamnya untuk membuat password baru.
    </p>
    <div style="padding-top:10px; border-top:1px solid rgba(118,185,0,0.2); font-size:0.8rem; color:var(--c-mute); line-height:1.55;">
      <i class="fas fa-info-circle" style="color:var(--c-primary); margin-right:5px;"></i>
      Belum menerima email? Periksa folder <strong>Spam / Promosi</strong> atau tunggu beberapa saat sebelum mencoba lagi.
    </div>
  </div>

  <a href="{{ route('login') }}" class="btn btn-primary w-full" style="justify-content:center;">
    <i class="fa fa-arrow-left"></i> Kembali ke Halaman Login
  </a>

  <p style="text-align:center;margin-top:20px;color:var(--c-mute);font-size:14px;">
    Salah memasukkan alamat email?
    <a href="{{ route('password.request') }}" style="color:var(--c-primary);font-weight:700;">Gunakan email lain</a>
  </p>
@else
  <h1>Lupa Password?</h1>
  <p class="subtitle">Tenang! Masukkan email kamu dan kami akan kirimkan link untuk reset password.</p>

  <form method="POST" action="{{ route('password.email') }}" id="forgot-password-form">
    @csrf

    <div class="form-group">
      <label for="email" class="form-label">Alamat Email</label>
      <input id="email" type="email" name="email" value="{{ old('email') }}"
             class="form-control {{ $errors->has('email') ? 'input-error' : '' }}"
             placeholder="contoh@email.com" required autofocus>
      @error('email') <div class="error-msg">{{ $message }}</div> @enderror
    </div>

    <button type="submit" id="forgot-submit-btn" class="btn btn-primary w-full" style="justify-content:center; margin-top:8px;">
      <i class="fa fa-paper-plane"></i> Kirim Link Reset Password
    </button>

    <p style="text-align:center;margin-top:24px;color:var(--c-mute);font-size:14px;">
      Ingat password kamu?
      <a href="{{ route('login') }}" style="color:var(--c-primary);font-weight:700;">Masuk sekarang</a>
    </p>
  </form>

  <script>
  document.getElementById('forgot-password-form')?.addEventListener('submit', function() {
      const btn = document.getElementById('forgot-submit-btn');
      if (btn) {
          btn.disabled = true;
          btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim Link...';
      }
  });
  </script>
@endif
@endsection

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Daftar Guru — Rumah Pendidikan Qur'an Imarah</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@500;600;700;800&family=Plus+Jakarta+Sans:ital,wght@0,400;0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/landing.css') }}">
<style>
    /* Styling tambahan khusus untuk form daftar guru, memakai variabel warna yang sama dari landing.css */
    .register-section{ padding:90px 0 100px; }
    .register-card{
        max-width:640px; margin:0 auto;
        background:#fff;
        border-radius:var(--radius-lg);
        box-shadow:var(--shadow-card);
        padding:40px 34px;
        border:1px solid rgba(28,44,134,0.06);
    }
    .register-card h2{
        font-family:var(--font-display);
        color:var(--navy-deep);
        margin:0 0 6px;
        font-size:1.6rem;
    }
    .register-card p.reg-desc{
        color:#5a5f7a; margin:0 0 28px; font-size:0.95rem;
    }
    .reg-group{ margin-bottom:18px; }
    .reg-group label{
        display:block; font-weight:600; color:var(--navy-deep);
        margin-bottom:6px; font-size:0.9rem;
    }
    .reg-group input,
    .reg-group textarea{
        width:100%;
        padding:12px 14px;
        border:1.5px solid #dfe2f2;
        border-radius:10px;
        font-family:var(--font-body);
        font-size:0.95rem;
        transition:border-color .15s ease;
    }
    .reg-group input:focus,
    .reg-group textarea:focus{
        outline:none; border-color:var(--navy-light);
    }
    .reg-error{ color:#d64545; font-size:0.82rem; margin-top:4px; display:block; }
    .reg-row{ display:grid; grid-template-columns:1fr 1fr; gap:16px; }
    @media (max-width:560px){ .reg-row{ grid-template-columns:1fr; } }
    .reg-submit{
        width:100%; border:none; cursor:pointer;
        margin-top:8px;
    }
    .reg-alert{
        background:#fdecec; color:#a02020; border:1px solid #f3bcbc;
        padding:12px 16px; border-radius:10px; margin-bottom:20px; font-size:0.88rem;
    }
    .reg-login-link{
        text-align:center; margin-top:20px; font-size:0.9rem; color:#5a5f7a;
    }
    .reg-login-link a{ color:var(--navy-light); font-weight:600; }
</style>
</head>
<body>

<!-- ============ NAV (sama seperti landing page) ============ -->
<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <span class="brand-mark" style="background-color: #0a3b6e;">
      <img src="{{ asset('images/logo1.png') }}" alt="">
      </span>
      <span class="brand-name">{{ $settings['brand_name'] ?? 'Rumah Imarah' }}</span>
    </div>
    <a class="topbar-cta" href="{{ url('/') }}">
      &larr; Kembali ke Beranda
    </a>
  </div>
</header>

<!-- ============ HERO (banner sama seperti landing page) ============ -->
<section class="hero">
  <div class="hero-grid-bg" aria-hidden="true"></div>
  <svg class="deco star1" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0 L23 15 L40 20 L23 25 L20 40 L17 25 L0 20 L17 15 Z"/></svg>
  <svg class="deco bolt1" viewBox="0 0 30 46" aria-hidden="true"><path d="M22 0 4 26h10L6 46l22-27H18Z"/></svg>
  <svg class="deco star2" viewBox="0 0 40 40" aria-hidden="true"><path d="M20 0 L23 15 L40 20 L23 25 L20 40 L17 25 L0 20 L17 15 Z"/></svg>

  <div class="hero-inner">
    <p class="eyebrow">{{ $settings['hero_eyebrow'] ?? "Rumah Pendidikan Qur'an Imarah" }}</p>
    <h1 class="bubble-title">
      <span class="line">{{ $settings['hero_title_line1'] ?? 'Les Privat' }}</span>
      <span class="line line-accent">{{ $settings['hero_title_line2'] ?? 'Mengaji' }}</span>
    </h1>
    <p class="ribbon">Pendaftaran Guru / Ustadz</p>
    <p class="tagline">Yuk bergabung, berbagi ilmu Al-Qur'an bersama kami.</p>
    <div class="hero-actions">
      <a class="btn btn-wa" href="#form-daftar">
        <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor" aria-hidden="true"><path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12Zm0 2.5c-3.3 0-9.8 1.6-9.8 4.9v2.4h19.6v-2.4c0-3.3-6.5-4.9-9.8-4.9Z"/></svg>
        Daftar Sekarang
      </a>
      <a class="btn btn-ghost" href="{{ url('/#program') }}">Lihat Program</a>
    </div>
  </div>
</section>

<!-- ============ FORM DAFTAR GURU ============ -->
<section class="register-section" id="form-daftar">
  <div class="section-inner">
    <div class="register-card">
      <h2>Formulir Pendaftaran Guru</h2>
      <p class="reg-desc">Lengkapi data di bawah ini. Setelah daftar, Anda akan diarahkan ke dashboard untuk melengkapi berkas.</p>

      @if ($errors->any())
        <div class="reg-alert">
          <strong>Periksa kembali data yang diisi:</strong>
          <ul style="margin:8px 0 0; padding-left:18px;">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('guru.register') }}">
        @csrf

        <div class="reg-group">
          <label for="name">Nama Lengkap</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="reg-group">
          <label for="alamat">Alamat</label>
          <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat') }}</textarea>
        </div>

        <div class="reg-row">
          <div class="reg-group">
            <label for="no_ktp">No. KTP</label>
            <input type="text" id="no_ktp" name="no_ktp" value="{{ old('no_ktp') }}" inputmode="numeric" required>
          </div>
          <div class="reg-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
          </div>
        </div>

        <div class="reg-group">
          <label for="lulusan">Lulusan (Pendidikan Terakhir)</label>
          <input type="text" id="lulusan" name="lulusan" value="{{ old('lulusan') }}" placeholder="Contoh: S1 Pendidikan Agama Islam" required>
        </div>

        <div class="reg-group">
          <label for="email">Email</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="reg-row">
          <div class="reg-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="6" required>
          </div>
          <div class="reg-group">
            <label for="password_confirmation">Ulangi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="6" required>
          </div>
        </div>

        <button type="submit" class="btn btn-wa reg-submit">Daftar Sekarang</button>
      </form>

      <p class="reg-login-link">Sudah punya akun? <a href="{{ route('guru.login.form') }}">Login di sini</a></p>
    </div>
  </div>
</section>

</body>
</html>

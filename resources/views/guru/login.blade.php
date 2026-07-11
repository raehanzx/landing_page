<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Guru — Rumah Pendidikan Qur'an Imarah</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{  asset('css/landing.css') }}">
<style>
    body{ min-height:100vh; display:flex; align-items:center; justify-content:center; background:var(--navy-deep); }
    .login-card{
        max-width:420px; width:92%;
        background:#fff; border-radius:var(--radius-lg);
        box-shadow:var(--shadow-card);
        padding:38px 32px;
    }
    .login-card h1{
        font-family:var(--font-display); color:var(--navy-deep);
        font-size:1.5rem; margin:0 0 6px; text-align:center;
    }
    .login-card p.sub{ text-align:center; color:#5a5f7a; margin:0 0 26px; font-size:0.92rem; }
    .lg-group{ margin-bottom:16px; }
    .lg-group label{ display:block; font-weight:600; color:var(--navy-deep); margin-bottom:6px; font-size:0.88rem; }
    .lg-group input{ width:100%; padding:11px 14px; border:1.5px solid #dfe2f2; border-radius:10px; font-family:var(--font-body); }
    .lg-group input:focus{ outline:none; border-color:var(--navy-light); }
    .lg-error{ color:#d64545; font-size:0.82rem; margin-top:4px; display:block; }
    .lg-submit{ width:100%; border:none; cursor:pointer; margin-top:6px; justify-content:center; }
    .lg-alert{ background:#fdecec; color:#a02020; border:1px solid #f3bcbc; padding:10px 14px; border-radius:10px; margin-bottom:18px; font-size:0.85rem; }
    .lg-link{ text-align:center; margin-top:18px; font-size:0.88rem; color:#5a5f7a; }
    .lg-link a{ color:var(--navy-light); font-weight:600; }
</style>
</head>
<body>

<div class="login-card">
    <h1>Login Guru</h1>
    <p class="sub">Masuk untuk melengkapi berkas pendaftaran Anda.</p>

    @if ($errors->any())
        <div class="lg-alert">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('guru.login') }}">
        @csrf
        <div class="lg-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="lg-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-wa lg-submit">Login</button>
    </form>

    <p class="lg-link">Belum punya akun? <a href="{{ route('guru.register.form') }}">Daftar sebagai guru</a></p>
</div>

</body>
</html>

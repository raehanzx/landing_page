<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .btn-login-custom:hover {
            background-color: #001f52 !important;
            transform: translateY(-1px);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-3">

<div class="container">
    <div class="row justify-content-center w-100 m-0">
        <div class="col-md-10 col-lg-8 p-0">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="row g-0">
                    
                    <div class="col-md-5 d-none d-md-flex flex-column justify-content-center text-white p-5" 
                         style="background: linear-gradient(135deg, #002D74 0%, #04619f 100%);">
                        <h3 class="fw-bold mb-3">Selamat Datang!</h3>
                        <p class="small text-white-50 lh-lg mb-0">
                            Masuk ke akun Anda untuk mengakses Dashboard Admin Les Privat. Kelola data seluruh informasi website dengan mudah dan aman.
                        </p>
                    </div>

                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h4 class="fw-bold text-dark mb-1">{{ __('Masuk') }}</h4>
                            <p class="text-muted small">Akses kembali akun Anda di sini.</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label text-muted small fw-bold">{{ __('Alamat Email') }}</label>
                                <input id="email" type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="nama@email.com"
                                       style="font-size: 0.95rem;">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label text-muted small fw-bold">{{ __('Kata Sandi') }}</label>
                                <input id="password" type="password" class="form-control form-control-lg rounded-3 @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="current-password" placeholder="••••••••"
                                       style="font-size: 0.95rem;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label text-muted small" for="remember">
                                        {{ __('Ingat saya') }}
                                    </label>
                                </div>
                                @if (Route::has('password.request'))
                                    <a class="text-decoration-none small fw-medium" href="{{ route('password.request') }}" style="color: #002D74;">
                                        {{ __('Lupa sandi?') }}
                                    </a>
                                @endif
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-lg text-white fw-semibold rounded-3 py-2.5 shadow-sm btn-login-custom" 
                                        style="background-color: #002D74; font-size: 1rem; transition: all 0.2s;">
                                    {{ __('Masuk Sekarang') }}
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-bold" style="color: #002D74;">Daftar di sini</a></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
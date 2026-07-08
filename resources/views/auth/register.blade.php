<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Klinik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f4f6f9;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .btn-register-custom:hover {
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
                        <h3 class="fw-bold mb-3">Gabung Bersama Kami</h3>
                        <p class="small text-white-50 lh-lg mb-0">
                            Daftarkan akun baru untuk mengakses sistem administrasi Website Les Privat. Setelah akun dibuat, Anda dapat mengelola seluruh konten website.
                        </p>
                    </div>

                    <div class="col-md-7 p-4 p-md-5 bg-white">
                        <div class="mb-4">
                            <h4 class="fw-bold text-dark mb-1">{{ __('Daftar Akun') }}</h4>
                            <p class="text-muted small">Lengkapi data di bawah ini untuk membuat akun baru.</p>
                        </div>

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="name" class="form-label text-muted small fw-bold">{{ __('Nama Lengkap') }}</label>
                                <input id="name" type="text" class="form-control form-control-lg rounded-3 @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus placeholder="Nama lengkap Anda"
                                       style="font-size: 0.95rem;">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label text-muted small fw-bold">{{ __('Alamat Email') }}</label>
                                <input id="email" type="email" class="form-control form-control-lg rounded-3 @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@email.com"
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
                                       name="password" required autocomplete="new-password" placeholder="••••••••"
                                       style="font-size: 0.95rem;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="password-confirm" class="form-label text-muted small fw-bold">{{ __('Konfirmasi Kata Sandi') }}</label>
                                <input id="password-confirm" type="password" class="form-control form-control-lg rounded-3" 
                                       name="password_confirmation" required autocomplete="new-password" placeholder="••••••••"
                                       style="font-size: 0.95rem;">
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-lg text-white fw-semibold rounded-3 py-2.5 shadow-sm btn-register-custom" 
                                        style="background-color: #002D74; font-size: 1rem; transition: all 0.2s;">
                                    {{ __('Daftar Sekarang') }}
                                </button>
                            </div>
                        </form>

                        <div class="text-center mt-4">
                            <span class="text-muted small">Sudah punya akun? <a href="{{ route('login') }}" class="text-decoration-none fw-bold" style="color: #002D74;">Masuk di sini</a></span>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
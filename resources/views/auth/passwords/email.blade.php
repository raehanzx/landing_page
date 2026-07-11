@extends('layouts.app')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center p-0" style="background-color: #ffffff; z-index: 9999; overflow-y: auto;">
    <div class="row g-0 w-100 min-vh-100">
        
        <div class="col-md-5 d-none d-md-flex flex-column justify-content-center px-5 text-white animate-fade-in" style="background-color: #004085; min-vh-100;">
            <h1 class="fw-bold mb-4" style="font-size: 2.5rem; color: #ffffff !important;">Selamat Datang!</h1>
            <p class="fs-5 opacity-75" style="line-height: 1.6; color: #ffffff !important;">
                Masuk ke akun Anda untuk mengakses Dashboard Admin Les Privat. Kelola data seluruh informasi website dengan mudah dan aman.
            </p>
        </div>

        <div class="col-md-7 d-flex align-items-center justify-content-center px-4 py-5" style="background-color: #ffffff;">
            <div class="w-100" style="max-width: 440px;">
                
                <h2 class="fw-bold text-dark mb-2" style="font-size: 2rem;">Lupa Sandi?</h2>
                <p class="text-muted mb-4" style="font-size: 0.95rem;">Masukkan alamat email Anda, kami akan mengirimkan link untuk mengatur ulang kata sandi Anda.</p>

                @if (session('status'))
                    <div class="alert alert-success border-0 text-white mb-4" role="alert" style="background-color: #28a745; border-radius: 8px;">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold text-secondary" style="font-size: 0.9rem;">Alamat Email</label>
                        <input id="email" type="email" class="form-control py-2.5 @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus style="background-color: #eef4ff; border: 1px solid #b4d3fe; border-radius: 8px;">
                        
                        @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <button type="submit" class="btn text-white w-100 py-2.5 fw-bold shadow-sm" style="background-color: #002d72; border-radius: 8px; font-size: 1rem; border: none;">
                            Kirim Link Reset
                        </button>
                    </div>

                    <div class="text-center" style="font-size: 0.9rem;">
                        <span class="text-muted">Sudah ingat sandi Anda? <a href="{{ route('login') }}" class="fw-bold text-decoration-none" style="color: #002d72;">Masuk di sini</a></span>
                    </div>
                </form>

            </div>
        </div>

    </div>
</div>
@endsection
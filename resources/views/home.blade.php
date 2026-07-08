@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">{{ __('Dashboard') }}</div>
            <div class="card-body">
                @if (session('status'))
                    <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                @endif
                {{ __('You are logged in!') }}
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-settings.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-sliders-h fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Teks Hero &amp; Umum</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-programs.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-graduation-cap fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Kartu Program</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-moments.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-images fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Galeri / Moments</h5>
            </div>
        </a>
    </div>
    <div class="col-md-3 col-sm-6">
        <a href="{{ route('landing-why-points.index') }}" class="card text-decoration-none">
            <div class="card-body text-center">
                <i class="fas fa-check-circle fa-2x mb-2 text-primary"></i>
                <h5 class="mb-0">Tujuan Kami</h5>
            </div>
        </a>
    </div>
</div>
@endsection

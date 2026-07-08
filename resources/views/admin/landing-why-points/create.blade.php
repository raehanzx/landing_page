@extends('layouts.admin')

@section('title', 'Tambah Poin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Poin</h3>
    </div>

    <form action="{{ route('landing-why-points.store') }}" method="POST">
        @csrf
        @include('admin.landing-why-points._form')
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-why-points.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

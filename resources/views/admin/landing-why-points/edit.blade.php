@extends('layouts.admin')

@section('title', 'Edit Poin')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Poin</h3>
    </div>

    <form action="{{ route('landing-why-points.update', $point) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.landing-why-points._form', ['point' => $point])
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-why-points.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Moment')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Moment</h3>
    </div>

    <form action="{{ route('landing-moments.store') }}" method="POST">
        @csrf
        @include('admin.landing-moments._form')
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-moments.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

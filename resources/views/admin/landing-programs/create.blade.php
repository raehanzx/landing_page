@extends('layouts.admin')

@section('title', 'Tambah Program')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Program</h3>
    </div>

    <form action="{{ route('landing-programs.store') }}" method="POST">
        @csrf
        @include('admin.landing-programs._form')
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-programs.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tambah Foto Galeri')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Tambah Foto Galeri</h3>
    </div>

    <form action="{{ route('landing-gallery-photos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.landing-gallery-photos._form')
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-gallery-photos.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Galeri Foto')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Galeri Foto (yang muncul di landing page)</h3>
        <a href="{{ route('landing-gallery-photos.create') }}" class="btn btn-primary btn-sm">+ Tambah Foto</a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th style="width:140px">Preview</th>
                    <th>Caption</th>
                    <th style="width:80px">Urutan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($photos as $i => $photo)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ asset('storage/' . $photo->image_path) }}" style="width:110px;height:70px;object-fit:cover;border-radius:6px;"></td>
                    <td>{{ $photo->caption }}</td>
                    <td>{{ $photo->sort_order }}</td>
                    <td>
                        <a href="{{ route('landing-gallery-photos.edit', $photo) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('landing-gallery-photos.destroy', $photo) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus foto ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada foto.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Tujuan Kami')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Tujuan Kami</h3>
        <a href="{{ route('landing-why-points.create') }}" class="btn btn-primary btn-sm">+ Tambah Poin</a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th style="width:80px">Urutan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($whyPoints as $point)
                <tr>
                    <td>{{ $point->number }}</td>
                    <td>{{ $point->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($point->description, 70) }}</td>
                    <td>{{ $point->sort_order }}</td>
                    <td>
                        <a href="{{ route('landing-why-points.edit', $point) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('landing-why-points.destroy', $point) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus poin ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Belum ada data.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

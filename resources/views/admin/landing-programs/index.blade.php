@extends('layouts.admin')

@section('title', 'Kartu Program')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Kartu Program</h3>
        <a href="{{ route('landing-programs.create') }}" class="btn btn-primary btn-sm">+ Tambah Program</a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th style="width:60px">Icon</th>
                    <th>Judul</th>
                    <th>Deskripsi</th>
                    <th style="width:80px">Urutan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($programs as $i => $program)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td style="font-size:1.3rem">{{ $program->icon }}</td>
                    <td>{{ $program->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($program->description, 70) }}</td>
                    <td>{{ $program->sort_order }}</td>
                    <td>
                        <a href="{{ route('landing-programs.edit', $program) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('landing-programs.destroy', $program) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus program ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Belum ada program.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

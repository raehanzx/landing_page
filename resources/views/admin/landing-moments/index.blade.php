@extends('layouts.admin')

@section('title', 'Galeri / Moments')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Galeri / Moments</h3>
        <a href="{{ route('landing-moments.create') }}" class="btn btn-primary btn-sm">+ Tambah Moment</a>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:60px">No</th>
                    <th>Caption</th>
                    <th style="width:100px">Art Type</th>
                    <th style="width:80px">Urutan</th>
                    <th style="width:160px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($moments as $i => $moment)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $moment->caption }}</td>
                    <td>{{ $moment->art_type }}</td>
                    <td>{{ $moment->sort_order }}</td>
                    <td>
                        <a href="{{ route('landing-moments.edit', $moment) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('landing-moments.destroy', $moment) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus moment ini?')">Hapus</button>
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

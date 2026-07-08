@extends('layouts.admin')

@section('title', 'Teks Hero & Umum')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Teks Hero &amp; Umum</h3>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th style="width:30%">Key</th>
                    <th>Isi</th>
                    <th style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($settings as $setting)
                <tr>
                    <td><code>{{ $setting->key }}</code></td>
                    <td>{{ \Illuminate\Support\Str::limit($setting->value, 80) }}</td>
                    <td>
                        <a href="{{ route('landing-settings.edit', $setting) }}" class="btn btn-warning btn-sm">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Belum ada data. Jalankan seeder terlebih dahulu.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

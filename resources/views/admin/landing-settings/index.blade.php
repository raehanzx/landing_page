@extends('layouts.admin')

@section('title', 'Teks Hero & Umum')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Teks Hero &amp; Umum</h3>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Termasuk foto kantor (footer) dan alamat untuk peta lokasi.</p>
    </div>

    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:25%">Key</th>
                    <th>Isi</th>
                    <th style="width:100px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($settings as $setting)
                <tr>
                    <td><code>{{ $setting->key }}</code></td>
                    <td>
                        @if(in_array($setting->key, $imageKeys))
                            @if($setting->value)
                                <img src="{{ str_starts_with($setting->value, 'site/') ? asset('storage/' . $setting->value) : asset($setting->value) }}" style="width:120px;height:75px;object-fit:cover;border-radius:6px;">
                            @else
                                <span class="text-muted">Belum ada foto</span>
                            @endif
                        @else
                            {{ \Illuminate\Support\Str::limit($setting->value, 80) }}
                        @endif
                    </td>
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

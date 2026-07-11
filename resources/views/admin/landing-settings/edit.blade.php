@extends('layouts.admin')

@section('title', 'Edit')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit: <code>{{ $setting->key }}</code></h3>
    </div>

    <form action="{{ route('landing-settings.update', $setting) }}" method="POST" @if($isImage) enctype="multipart/form-data" @endif>
        @csrf
        @method('PUT')
        <div class="card-body">
            @if($isImage)
                @if($setting->value)
                    <div class="form-group">
                        <label>Foto Saat Ini</label>
                        <div>
                            <img src="{{ str_starts_with($setting->value, 'site/') ? asset('storage/' . $setting->value) : asset($setting->value) }}" style="max-width:320px;border-radius:8px;">
                        </div>
                    </div>
                @endif
                <div class="form-group">
                    <label>Ganti Foto</label>
                    <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                    @error('image')<small class="text-danger">{{ $message }}</small>@enderror
                    <small class="text-muted">Kosongkan kalau tidak ingin mengganti foto.</small>
                </div>
            @else
                <div class="form-group">
                    <label>Isi Teks</label>
                    @if(str_contains($setting->key, 'address') || $setting->key === 'maps_address')
                        <input type="text" name="value" class="form-control" value="{{ old('value', $setting->value) }}" placeholder="Contoh: Jl. Contoh No. 10, Palembang">
                        <small class="text-muted">Alamat ini dipakai untuk menampilkan peta lokasi di landing page.</small>
                    @else
                        <textarea name="value" rows="4" class="form-control">{{ old('value', $setting->value) }}</textarea>
                    @endif
                    @error('value')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            @endif
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-settings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

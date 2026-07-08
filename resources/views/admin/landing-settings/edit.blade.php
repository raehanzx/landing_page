@extends('layouts.admin')

@section('title', 'Edit Teks')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit: <code>{{ $setting->key }}</code></h3>
    </div>

    <form action="{{ route('landing-settings.update', $setting) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="form-group">
                <label>Isi Teks</label>
                <textarea name="value" rows="4" class="form-control">{{ old('value', $setting->value) }}</textarea>
                @error('value')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('landing-settings.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection

@php $photo = $photo ?? null; @endphp
<div class="card-body">
    @if($photo && $photo->image_path)
        <div class="form-group">
            <label>Foto Saat Ini</label>
            <div><img src="{{ asset('storage/' . $photo->image_path) }}" style="max-width:280px;border-radius:8px;"></div>
        </div>
    @endif

    <div class="form-group">
        <label>{{ $photo ? 'Ganti Foto (kosongkan kalau tidak ingin ganti)' : 'Pilih Foto' }}</label>
        <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp" {{ $photo ? '' : 'required' }}>
        @error('image')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Caption</label>
        <input type="text" name="caption" class="form-control" value="{{ old('caption', $photo->caption ?? '') }}" placeholder="Contoh: Belajar berdua, saling menyimak bacaan">
        @error('caption')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $photo->sort_order ?? 0) }}">
        @error('sort_order')<small class="text-danger">{{ $message }}</small>@enderror
    </div>
</div>

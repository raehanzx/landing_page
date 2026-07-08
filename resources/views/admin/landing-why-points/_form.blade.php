@php $point = $point ?? null; @endphp
<div class="card-body">
    <div class="form-group">
        <label>Nomor (contoh: 01)</label>
        <input type="text" name="number" class="form-control" maxlength="4" value="{{ old('number', $point->number ?? '') }}" required>
        @error('number')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $point->title ?? '') }}" required>
        @error('title')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" rows="3" class="form-control" required>{{ old('description', $point->description ?? '') }}</textarea>
        @error('description')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $point->sort_order ?? 0) }}">
        @error('sort_order')<small class="text-danger">{{ $message }}</small>@enderror
    </div>
</div>

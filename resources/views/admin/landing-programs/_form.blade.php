@php $program = $program ?? null; @endphp
<div class="card-body">
    <div class="form-group">
        <label>Icon (emoji, contoh: 🎯)</label>
        <input type="text" name="icon" class="form-control" value="{{ old('icon', $program->icon ?? '') }}">
        @error('icon')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Judul</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $program->title ?? '') }}" required>
        @error('title')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Deskripsi</label>
        <textarea name="description" rows="3" class="form-control" required>{{ old('description', $program->description ?? '') }}</textarea>
        @error('description')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $program->sort_order ?? 0) }}">
        @error('sort_order')<small class="text-danger">{{ $message }}</small>@enderror
    </div>
</div>

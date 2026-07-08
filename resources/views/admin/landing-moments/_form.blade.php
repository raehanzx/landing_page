@php $moment = $moment ?? null; @endphp
<div class="card-body">
    <div class="form-group">
        <label>Caption</label>
        <textarea name="caption" rows="2" class="form-control" required>{{ old('caption', $moment->caption ?? '') }}</textarea>
        @error('caption')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Art Type (pilih ilustrasi)</label>
        <select name="art_type" class="form-control" required>
            @php $selected = old('art_type', $moment->art_type ?? 1); @endphp
            <option value="1" {{ $selected == 1 ? 'selected' : '' }}>1 — Satu Orang</option>
            <option value="2" {{ $selected == 2 ? 'selected' : '' }}>2 — Buku terbuka</option>
            <option value="3" {{ $selected == 3 ? 'selected' : '' }}>3 — Dua orang</option>
        </select>
        @error('art_type')<small class="text-danger">{{ $message }}</small>@enderror
    </div>

    <div class="form-group">
        <label>Urutan Tampil</label>
        <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', $moment->sort_order ?? 0) }}">
        @error('sort_order')<small class="text-danger">{{ $message }}</small>@enderror
    </div>
</div>

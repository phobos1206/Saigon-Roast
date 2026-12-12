<form method="POST" action="{{ $action }}" class="card p-4" style="max-width: 640px;">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="mb-3">
        <label class="form-label fw-semibold">Tên danh mục *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}"
               class="form-control @error('name') is-invalid @enderror" maxlength="100" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label fw-semibold">Mô tả</label>
        <textarea name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <input type="hidden" name="is_active" value="0">
    <div class="form-check form-switch mb-4">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $category->is_active))>
        <label class="form-check-label" for="is_active">Hiển thị</label>
    </div>
    <div class="d-flex gap-2">
        <button type="submit" class="btn btn-coffee">Lưu</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div>
</form>

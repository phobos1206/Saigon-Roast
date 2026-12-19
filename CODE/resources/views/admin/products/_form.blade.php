@php
    $img = $product->image;
    $imgSrc = $img ? (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset('storage/' . $img)) : null;
@endphp

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" class="card p-4">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label fw-semibold">Tên sản phẩm *</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}"
                   class="form-control @error('name') is-invalid @enderror" maxlength="150" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Danh mục</label>
            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror">
                <option value="">-- Không có --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) old('category_id', $product->category_id) === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Giá niêm yết (VND) *</label>
            <input type="number" name="price" min="0" step="1" value="{{ old('price', $product->price) }}"
                   class="form-control @error('price') is-invalid @enderror" required>
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Tồn kho *</label>
            <input type="number" name="stock" min="0" step="1" value="{{ old('stock', $product->stock) }}"
                   class="form-control @error('stock') is-invalid @enderror" required>
            @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Khối lượng (gram) *</label>
            <input type="number" name="weight_grams" min="1" step="1" value="{{ old('weight_grams', $product->weight_grams) }}"
                   class="form-control @error('weight_grams') is-invalid @enderror" required>
            @error('weight_grams')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-4">
            <label class="form-label fw-semibold">Mức rang</label>
            <select name="roast_level" class="form-select">
                <option value="">-- Chưa chọn --</option>
                @foreach(['Light', 'Medium', 'Dark'] as $lv)
                    <option value="{{ $lv }}" @selected(old('roast_level', $product->roast_level) === $lv)>{{ $lv }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Vùng trồng</label>
            <input type="text" name="origin" value="{{ old('origin', $product->origin) }}" class="form-control" maxlength="100">
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Hương vị</label>
            <input type="text" name="tasting_notes" value="{{ old('tasting_notes', $product->tasting_notes) }}" class="form-control" maxlength="255">
        </div>

        <div class="col-12">
            <label class="form-label fw-semibold">Mô tả</label>
            <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $product->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Ảnh (JPG/PNG/WebP, tối đa 2MB)</label>
            <input type="file" name="image" id="image-input" accept="image/jpeg,image/png,image/webp"
                   class="form-control @error('image') is-invalid @enderror">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <img id="image-preview" src="{{ $imgSrc }}" alt="Ảnh sản phẩm"
                 class="img-thumbnail {{ $imgSrc ? '' : 'd-none' }}" style="max-height: 120px;">
        </div>

        <div class="col-12">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                       @checked(old('is_active', $product->is_active))>
                <label class="form-check-label" for="is_active">Đang bán</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-coffee">Lưu</button>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div>
</form>

@push('scripts')
<script>
// Xem trước ảnh ngay khi chọn file (không cần gửi lên server)
document.getElementById('image-input').addEventListener('change', (e) => {
    const file = e.target.files[0];
    const preview = document.getElementById('image-preview');
    if (!file) return;
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('d-none');
});
</script>
@endpush

@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'Add product')

@section('content')
<h2 class="mb-4 fw-bold">{{ $product->exists ? 'Edit product' : 'Add product' }}</h2>

<div class="card p-4">
    <form method="POST" enctype="multipart/form-data"
          action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
        @csrf
        @if($product->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Product name *</label>
                <input type="text" name="name" maxlength="150" required
                       class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $product->name) }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Category *</label>
                <select name="category_id" required class="form-select @error('category_id') is-invalid @enderror">
                    <option value="">— Select —</option>
                    @foreach($categories as $c)
                        <option value="{{ $c->id }}" @selected((string) old('category_id', $product->category_id) === (string) $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Price (VND) *</label>
                <input type="number" name="price" min="1000" step="1000" required
                       class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $product->price) }}">
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Stock *</label>
                <input type="number" name="stock" min="0" required
                       class="form-control @error('stock') is-invalid @enderror" value="{{ old('stock', $product->stock) }}">
                @error('stock')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label">Roast</label>
                <select name="roast_level" class="form-select">
                    <option value="">—</option>
                    @foreach(\App\Models\Product::ROASTS as $key => $label)
                        <option value="{{ $key }}" @selected(old('roast_level', $product->roast_level) === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Weight (g)</label>
                <input type="number" name="weight_grams" min="1"
                       class="form-control @error('weight_grams') is-invalid @enderror" value="{{ old('weight_grams', $product->weight_grams) }}">
                @error('weight_grams')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Origin</label>
                <input type="text" name="origin" maxlength="100" class="form-control" value="{{ old('origin', $product->origin) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Image (jpg/png/webp, ≤ 2MB)</label>
                <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @if($product->image_url)
                    <img src="{{ $product->image_url }}" alt="" class="mt-2 rounded" style="height:80px">
                @endif
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                           @checked(old('is_active', $product->is_active))>
                    <label class="form-check-label" for="is_active">Show in store</label>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-coffee">Save</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-link">Cancel</a>
        </div>
    </form>
</div>
@endsection

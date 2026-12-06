@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Products</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-coffee">+ Add product</a>
</div>

<form method="GET" action="{{ route('admin.products.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Search by name</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Category</label>
            <select name="category" class="form-select">
                <option value="">All</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) request('category') === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <div class="form-check mb-2">
                <input class="form-check-input" type="checkbox" name="low_stock" value="1" id="low_stock" @checked(request()->boolean('low_stock'))>
                <label class="form-check-label" for="low_stock">Low stock (≤ {{ \App\Models\Product::LOW_STOCK }})</label>
            </div>
        </div>
        <div class="col-md-2"><button class="btn btn-coffee w-100">Filter</button></div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th></th><th>Name</th><th>Category</th><th>Roast</th><th class="text-end">Price</th><th class="text-center">Stock</th><th>Visible</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td style="width:56px">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="" class="rounded" style="width:48px;height:48px;object-fit:cover">
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td>{{ $product->category?->name ?? '—' }}</td>
                        <td>{{ \App\Models\Product::ROASTS[$product->roast_level] ?? '—' }}</td>
                        <td class="text-end">{{ number_format($product->price) }} VND</td>
                        <td class="text-center">
                            <span class="badge {{ $product->stock == 0 ? 'bg-danger' : ($product->stock <= \App\Models\Product::LOW_STOCK ? 'bg-warning text-dark' : 'bg-success') }}">{{ $product->stock }}</span>
                        </td>
                        <td>{{ $product->is_active ? 'Visible' : 'Hidden' }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Delete this product?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">No products found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

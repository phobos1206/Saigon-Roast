@extends('layouts.app')

@section('title', 'Shop')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Our Coffee Products</h2>

    <form action="{{ route('products.index') }}" method="GET" class="card card-body shadow-sm mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1" for="search">Search</label>
                <input id="search" type="text" name="search" class="form-control" placeholder="Search coffee..." value="{{ request('search') }}">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="category">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="roast">Roast level</label>
                <select id="roast" name="roast" class="form-select">
                    <option value="">Any</option>
                    @foreach ($roasts as $roast)
                        <option value="{{ $roast }}" @selected(request('roast') === $roast)>{{ $roast }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="sort">Sort by</label>
                <select id="sort" name="sort" class="form-select">
                    @foreach ($sorts as $value => $label)
                        <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2 d-grid d-md-flex gap-2">
                <button class="btn btn-dark flex-fill" type="submit">Apply</button>
                <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    @if ($products->count())
        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    @include('products._card', ['product' => $product])
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-light border">No products match your filters.</div>
    @endif
</div>
@endsection

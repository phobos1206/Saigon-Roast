@extends('layouts.app')

@section('content')
<div class="container py-5">
    <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-4">
        Back to Products
    </a>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="p-5 bg-light rounded text-center">
                <h1>☕</h1>
                <p class="text-muted">Saigon Roast Coffee</p>
            </div>
        </div>

        <div class="col-md-6">
            <h2>{{ $product->name }}</h2>

            <h4 class="text-danger my-3">
                {{ number_format($product->price) }} VND
            </h4>

            <p>
                <strong>Availability:</strong>
                @if($product->stock > 0)
                    <span class="text-success">In Stock</span>
                @else
                    <span class="text-danger">Out of Stock</span>
                @endif
            </p>

            <form action="{{ route('cart.add', $product->id) }}" method="POST">
                @csrf

                <label for="quantity" class="form-label">Quantity</label>
                <input
                    type="number"
                    name="quantity"
                    id="quantity"
                    class="form-control mb-3"
                    value="1"
                    min="1"
                    max="{{ $product->stock }}"
                    required
                >

                <button
                    type="submit"
                    class="btn btn-dark"
                    @if($product->stock <= 0) disabled @endif
                >
                    Add to Cart
                </button>
            </form>
        </div>
    </div>
</div>
@endsection


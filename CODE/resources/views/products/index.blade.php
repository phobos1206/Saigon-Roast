@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Our Coffee Products</h2>

    <form action="{{ route('products.index') }}" method="GET" class="mb-4">
        <div class="input-group">
            <input
                type="text"
                name="search"
                class="form-control"
                placeholder="Search coffee..."
                value="{{ request('search') }}"
            >
            <button class="btn btn-dark" type="submit">Search</button>
        </div>
    </form>

    @if($products->count())
        <div class="row g-4">
            @foreach($products as $product)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>

                            <p class="card-text">
                                {{ number_format($product->price) }} VND
                            </p>

                            <a
                                href="{{ route('products.show', $product->id) }}"
                                class="btn btn-dark"
                            >
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    @else
        <p>No products found.</p>
    @endif
</div>
@endsection


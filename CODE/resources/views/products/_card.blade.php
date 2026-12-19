{{-- Product card. Expects $product --}}
@php $money = fn ($v) => \App\Support\Money::format($v); @endphp
<div class="card h-100 shadow-sm product-card">
    <div class="product-thumb rounded-top">☕</div>
    <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-1">{{ $product->name }}</h5>
        <div class="small text-muted mb-2">
            @if ($product->roast_level)<span class="badge text-bg-light border">{{ $product->roast_level }} roast</span>@endif
            @if ($product->weight_grams)<span class="badge text-bg-light border">{{ $product->weight_grams }} g</span>@endif
            @if ($product->origin)<span class="badge text-bg-light border">{{ $product->origin }}</span>@endif
        </div>
        @if ($product->tasting_notes)
            <p class="card-text small text-muted fst-italic mb-2">{{ $product->tasting_notes }}</p>
        @endif

        <div class="mt-auto">
            @auth
                <div>
                    <span class="fw-bold">{{ $money($product->member_price) }}</span>
                    <small class="text-muted text-decoration-line-through ms-1">{{ $money($product->price) }}</small>
                    <span class="badge bg-success ms-1">Member price</span>
                </div>
            @else
                <div class="fw-bold">{{ $money($product->price) }}</div>
                <div class="small text-success">Member price: {{ $money($product->member_price) }}</div>
            @endauth

            <div class="d-flex justify-content-between align-items-center mt-3">
                @if ($product->stock > 0)
                    <span class="small text-success">In stock</span>
                @else
                    <span class="small text-danger">Out of stock</span>
                @endif
                <a href="{{ route('products.show', $product->id) }}" class="btn btn-dark btn-sm">View details</a>
            </div>
        </div>
    </div>
</div>

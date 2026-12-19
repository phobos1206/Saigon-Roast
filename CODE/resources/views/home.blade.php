@extends('layouts.app')

@section('title', 'Specialty Vietnamese Coffee')

@section('content')
<section class="py-5" style="background: linear-gradient(135deg, #4A2C2A, #7a4b3a); color: #fff;">
    <div class="container py-4">
        <h1 class="display-5 fw-bold">Fresh Vietnamese coffee, roasted for you.</h1>
        <p class="lead mb-4">Robusta, arabica and blends from Vietnam's highlands, plus phin filters and brewing gear.
            Order as a guest in minutes, or join and save {{ config('shop.member_discount_percent') }}% on every order.</p>
        <a href="{{ route('products.index') }}" class="btn btn-sr btn-lg me-2">Shop coffee</a>
        @guest
            <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">Become a member</a>
        @endguest
    </div>
</section>

<div class="container py-5">
    @if ($categories->isNotEmpty())
        <div class="mb-4">
            @foreach ($categories as $category)
                <a class="btn btn-outline-dark btn-sm me-1 mb-1" href="{{ route('products.index', ['category' => $category->id]) }}">{{ $category->name }}</a>
            @endforeach
        </div>
    @endif

    <h2 class="h4 mb-3">New &amp; in stock</h2>
    <div class="row g-4">
        @forelse ($featured as $product)
            <div class="col-12 col-sm-6 col-lg-4">
                @include('products._card', ['product' => $product])
            </div>
        @empty
            <p class="text-muted">No products yet.</p>
        @endforelse
    </div>
</div>
@endsection

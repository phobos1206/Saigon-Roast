@extends('layouts.app')

@section('title', 'Find my order')

@section('content')
<div class="container py-4" style="max-width: 520px;">
    <h1 class="h3 mb-3">Find my order</h1>
    <p class="text-muted">Enter the order number from your confirmation and the email used at checkout.</p>

    <form method="POST" action="{{ route('orders.lookup') }}" class="card card-body shadow-sm">
        @csrf
        <div class="mb-3">
            <label for="order_number" class="form-label">Order number</label>
            <input id="order_number" name="order_number" class="form-control text-uppercase @error('order_number') is-invalid @enderror"
                   value="{{ old('order_number') }}" placeholder="SR-261205-ABC12" required>
            @error('order_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email') }}" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <button class="btn btn-dark">Find order</button>
    </form>
</div>
@endsection


@extends('layouts.app')

@section('title', 'Payment')

@section('content')
<div class="container py-4" style="max-width: 560px;">
    <h1 class="h3 mb-3">Pay for order {{ $order->order_number }}</h1>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-1 text-muted">Amount due</p>
            <p class="display-6 fw-bold">{{ \App\Support\Money::format($order->total) }}</p>
            <div class="alert alert-warning small">
                This is a simulated payment page. No card details are collected and no money is charged.
            </div>

            <form method="POST" action="{{ route('checkout.pay', $order) }}" class="d-grid gap-2">
                @csrf
                <button name="outcome" value="success" class="btn btn-success">Simulate successful payment</button>
                <button name="outcome" value="fail" class="btn btn-outline-danger">Simulate failed payment</button>
            </form>
        </div>
    </div>
    <p class="small text-muted mt-3">Your order is saved. You can also pay later from your order page.</p>
    <a href="{{ route('orders.confirmation', $order) }}">View order</a>
</div>
@endsection

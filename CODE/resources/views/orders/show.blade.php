@extends('layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="container py-4">
    @if ($justPlaced)
        <div class="alert alert-success">
            <h1 class="h4 mb-1">Thank you, {{ $order->customer_name }}! Your order has been placed.</h1>
            <div>Order number: <strong>{{ $order->order_number }}</strong>.
                A confirmation will be sent to {{ $order->customer_email }}.</div>
            @guest
                <div class="small mt-1">Keep your order number and email: you can look the order up later at
                    <a href="{{ route('orders.lookup.form') }}">order lookup</a>.</div>
            @endguest
        </div>
    @else
        <h1 class="h3 mb-3">Order {{ $order->order_number }}</h1>
    @endif

    @foreach (['success' => 'success', 'error' => 'danger'] as $key => $class)
        @if (session($key))<div class="alert alert-{{ $class }}">{{ session($key) }}</div>@endif
    @endforeach

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm mb-3">
                <div class="table-responsive">
                    <table class="table mb-0 align-middle">
                        <thead class="table-light">
                            <tr><th>Product</th><th class="text-end">Price</th><th class="text-center">Qty</th><th class="text-end">Total</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->product_name }}</td>
                                    <td class="text-end">
                                        {{ \App\Support\Money::format($item->unit_price) }}
                                        @if ($item->unit_price < $item->guest_price)
                                            <div class="small text-muted text-decoration-line-through">{{ \App\Support\Money::format($item->guest_price) }}</div>
                                        @endif
                                    </td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ \App\Support\Money::format($item->line_total) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-7 fw-normal">Guest price</dt>
                        <dd class="col-5 text-end">{{ \App\Support\Money::format($order->guest_subtotal) }}</dd>
                        @if ($order->member_discount > 0)
                            <dt class="col-7 fw-normal text-success">Member discount</dt>
                            <dd class="col-5 text-end text-success">− {{ \App\Support\Money::format($order->member_discount) }}</dd>
                        @endif
                        @if ($order->coupon_discount > 0)
                            <dt class="col-7 fw-normal text-success">Coupon {{ $order->coupon_code }}</dt>
                            <dd class="col-5 text-end text-success">− {{ \App\Support\Money::format($order->coupon_discount) }}</dd>
                        @endif
                        <dt class="col-7 fw-normal">Delivery fee</dt>
                        <dd class="col-5 text-end">{{ \App\Support\Money::format($order->delivery_fee) }}</dd>
                        <dt class="col-7 fs-5 border-top pt-2">Total</dt>
                        <dd class="col-5 fs-5 fw-bold text-end border-top pt-2">{{ \App\Support\Money::format($order->total) }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <p class="mb-2"><span class="text-muted">Status:</span>
                        <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></p>
                    <p class="mb-2"><span class="text-muted">Payment:</span>
                        {{ $order->payment_method->label() }} —
                        <strong>{{ $order->isPaid() ? 'Paid' : 'Unpaid' }}</strong></p>
                    @if (! $order->isPaid() && $order->payment_method === \App\Enums\PaymentMethod::Card)
                        <a class="btn btn-sm btn-dark mb-2" href="{{ route('checkout.payment', $order) }}">Pay now</a>
                    @endif
                    <p class="mb-2"><span class="text-muted">Placed:</span> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                    <hr>
                    <p class="mb-1 fw-semibold">Delivery to</p>
                    <address class="mb-0">
                        {{ $order->customer_name }}<br>
                        {{ $order->shipping_address }}, {{ $order->shipping_city }}<br>
                        {{ $order->customer_phone }} · {{ $order->customer_email }}
                    </address>
                    @if ($order->note)
                        <hr><p class="mb-0"><span class="text-muted">Note:</span> {{ $order->note }}</p>
                    @endif
                </div>
            </div>
            @auth
                <a class="btn btn-link px-0 mt-2" href="{{ route('orders.index') }}">← All my orders</a>
            @endauth
        </div>
    </div>
</div>
@endsection

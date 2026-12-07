@extends('layouts.app')

@section('title', 'My orders')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">My orders</h1>

    @if ($orders->isEmpty())
        <div class="alert alert-light border">You have not placed any orders yet.</div>
    @else
        <div class="card shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr><th>Order</th><th>Date</th><th>Status</th><th>Payment</th><th class="text-end">Total</th><th></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->order_number }}</td>
                                <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                                <td>{{ $order->isPaid() ? 'Paid' : 'Unpaid' }}</td>
                                <td class="text-end">{{ \App\Support\Money::format($order->total) }}</td>
                                <td class="text-end"><a href="{{ route('orders.show', $order) }}">Details</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-3">{{ $orders->links() }}</div>
    @endif
</div>
@endsection

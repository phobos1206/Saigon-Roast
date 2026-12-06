@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<h2 class="mb-4 fw-bold">Orders</h2>

<form method="GET" action="{{ route('admin.orders.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-6">
            <label class="form-label small">Search</label>
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="Order number, customer name or email...">
        </div>
        <div class="col-md-3">
            <label class="form-label small">Status</label>
            <select name="status" class="form-select">
                <option value="">All</option>
                @foreach(\App\Enums\OrderStatus::cases() as $st)
                    <option value="{{ $st->value }}" @selected(request('status') === $st->value)>{{ $st->label() }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Filter</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Clear filters</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Order #</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th class="text-end">Total</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->order_number }}</td>
                        <td>
                            {{ $order->customer_name }}
                            <span class="badge bg-light text-dark">{{ $order->user_id ? 'Member' : 'Guest' }}</span>
                            <div class="small text-muted">{{ $order->customer_email }}</div>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">{{ number_format($order->total) }} VND</td>
                        <td>
                            <span class="badge {{ $order->isPaid() ? 'bg-success' : 'bg-secondary' }}">
                                {{ $order->isPaid() ? 'Paid' : 'Unpaid' }}
                            </span>
                        </td>
                        <td>
                            <span class="badge {{ $order->status->badgeClass() }}">{{ $order->status->label() }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-coffee">Details</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

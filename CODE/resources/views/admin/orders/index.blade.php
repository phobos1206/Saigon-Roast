@extends('layouts.admin')

@section('title', 'Quản lý đơn hàng')

@section('content')
<h2 class="mb-4 fw-bold">Quản lý đơn hàng</h2>

<form method="GET" action="{{ route('admin.orders.index') }}" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}"
                   class="form-control" placeholder="Tìm mã đơn, tên hoặc email khách...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Tất cả trạng thái --</option>
                @foreach(\App\Enums\OrderStatus::cases() as $statusCase)
                    <option value="{{ $statusCase->value }}"
                        {{ request('status') === $statusCase->value ? 'selected' : '' }}>
                        {{ $statusCase->label() }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Lọc</button>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Loại</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-semibold">#{{ $order->order_number }}</td>
                        <td>
                            {{ $order->customer_name }}<br>
                            <small class="text-muted">{{ $order->customer_email }}</small>
                        </td>
                        <td>
                            <span class="badge {{ $order->user_id ? 'bg-info text-dark' : 'bg-light text-dark border' }}">
                                {{ $order->user_id ? 'Member' : 'Guest' }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        <td class="fw-semibold">{{ number_format($order->total) }} đ</td>
                        <td>
                            <span class="badge {{ $order->status->badgeClass() }}">
                                {{ $order->status->label() }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-coffee">Xem / Cập nhật</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy đơn hàng phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection

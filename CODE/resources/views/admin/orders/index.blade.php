@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h2 class="mb-4 fw-bold">Tổng quan cửa hàng</h2>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng doanh thu</small>
            <h4 class="fw-bold mt-1 text-success">{{ number_format($totalRevenue) }} đ</h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng đơn hàng</small>
            <h4 class="fw-bold mt-1">{{ $totalOrders }}</h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Đơn chờ xử lý</small>
            <h4 class="fw-bold mt-1 text-warning">{{ $pendingOrders }}</h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng sản phẩm</small>
            <h4 class="fw-bold mt-1">{{ $totalProducts }}</h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Đơn hàng gần đây</h5>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold">#{{ $order->order_number }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>{{ number_format($order->total) }} đ</td>
                                <td>
                                    <span class="badge {{ $order->status->badgeClass() }}">
                                        {{ $order->status->label() }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-coffee">Chi tiết</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Chưa có đơn hàng nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h5 class="mb-3 fw-bold">Sắp hết hàng (≤ 5)</h5>
            <ul class="list-group list-group-flush">
                @forelse($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span>{{ $product->name }}</span>
                        <span class="badge bg-danger rounded-pill">Còn {{ $product->stock }}</span>
                    </li>
                @empty
                    <li class="list-group-item px-0 text-muted">Tồn kho ổn định.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>
@endsection


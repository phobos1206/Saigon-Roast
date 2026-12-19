@extends('layouts.admin')

@section('title', 'Báo cáo doanh thu')

@section('content')
<h2 class="mb-4 fw-bold">Báo cáo doanh thu</h2>

<form method="GET" action="{{ route('admin.reports.index') }}" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Từ ngày</label>
            <input type="date" name="from_date" value="{{ $fromDate }}" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Đến ngày</label>
            <input type="date" name="to_date" value="{{ $toDate }}" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Xem báo cáo</button>
            <a href="{{ route('admin.reports.exportCsv', ['from_date' => $fromDate, 'to_date' => $toDate]) }}"
               class="btn btn-outline-success">Xuất CSV</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Doanh thu (trừ đơn hủy)</small>
            <h4 class="fw-bold text-success mt-1">{{ number_format($totalRevenue) }} đ</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Tổng đơn hàng</small>
            <h4 class="fw-bold mt-1">{{ $totalOrders }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Đơn hoàn thành</small>
            <h4 class="fw-bold text-primary mt-1">{{ $completedOrders }}</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Đơn đã hủy</small>
            <h4 class="fw-bold text-danger mt-1">{{ $cancelledOrders }}</h4>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Doanh thu theo ngày</h5>
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Số đơn hàng</th>
                <th class="text-end">Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dailySales as $row)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($row->date)->format('d/m/Y') }}</td>
                    <td>{{ $row->order_count }}</td>
                    <td class="text-end fw-semibold">{{ number_format($row->revenue) }} đ</td>
                </tr>
            @empty
                <tr><td colspan="3" class="text-center text-muted py-3">Không có dữ liệu trong khoảng thời gian này.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

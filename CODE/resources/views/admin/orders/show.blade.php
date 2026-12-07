@extends('layouts.admin')

@section('title', 'Chi tiết đơn #' . $order->order_number)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="d-flex align-items-center gap-3">
        <h2 class="fw-bold mb-0">Đơn hàng #{{ $order->order_number }}</h2>
        <span id="order-status-badge" class="badge fs-6 {{ $order->status->badgeClass() }}">
            {{ $order->status->label() }}
        </span>
    </div>
    <a href="{{ route('admin.orders.index') }}" class="btn btn-outline-secondary">Quay lại</a>
</div>

<div id="status-feedback" class="alert d-none" role="alert"></div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-3">
            <h5 class="fw-bold mb-3">Sản phẩm đã đặt</h5>
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>SL</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>{{ number_format($item->unit_price) }} đ</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-end">{{ number_format($item->unit_price * $item->quantity) }} đ</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="ms-auto" style="max-width: 320px;">
                <div class="d-flex justify-content-between mb-1">
                    <span>Giá niêm yết:</span>
                    <span>{{ number_format($order->guest_subtotal) }} đ</span>
                </div>
                @if($order->member_discount > 0)
                    <div class="d-flex justify-content-between mb-1 text-success">
                        <span>Giảm giá thành viên:</span>
                        <span>-{{ number_format($order->member_discount) }} đ</span>
                    </div>
                @endif
                @if($order->coupon_discount > 0)
                    <div class="d-flex justify-content-between mb-1 text-success">
                        <span>Mã giảm giá{{ $order->coupon_code ? ' (' . $order->coupon_code . ')' : '' }}:</span>
                        <span>-{{ number_format($order->coupon_discount) }} đ</span>
                    </div>
                @endif
                <div class="d-flex justify-content-between mb-2">
                    <span>Phí giao hàng cố định:</span>
                    <span>{{ number_format($order->delivery_fee) }} đ</span>
                </div>
                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>Tổng cộng:</span>
                    <span>{{ number_format($order->total) }} đ</span>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3 mb-4">
            <h5 class="fw-bold mb-3">Cập nhật trạng thái</h5>
            @php($allowed = $order->status->allowedTransitions())
            <form id="order-status-form" method="POST" action="{{ route('admin.orders.updateStatus', $order) }}">
                @csrf
                @method('PATCH')
                <div class="mb-3">
                    <select id="order-status-select" name="status" class="form-select" {{ empty($allowed) ? 'disabled' : '' }}>
                        @if(empty($allowed))
                            <option value="{{ $order->status->value }}" selected>
                                {{ $order->status->label() }} (Trạng thái cuối)
                            </option>
                        @else
                            @foreach($allowed as $nextStatus)
                                <option value="{{ $nextStatus->value }}">
                                    {{ $nextStatus->label() }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>
                <button id="order-status-submit" type="submit" class="btn btn-coffee w-100" {{ empty($allowed) ? 'disabled' : '' }}>
                    Lưu trạng thái
                </button>
            </form>
        </div>

        <div class="card p-3">
            <h5 class="fw-bold mb-3">Thông tin giao hàng</h5>
            <p class="mb-1"><strong>Người nhận:</strong> {{ $order->customer_name }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email }}</p>
            <p class="mb-1"><strong>SĐT:</strong> {{ $order->customer_phone }}</p>
            <p class="mb-0"><strong>Địa chỉ:</strong> {{ $order->shipping_address }}</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('order-status-form');
    const select = document.getElementById('order-status-select');
    const submitBtn = document.getElementById('order-status-submit');
    const badge = document.getElementById('order-status-badge');
    const feedback = document.getElementById('status-feedback');

    if (!form) return;

    function showFeedback(type, message) {
        feedback.className = 'alert alert-' + type;
        feedback.textContent = message; // Dùng textContent để chống XSS
    }

    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        submitBtn.disabled = true;

        // FormData tự động mang theo _token (CSRF) và _method (PATCH)
        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            });

            const data = await response.json();

            if (!response.ok) {
                showFeedback('danger', data.message || 'Cập nhật trạng thái thất bại.');
                submitBtn.disabled = false;
                return;
            }

            // Cập nhật badge bằng textContent
            badge.className = 'badge fs-6 ' + data.badge_class;
            badge.textContent = data.label;

            // Cập nhật lại dropdown theo luật chuyển trạng thái mới (không dùng innerHTML)
            select.replaceChildren();
            if (!data.allowed_transitions || data.allowed_transitions.length === 0) {
                const opt = document.createElement('option');
                opt.value = data.status;
                opt.textContent = data.label + ' (Trạng thái cuối)';
                select.appendChild(opt);
                select.disabled = true;
                submitBtn.disabled = true;
            } else {
                data.allowed_transitions.forEach(function (item) {
                    const opt = document.createElement('option');
                    opt.value = item.value;
                    opt.textContent = item.label;
                    select.appendChild(opt);
                });
                select.disabled = false;
                submitBtn.disabled = false;
            }

            showFeedback('success', data.message);
        } catch (err) {
            showFeedback('danger', 'Lỗi kết nối máy chủ. Vui lòng thử lại.');
            submitBtn.disabled = false;
        }
    });
});
</script>
@endpush


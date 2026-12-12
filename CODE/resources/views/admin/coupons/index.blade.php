@extends('layouts.admin')

@section('title', 'Quản lý mã giảm giá')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Mã giảm giá</h2>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-coffee">+ Thêm mã</a>
</div>

<form method="GET" action="{{ route('admin.coupons.index') }}" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-6">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tìm theo mã...">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected(request('status') === 'active')>Đang kích hoạt</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Đã tắt</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Lọc</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Xóa</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Mã</th><th>Giảm</th><th>Đơn tối thiểu</th><th>Đã dùng</th><th>Hết hạn</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                @forelse($coupons as $c)
                    @php $expired = $c->expires_at && $c->expires_at->isPast(); @endphp
                    <tr>
                        <td class="fw-semibold"><code>{{ $c->code }}</code></td>
                        <td>{{ $c->type === 'percent' ? $c->value . ' %' : number_format($c->value) . ' đ' }}</td>
                        <td>{{ number_format($c->min_subtotal) }} đ</td>
                        <td>{{ $c->used_count }}{{ $c->usage_limit !== null ? ' / ' . $c->usage_limit : '' }}</td>
                        <td>{{ $c->expires_at ? $c->expires_at->format('d/m/Y') : '—' }}</td>
                        <td>
                            @if($expired)<span class="badge bg-secondary">Hết hạn</span>
                            @else<span class="badge {{ $c->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $c->is_active ? 'Kích hoạt' : 'Đã tắt' }}</span>@endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.coupons.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                            <form method="POST" action="{{ route('admin.coupons.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Xóa mã này?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có mã giảm giá nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $coupons->links() }}</div>
</div>
@endsection

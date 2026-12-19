@extends('layouts.admin')

@section('title', 'Quản lý sản phẩm')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Sản phẩm</h2>
    <a href="{{ route('admin.products.create') }}" class="btn btn-coffee">+ Thêm sản phẩm</a>
</div>

<form method="GET" action="{{ route('admin.products.index') }}" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Tìm theo tên sản phẩm...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">-- Tất cả danh mục --</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" @selected((string) request('category') === (string) $c->id)>{{ $c->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="active" @selected(request('status') === 'active')>Đang bán</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Ẩn</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 align-items-center">
            <div class="form-check me-auto">
                <input class="form-check-input" type="checkbox" name="stock" value="low" id="low" @checked(request('stock') === 'low')>
                <label class="form-check-label" for="low">Sắp hết (≤ 5)</label>
            </div>
            <button type="submit" class="btn btn-coffee">Lọc</button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Xóa</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th style="width:70px"></th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                @forelse($products as $p)
                    @php
                        $img = $p->image;
                        $src = $img ? (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset('storage/' . $img)) : null;
                    @endphp
                    <tr>
                        <td>@if($src)<img src="{{ $src }}" alt="" class="rounded" style="width:56px;height:56px;object-fit:cover;">@endif</td>
                        <td class="fw-semibold">{{ $p->name }}<br><small class="text-muted">{{ $p->weight_grams }}g @if($p->roast_level)· {{ $p->roast_level }}@endif</small></td>
                        <td>{{ $p->category?->name ?? '—' }}</td>
                        <td>{{ number_format($p->price) }} đ</td>
                        <td><span class="badge {{ $p->stock <= 5 ? 'bg-danger' : 'bg-secondary' }}">{{ $p->stock }}</span></td>
                        <td><span class="badge {{ $p->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $p->is_active ? 'Đang bán' : 'Ẩn' }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $p) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $p) }}" class="d-inline"
                                  onsubmit="return confirm('Xóa sản phẩm này? Lịch sử đơn hàng vẫn được giữ.')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Không có sản phẩm phù hợp.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $products->links() }}</div>
</div>
@endsection

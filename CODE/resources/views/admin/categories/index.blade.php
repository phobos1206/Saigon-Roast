@extends('layouts.admin')

@section('title', 'Quản lý danh mục')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Danh mục</h2>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-coffee">+ Thêm danh mục</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead><tr><th>Tên</th><th>Slug</th><th>Số sản phẩm</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr></thead>
            <tbody>
                @forelse($categories as $c)
                    <tr>
                        <td class="fw-semibold">{{ $c->name }}<br><small class="text-muted">{{ \Illuminate\Support\Str::limit($c->description, 70) }}</small></td>
                        <td><code>{{ $c->slug }}</code></td>
                        <td>{{ $c->products_count }}</td>
                        <td><span class="badge {{ $c->is_active ? 'bg-success' : 'bg-secondary' }}">{{ $c->is_active ? 'Hiển thị' : 'Ẩn' }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $c) }}" class="btn btn-sm btn-outline-secondary">Sửa</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="d-inline"
                                  onsubmit="return confirm('Xóa danh mục này?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">Chưa có danh mục nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $categories->links() }}</div>
</div>
@endsection

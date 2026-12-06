@extends('layouts.admin')

@section('title', 'Coupons')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Coupons</h2>
    <a href="{{ route('admin.coupons.create') }}" class="btn btn-coffee">+ Add coupon</a>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr><th>Code</th><th>Discount</th><th class="text-end">Minimum order</th><th class="text-center">Used</th><th>Expires</th><th>Status</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
                @forelse($coupons as $coupon)
                    @php
                        $status = ! $coupon->is_active ? 'Disabled'
                            : ($coupon->expires_at && $coupon->expires_at->isPast() ? 'Expired'
                            : ($coupon->usage_limit !== null && $coupon->used_count >= $coupon->usage_limit ? 'Used up' : 'Active'));
                    @endphp
                    <tr>
                        <td class="fw-semibold">{{ $coupon->code }}</td>
                        <td>{{ $coupon->type === 'percent' ? $coupon->value . '%' : number_format($coupon->value) . ' VND' }}</td>
                        <td class="text-end">{{ number_format($coupon->min_subtotal) }} VND</td>
                        <td class="text-center">{{ $coupon->used_count }}/{{ $coupon->usage_limit ?? '∞' }}</td>
                        <td>{{ $coupon->expires_at?->format('d/m/Y H:i') ?? '—' }}</td>
                        <td><span class="badge {{ $status === 'Active' ? 'bg-success' : 'bg-secondary' }}">{{ $status }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.coupons.edit', $coupon) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            <form class="d-inline" method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}"
                                  onsubmit="return confirm('Delete this coupon?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">No coupons yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $coupons->links('pagination::bootstrap-5') }}</div>
</div>
@endsection

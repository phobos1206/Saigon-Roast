@extends('layouts.admin')

@section('title', $coupon->exists ? 'Edit coupon' : 'Add coupon')

@section('content')
<h2 class="mb-4 fw-bold">{{ $coupon->exists ? 'Edit coupon' : 'Add coupon' }}</h2>

<div class="card p-4" style="max-width: 760px;">
    <form method="POST" action="{{ $coupon->exists ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}">
        @csrf
        @if($coupon->exists) @method('PUT') @endif

        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Code *</label>
                <input type="text" name="code" maxlength="50" required style="text-transform:uppercase"
                       class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $coupon->code) }}">
                @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Type *</label>
                <select name="type" class="form-select">
                    <option value="percent" @selected(old('type', $coupon->type) === 'percent')>Percentage (%)</option>
                    <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Fixed amount (VND)</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Value *</label>
                <input type="number" name="value" min="1" required
                       class="form-control @error('value') is-invalid @enderror" value="{{ old('value', $coupon->value) }}">
                @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Minimum order (VND)</label>
                <input type="number" name="min_subtotal" min="0"
                       class="form-control @error('min_subtotal') is-invalid @enderror" value="{{ old('min_subtotal', $coupon->min_subtotal ?? 0) }}">
                @error('min_subtotal')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Maximum uses</label>
                <input type="number" name="usage_limit" min="1" placeholder="Unlimited"
                       class="form-control @error('usage_limit') is-invalid @enderror" value="{{ old('usage_limit', $coupon->usage_limit) }}">
                @error('usage_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Expires at</label>
                <input type="datetime-local" name="expires_at"
                       class="form-control @error('expires_at') is-invalid @enderror"
                       value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d\TH:i')) }}">
                @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-12">
                <div class="form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
                           @checked(old('is_active', $coupon->is_active))>
                    <label class="form-check-label" for="is_active">Active</label>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <button class="btn btn-coffee">Save</button>
            <a href="{{ route('admin.coupons.index') }}" class="btn btn-link">Cancel</a>
        </div>
    </form>
</div>
@endsection

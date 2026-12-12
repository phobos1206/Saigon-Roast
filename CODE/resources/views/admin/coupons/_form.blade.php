<form method="POST" action="{{ $action }}" class="card p-4" style="max-width: 720px;">
    @csrf
    @if($method !== 'POST') @method($method) @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold">Mã *</label>
            <input type="text" name="code" value="{{ old('code', $coupon->code) }}" style="text-transform: uppercase;"
                   class="form-control @error('code') is-invalid @enderror" maxlength="50" required>
            @error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Loại *</label>
            <select name="type" id="coupon-type" class="form-select @error('type') is-invalid @enderror">
                <option value="percent" @selected(old('type', $coupon->type) === 'percent')>Giảm theo %</option>
                <option value="fixed" @selected(old('type', $coupon->type) === 'fixed')>Giảm số tiền cố định (VND)</option>
            </select>
            @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Giá trị * <small id="value-hint" class="text-muted"></small></label>
            <input type="number" name="value" min="1" step="1" value="{{ old('value', $coupon->value) }}"
                   class="form-control @error('value') is-invalid @enderror" required>
            @error('value')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Đơn tối thiểu (VND)</label>
            <input type="number" name="min_subtotal" min="0" step="1" value="{{ old('min_subtotal', $coupon->min_subtotal ?? 0) }}"
                   class="form-control @error('min_subtotal') is-invalid @enderror">
            @error('min_subtotal')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="col-md-6">
            <label class="form-label fw-semibold">Giới hạn lượt dùng <small class="text-muted">(để trống = không giới hạn)</small></label>
            <input type="number" name="usage_limit" min="1" step="1" value="{{ old('usage_limit', $coupon->usage_limit) }}"
                   class="form-control @error('usage_limit') is-invalid @enderror">
            @error('usage_limit')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold">Hết hạn vào cuối ngày <small class="text-muted">(trống = không hết hạn)</small></label>
            <input type="date" name="expires_at" value="{{ old('expires_at', $coupon->expires_at?->format('Y-m-d')) }}"
                   class="form-control @error('expires_at') is-invalid @enderror">
            @error('expires_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        @if($coupon->exists)
            <div class="col-12"><small class="text-muted">Đã dùng: {{ $coupon->used_count }} lượt</small></div>
        @endif

        <div class="col-12">
            <input type="hidden" name="is_active" value="0">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $coupon->is_active))>
                <label class="form-check-label" for="is_active">Đang kích hoạt</label>
            </div>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <button type="submit" class="btn btn-coffee">Lưu</button>
        <a href="{{ route('admin.coupons.index') }}" class="btn btn-outline-secondary">Hủy</a>
    </div>
</form>

@push('scripts')
<script>
// Gợi ý ràng buộc theo loại mã: % tối đa 100, cố định là số tiền
(() => {
    const type = document.getElementById('coupon-type');
    const value = document.querySelector('input[name="value"]');
    const hint = document.getElementById('value-hint');
    const sync = () => {
        const pct = type.value === 'percent';
        hint.textContent = pct ? '(1–100 %)' : '(VND)';
        value.max = pct ? 100 : 1000000000;
    };
    type.addEventListener('change', sync);
    sync();
})();
</script>
@endpush

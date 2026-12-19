@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-3">Checkout</h1>

    @if ($errors->has('checkout'))
        <div class="alert alert-danger">{{ $errors->first('checkout') }}</div>
    @endif

    @unless ($isMember)
        <div class="alert alert-light border small">
            You are checking out as a guest. <a href="{{ route('login') }}">Log in</a> or <a href="{{ route('register') }}">join</a>
            to get {{ config('shop.member_discount_percent') }}% off this order.
        </div>
    @endunless

    <div class="row g-4">
        <div class="col-lg-7">
            <form method="POST" action="{{ route('checkout.store') }}" class="card card-body shadow-sm" novalidate>
                @csrf
                <h2 class="h5 mb-3">Delivery details</h2>
                <div class="row g-3">
                    @foreach ([['name', 'Full name', 'text', 6], ['phone', 'Phone', 'tel', 6], ['email', 'Email', 'email', 12], ['address', 'Address', 'text', 8], ['city', 'City', 'text', 4]] as [$field, $label, $type, $cols])
                        <div class="col-12 col-md-{{ $cols }}">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}"
                                   class="form-control @error($field) is-invalid @enderror"
                                   value="{{ old($field, $defaults[$field] ?? '') }}" required>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label for="note" class="form-label">Note (optional)</label>
                        <textarea id="note" name="note" rows="2" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                        @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h2 class="h5 mt-4 mb-2">Payment method</h2>
                @foreach ($methods as $method)
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="payment_method" id="pm-{{ $method->value }}"
                               value="{{ $method->value }}" @checked(old('payment_method', 'cod') === $method->value)>
                        <label class="form-check-label" for="pm-{{ $method->value }}">{{ $method->label() }}</label>
                    </div>
                @endforeach
                @error('payment_method')<div class="text-danger small">{{ $message }}</div>@enderror

                <button type="submit" class="btn btn-sr btn-lg mt-4">Place order</button>
            </form>
        </div>

        <div class="col-lg-5">
            <div class="card card-body shadow-sm mb-3">
                <label for="coupon-code" class="form-label fw-semibold">Coupon code</label>
                <div class="input-group">
                    <input id="coupon-code" class="form-control text-uppercase" placeholder="e.g. SAVE10" value="{{ $totals['coupon_code'] }}" @if ($totals['coupon_discount'] > 0) readonly @endif>
                    <button type="button" id="coupon-apply" class="btn btn-dark" @if ($totals['coupon_discount'] > 0) hidden @endif>Apply</button>
                    <button type="button" id="coupon-remove" class="btn btn-outline-secondary" @if (! $totals['coupon_discount']) hidden @endif>Remove</button>
                </div>
                <div id="coupon-message" class="small mt-2"></div>
            </div>

            @include('checkout._summary', ['items' => $items, 'totals' => $totals])
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    const $ = (id) => document.getElementById(id);

    function say(text, isError) {
        const el = $('coupon-message');
        el.className = 'small mt-2 ' + (isError ? 'text-danger' : 'text-success');
        el.textContent = text;
    }

    function render(t) {
        $('sum-guest').textContent = t.guest_subtotal;
        $('sum-coupon-code').textContent = t.coupon_code || '';
        $('sum-coupon').textContent = t.coupon_discount;
        $('row-coupon-label').hidden = $('row-coupon-value').hidden = !t.has_coupon;
        $('sum-delivery').textContent = t.delivery_fee;
        $('sum-total').textContent = t.total;
        $('coupon-code').readOnly = t.has_coupon;
        $('coupon-apply').hidden = t.has_coupon;
        $('coupon-remove').hidden = !t.has_coupon;
    }

    async function call(method, body) {
        const response = await fetch('{{ route('checkout.coupon.apply') }}', {
            method,
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
            body: body ? JSON.stringify(body) : undefined
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Could not apply the coupon.'));
        return data;
    }

    $('coupon-apply').addEventListener('click', async () => {
        say('Checking...', false);
        try {
            const data = await call('POST', {code: $('coupon-code').value});
            render(data.totals);
            say(data.message, false);
        } catch (err) { say(err.message, true); }
    });

    $('coupon-remove').addEventListener('click', async () => {
        try {
            const data = await call('DELETE');
            $('coupon-code').value = '';
            render(data.totals);
            say(data.message, false);
        } catch (err) { say(err.message, true); }
    });
})();
</script>
@endpush

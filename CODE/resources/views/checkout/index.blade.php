@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-4">
    <h1 class="h3 mb-4">Checkout</h1>

    @if ($errors->has('checkout'))
        <div class="alert alert-danger">{{ $errors->first('checkout') }}</div>
    @endif

    @unless ($isMember)
        <div class="alert alert-info">
            You are checking out as a guest.
            @if (Route::has('login'))
                <a href="{{ route('login') }}">Log in</a> to get {{ config('shop.member_discount_percent') }}% member pricing.
            @endif
        </div>
    @endunless

    <div class="row g-4">
        <div class="col-lg-7">
            <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" novalidate>
                @csrf

                <h2 class="h5">Delivery details</h2>
                <div class="row g-3 mb-4">
                    @foreach ([
                        ['name',    'Full name',       'text',  'col-12'],
                        ['email',   'Email',           'email', 'col-md-7'],
                        ['phone',   'Phone',           'tel',   'col-md-5'],
                        ['address', 'Street address',  'text',  'col-12'],
                        ['city',    'City / Province', 'text',  'col-12'],
                    ] as [$field, $label, $type, $col])
                        <div class="{{ $col }}">
                            <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}"
                                   class="form-control @error($field) is-invalid @enderror"
                                   value="{{ old($field, $defaults[$field] ?? '') }}" required>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-12">
                        <label for="note" class="form-label">Note <span class="text-muted">(optional)</span></label>
                        <textarea id="note" name="note" rows="2" class="form-control @error('note') is-invalid @enderror">{{ old('note') }}</textarea>
                        @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <h2 class="h5">Payment method</h2>
                <div class="mb-4">
                    @foreach ($methods as $method)
                        <div class="form-check">
                            <input class="form-check-input @error('payment_method') is-invalid @enderror" type="radio"
                                   name="payment_method" id="pm-{{ $method->value }}" value="{{ $method->value }}"
                                   @checked(old('payment_method', 'cod') === $method->value)>
                            <label class="form-check-label" for="pm-{{ $method->value }}">{{ $method->label() }}</label>
                        </div>
                    @endforeach
                    @error('payment_method')<div class="text-danger small">{{ $message }}</div>@enderror
                    <div class="form-text">No real payment is taken: the card option only simulates a result.</div>
                </div>

                <button type="submit" class="btn btn-dark btn-lg w-100" id="place-order">Place order</button>
            </form>
        </div>

        <div class="col-lg-5">
            @include('checkout._summary', ['items' => $items, 'totals' => $totals])

            <div class="card shadow-sm mt-3">
                <div class="card-body">
                    <label for="coupon-code" class="form-label fw-semibold">Coupon code</label>
                    <div class="input-group">
                        <input type="text" id="coupon-code" class="form-control text-uppercase"
                               placeholder="Enter code" value="{{ $totals['coupon_code'] }}" maxlength="50">
                        <button type="button" class="btn btn-outline-dark" id="coupon-apply">Apply</button>
                        <button type="button" class="btn btn-outline-secondary" id="coupon-remove"
                                @if (! $totals['coupon_code']) hidden @endif>Remove</button>
                    </div>
                    <div id="coupon-msg" class="small mt-2" role="status"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const csrf = '{{ csrf_token() }}';
    const $ = (id) => document.getElementById(id);
    const apply = $('coupon-apply'), remove = $('coupon-remove'), input = $('coupon-code'), msg = $('coupon-msg');

    function show(text, ok) {
        msg.textContent = text;
        msg.className = 'small mt-2 ' + (ok ? 'text-success' : 'text-danger');
    }

    function render(t) {
        $('sum-guest').textContent = t.guest_subtotal;
        $('sum-coupon').textContent = t.coupon_discount;
        $('sum-coupon-code').textContent = t.coupon_code || '';
        $('row-coupon-label').hidden = !t.has_coupon;
        $('row-coupon-value').hidden = !t.has_coupon;
        $('sum-delivery').textContent = t.delivery_fee;
        $('sum-total').textContent = t.total;
        remove.hidden = !t.has_coupon;
    }

    async function call(method, body, button) {
        button.disabled = true;
        const original = button.textContent;
        button.textContent = 'Please wait…';           // loading indicator for the AJAX action
        try {
            const res = await fetch('{{ route('checkout.coupon.apply') }}', {
                method,
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                },
                body: body ? JSON.stringify(body) : undefined,
            });
            const data = await res.json().catch(() => ({}));
            if (res.ok) { render(data.totals); show(data.message, true); }
            else { show(data.message || (data.errors && Object.values(data.errors)[0][0]) || 'Could not apply coupon.', false); }
            return res.ok;
        } catch (e) {
            show('Network error. Please try again.', false);
            return false;
        } finally {
            button.disabled = false;
            button.textContent = original;
        }
    }

    apply.addEventListener('click', () => {
        const code = input.value.trim();
        if (!code) { show('Enter a coupon code first.', false); return; }
        call('POST', { code }, apply);
    });

    remove.addEventListener('click', async () => {
        if (await call('DELETE', null, remove)) { input.value = ''; }
    });

    $('checkout-form').addEventListener('submit', () => { $('place-order').disabled = true; });
})();
</script>
@endsection

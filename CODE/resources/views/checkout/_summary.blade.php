{{-- Order summary box. $items = cart items, $totals = PricingService::calculate() result --}}
<div class="card shadow-sm">
    <div class="card-header fw-semibold">Order summary</div>
    <ul class="list-group list-group-flush">
        @foreach ($totals['lines'] as $line)
            <li class="list-group-item d-flex justify-content-between">
                <span>{{ $line['product_name'] }} <span class="text-muted">× {{ $line['quantity'] }}</span></span>
                <span>{{ \App\Support\Money::format($line['line_total']) }}</span>
            </li>
        @endforeach
    </ul>
    <div class="card-body">
        <dl class="row mb-0 small">
            <dt class="col-7 fw-normal">Guest price</dt>
            <dd class="col-5 text-end" id="sum-guest">{{ \App\Support\Money::format($totals['guest_subtotal']) }}</dd>

            <dt class="col-7 fw-normal text-success" @if (! $totals['member_discount']) hidden @endif>Member discount ({{ config('shop.member_discount_percent') }}%)</dt>
            <dd class="col-5 text-end text-success" @if (! $totals['member_discount']) hidden @endif>− <span id="sum-member">{{ \App\Support\Money::format($totals['member_discount']) }}</span></dd>

            <dt class="col-7 fw-normal text-success" id="row-coupon-label" @if (! $totals['coupon_discount']) hidden @endif>
                Coupon <span id="sum-coupon-code">{{ $totals['coupon_code'] }}</span>
            </dt>
            <dd class="col-5 text-end text-success" id="row-coupon-value" @if (! $totals['coupon_discount']) hidden @endif>
                − <span id="sum-coupon">{{ \App\Support\Money::format($totals['coupon_discount']) }}</span>
            </dd>

            <dt class="col-7 fw-normal">Delivery fee</dt>
            <dd class="col-5 text-end" id="sum-delivery">{{ \App\Support\Money::format($totals['delivery_fee']) }}</dd>

            <dt class="col-7 fs-5 border-top pt-2">Total</dt>
            <dd class="col-5 fs-5 fw-bold text-end border-top pt-2" id="sum-total">{{ \App\Support\Money::format($totals['total']) }}</dd>
        </dl>
    </div>
</div>

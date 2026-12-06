<?php

/**
 * The ONLY place where prices are calculated (checkout page, coupon AJAX, order creation all call it):
 *   guest price  ->  member price (X% off)  ->  coupon discount  ->  + fixed delivery fee
 */
class PricingService
{
    public function memberPrice(int $guestPrice): int
    {
        $percent = (int) Config::get('shop.member_discount_percent', 10);
        return (int) round($guestPrice * (100 - $percent) / 100);
    }

    /**
     * @param array $items  [['product' => Product, 'quantity' => int], ...]
     * @return array lines + every total used by the views
     */
    public function calculate(array $items, bool $isMember, ?Coupon $coupon = null): array
    {
        $lines         = [];
        $guestSubtotal = 0;
        $subtotal      = 0;

        foreach ($items as $item) {
            $product    = $item['product'];
            $qty        = (int) $item['quantity'];
            $guestPrice = (int) $product->price;
            $unitPrice  = $isMember ? $this->memberPrice($guestPrice) : $guestPrice;

            $lines[] = [
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'guest_price'  => $guestPrice,
                'unit_price'   => $unitPrice,
                'quantity'     => $qty,
                'line_total'   => $unitPrice * $qty,
            ];
            $guestSubtotal += $guestPrice * $qty;
            $subtotal      += $unitPrice * $qty;
        }

        $couponDiscount = $coupon ? $coupon->discountFor($subtotal) : 0;
        $deliveryFee    = $lines ? (int) Config::get('shop.delivery_fee', 30000) : 0;

        return [
            'lines'           => $lines,
            'guest_subtotal'  => $guestSubtotal,
            'member_discount' => $guestSubtotal - $subtotal,
            'subtotal'        => $subtotal,
            'coupon_code'     => $coupon ? $coupon->code : null,
            'coupon_discount' => $couponDiscount,
            'delivery_fee'    => $deliveryFee,
            'total'           => $subtotal - $couponDiscount + $deliveryFee,
        ];
    }

    /** Totals already formatted for the AJAX response (so JavaScript does not repeat the price logic). */
    public function formatted(array $t): array
    {
        return [
            'guest_subtotal'  => money($t['guest_subtotal']),
            'member_discount' => money($t['member_discount']),
            'coupon_code'     => $t['coupon_code'],
            'coupon_discount' => money($t['coupon_discount']),
            'has_coupon'      => $t['coupon_discount'] > 0,
            'delivery_fee'    => money($t['delivery_fee']),
            'total'           => money($t['total']),
        ];
    }
}

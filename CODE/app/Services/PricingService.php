<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Support\Collection;

/**
 * One place for every price rule, used by the checkout page, the coupon endpoint and order creation:
 *   guest subtotal -> member discount (X% off guest price) -> coupon discount -> + fixed delivery fee.
 */
class PricingService
{
    public function memberPrice(int $guestPrice): int
    {
        $percent = (int) config('shop.member_discount_percent', 10);

        return (int) round($guestPrice * (100 - $percent) / 100);
    }

    /**
     * @param Collection<int, array{product: \App\Models\Product, quantity: int}> $items
     */
    public function calculate(Collection $items, bool $isMember, ?Coupon $coupon = null): array
    {
        $lines = [];
        $guestSubtotal = 0;
        $subtotal = 0;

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
        $deliveryFee    = $lines ? (int) config('shop.delivery_fee', 30000) : 0;

        return [
            'lines'           => $lines,
            'guest_subtotal'  => $guestSubtotal,
            'member_discount' => $guestSubtotal - $subtotal,
            'subtotal'        => $subtotal,
            'coupon_code'     => $coupon?->code,
            'coupon_discount' => $couponDiscount,
            'delivery_fee'    => $deliveryFee,
            'total'           => $subtotal - $couponDiscount + $deliveryFee,
        ];
    }
}

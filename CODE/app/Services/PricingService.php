<?php

namespace App\Services;

use App\Models\Coupon;
use Illuminate\Support\Collection;

/**
 * Toàn bộ luật giá nằm ở đây (luôn tính lại trên server):
 *   giá niêm yết -> giá thành viên (-10%) -> coupon (sau giảm giá thành viên, không vượt tạm tính)
 *   -> + phí giao hàng cố định.
 */
class PricingService
{
    /**
     * @param  Collection<int, array{product: \App\Models\Product, quantity: int}>  $items
     * @return array{
     *   lines: array<int, array<string, mixed>>,
     *   guest_subtotal: int, member_discount: int, subtotal: int,
     *   coupon_code: ?string, coupon_discount: int, delivery_fee: int, total: int
     * }
     */
    public function calculate(Collection $items, bool $isMember, ?Coupon $coupon = null): array
    {
        $lines = [];
        $guestSubtotal = 0;
        $subtotal = 0;

        foreach ($items as $item) {
            $product  = $item['product'];
            $quantity = (int) $item['quantity'];

            $guestPrice = (int) $product->price;
            $unitPrice  = $isMember ? (int) $product->member_price : $guestPrice;

            $guestSubtotal += $guestPrice * $quantity;
            $subtotal      += $unitPrice * $quantity;

            $lines[] = [
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'quantity'     => $quantity,
                'guest_price'  => $guestPrice,
                'unit_price'   => $unitPrice,
                'line_total'   => $unitPrice * $quantity,
            ];
        }

        $memberDiscount = $guestSubtotal - $subtotal;
        $couponDiscount = $coupon ? $coupon->discountFor($subtotal) : 0;
        $deliveryFee    = $items->isEmpty() ? 0 : (int) config('shop.delivery_fee', 30000);

        return [
            'lines'           => $lines,
            'guest_subtotal'  => $guestSubtotal,
            'member_discount' => $memberDiscount,
            'subtotal'        => $subtotal,
            'coupon_code'     => $coupon?->code,
            'coupon_discount' => $couponDiscount,
            'delivery_fee'    => $deliveryFee,
            'total'           => $subtotal - $couponDiscount + $deliveryFee,
        ];
    }
}

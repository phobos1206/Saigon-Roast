<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Exceptions\CheckoutException;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CheckoutService
{
    public function __construct(
        private CartService $cart,
        private PricingService $pricing,
    ) {
    }

    /**
     * Validates stock + coupon against fresh, row-locked data, re-prices the cart on the server
     * (never trusts browser totals), creates the order and its items, and decrements stock.
     * Everything happens in one transaction: either the whole order is saved or nothing is.
     *
     * @param array $data validated CheckoutRequest data
     * @throws CheckoutException
     */
    public function placeOrder(array $data, ?User $user, ?string $couponCode = null): Order
    {
        $raw = $this->cart->raw();
        if (! $raw) {
            throw new CheckoutException('Your cart is empty.');
        }

        return DB::transaction(function () use ($raw, $data, $user, $couponCode) {
            $products = Product::whereIn('id', array_keys($raw))->lockForUpdate()->get()->keyBy('id');

            $items = collect();
            foreach ($raw as $id => $qty) {
                $product = $products->get($id);
                if (! $product) {
                    throw new CheckoutException('A product in your cart is no longer available.');
                }
                if ((int) $product->stock < (int) $qty) {
                    throw new CheckoutException(
                        (int) $product->stock === 0
                            ? "{$product->name} is out of stock."
                            : "Only {$product->stock} of {$product->name} left in stock."
                    );
                }
                $items->push(['product' => $product, 'quantity' => (int) $qty]);
            }

            $isMember = $user !== null;
            $coupon   = null;

            if ($couponCode) {
                $coupon = Coupon::where('code', strtoupper(trim($couponCode)))->lockForUpdate()->first();
                $base   = $this->pricing->calculate($items, $isMember);
                $error  = $coupon ? $coupon->errorFor($base['subtotal']) : 'Coupon code not found.';
                if ($error) {
                    throw new CheckoutException($error);
                }
            }

            $totals = $this->pricing->calculate($items, $isMember, $coupon);

            $order = Order::create([
                'order_number'    => $this->newOrderNumber(),
                'user_id'         => $user?->id,
                'customer_name'   => $data['name'],
                'customer_email'  => $data['email'],
                'customer_phone'  => $data['phone'],
                'shipping_address'=> $data['address'],
                'shipping_city'   => $data['city'],
                'note'            => $data['note'] ?? null,
                'payment_method'  => $data['payment_method'],
                'payment_status'  => 'unpaid',
                'status'          => OrderStatus::Pending,
                'guest_subtotal'  => $totals['guest_subtotal'],
                'member_discount' => $totals['member_discount'],
                'subtotal'        => $totals['subtotal'],
                'coupon_code'     => $totals['coupon_code'],
                'coupon_discount' => $totals['coupon_discount'],
                'delivery_fee'    => $totals['delivery_fee'],
                'total'           => $totals['total'],
            ]);

            foreach ($totals['lines'] as $line) {
                OrderItem::create($line + ['order_id' => $order->id]);
                $products[$line['product_id']]->decrement('stock', $line['quantity']);
            }

            $coupon?->increment('used_count');

            return $order->load('items');
        });
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'SR-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}

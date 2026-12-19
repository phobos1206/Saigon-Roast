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
     * Tạo đơn hàng từ giỏ hàng trong session (guest: $user = null).
     * Trong 1 transaction: khoá sản phẩm, kiểm tra tồn kho, tính lại giá, ghi đơn, trừ kho, tăng used_count coupon.
     *
     * @param  array{name:string,email:string,phone:string,address:string,city:string,note?:?string,payment_method:string}  $data
     *
     * @throws CheckoutException
     */
    public function placeOrder(array $data, ?User $user, ?string $couponCode = null): Order
    {
        return DB::transaction(function () use ($data, $user, $couponCode) {
            $cart = $this->cart->raw();

            if ($cart === []) {
                throw new CheckoutException('Your cart is empty.');
            }

            $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get()->keyBy('id');
            $items = collect();

            foreach ($cart as $productId => $quantity) {
                /** @var Product|null $product */
                $product = $products->get($productId);

                if (! $product || ! $product->is_active) {
                    throw new CheckoutException('A product in your cart is no longer available. Please review your cart.');
                }
                if ($quantity > $product->stock) {
                    throw new CheckoutException("Not enough stock for {$product->name}. Only {$product->stock} left.");
                }

                $items->push(['product' => $product, 'quantity' => $quantity]);
            }

            $isMember = $user !== null;
            $coupon = null;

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
                'order_number'    => $this->generateOrderNumber(),
                'user_id'         => $user?->id,
                'customer_name'   => $data['name'],
                'customer_email'  => $data['email'],
                'customer_phone'  => $data['phone'],
                'shipping_address' => $data['address'],
                'shipping_city'   => $data['city'],
                'note'            => $data['note'] ?? null,
                'payment_method'  => $data['payment_method'],
                'payment_status'  => 'unpaid',
                'status'          => OrderStatus::Pending,
                'guest_subtotal'  => $totals['guest_subtotal'],
                'member_discount' => $totals['member_discount'],
                'subtotal'        => $totals['subtotal'],
                'coupon_code'     => $coupon?->code,
                'coupon_discount' => $totals['coupon_discount'],
                'delivery_fee'    => $totals['delivery_fee'],
                'total'           => $totals['total'],
            ]);

            foreach ($totals['lines'] as $line) {
                OrderItem::create([
                    'order_id'     => $order->id,
                    'product_id'   => $line['product_id'],
                    'product_name' => $line['product_name'],
                    'guest_price'  => $line['guest_price'],
                    'unit_price'   => $line['unit_price'],
                    'quantity'     => $line['quantity'],
                    'line_total'   => $line['line_total'],
                ]);

                $products[$line['product_id']]->decrement('stock', $line['quantity']);
            }

            $coupon?->increment('used_count');

            return $order;
        });
    }

    /** Dạng SR-261205-AB12C (khớp placeholder trong trang tra cứu đơn). */
    private function generateOrderNumber(): string
    {
        do {
            $number = 'SR-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }
}

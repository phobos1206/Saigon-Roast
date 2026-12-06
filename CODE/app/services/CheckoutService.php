<?php

class CheckoutService
{
    private $pricing;

    public function __construct(PricingService $pricing)
    {
        $this->pricing = $pricing;
    }

    /**
     * Creates the order from the session cart. Prices are recalculated here on the server (the browser's
     * numbers are never trusted) and everything runs in ONE database transaction: either the whole order is
     * saved (order + items + stock + coupon use) or nothing is.
     *
     * @throws CheckoutException with a message that can be shown to the customer
     */
    public function placeOrder(array $data, ?array $user, ?string $couponCode = null): array
    {
        $raw = Cart::raw();
        if (!$raw) {
            throw new CheckoutException('Your cart is empty.');
        }

        $pdo = Database::connection();
        $pdo->beginTransaction();

        try {
            $products = Product::findByIds(array_keys($raw));
            $items    = [];

            foreach ($raw as $id => $qty) {
                if (!isset($products[$id])) {
                    throw new CheckoutException('A product in your cart is no longer available.');
                }
                $product = $products[$id];
                if ($product->stock < $qty) {
                    throw new CheckoutException(
                        $product->stock === 0
                            ? $product->name . ' is out of stock.'
                            : 'Only ' . $product->stock . ' of ' . $product->name . ' left in stock.'
                    );
                }
                $items[] = ['product' => $product, 'quantity' => $qty];
            }

            $isMember = $user !== null;
            $coupon   = null;

            if ($couponCode) {
                $coupon = Coupon::findByCode($couponCode);
                $base   = $this->pricing->calculate($items, $isMember);
                $error  = $coupon ? $coupon->errorFor($base['subtotal']) : 'Coupon code not found.';
                if ($error) {
                    throw new CheckoutException($error);
                }
            }

            $totals  = $this->pricing->calculate($items, $isMember, $coupon);
            $orderId = OrderModel::create([
                'order_number'     => $this->newOrderNumber(),
                'user_id'          => $isMember ? (int) $user['id'] : null,
                'customer_name'    => $data['name'],
                'customer_email'   => $data['email'],
                'customer_phone'   => $data['phone'],
                'shipping_address' => $data['address'],
                'shipping_city'    => $data['city'],
                'note'             => $data['note'] !== '' ? $data['note'] : null,
                'payment_method'   => $data['payment_method'],
                'payment_status'   => 'unpaid',
                'status'           => OrderStatus::PENDING,
                'guest_subtotal'   => $totals['guest_subtotal'],
                'member_discount'  => $totals['member_discount'],
                'subtotal'         => $totals['subtotal'],
                'coupon_code'      => $totals['coupon_code'],
                'coupon_discount'  => $totals['coupon_discount'],
                'delivery_fee'     => $totals['delivery_fee'],
                'total'            => $totals['total'],
                'created_at'       => date('Y-m-d H:i:s'),
            ]);

            foreach ($totals['lines'] as $line) {
                OrderModel::addItem($orderId, $line);
                if (!Product::decrementStock($line['product_id'], $line['quantity'])) {
                    // Someone else bought the last items between our check and now.
                    throw new CheckoutException($line['product_name'] . ' just sold out. Please review your cart.');
                }
            }

            if ($coupon && !$coupon->consume()) {
                throw new CheckoutException('This coupon has reached its usage limit.');
            }

            $pdo->commit();
            return OrderModel::findById($orderId);
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function newOrderNumber(): string
    {
        do {
            $number = 'SR-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 5));
        } while (OrderModel::numberExists($number));

        return $number;
    }
}

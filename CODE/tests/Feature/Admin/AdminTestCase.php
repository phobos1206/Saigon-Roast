<?php

namespace Tests\Feature\Admin;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Lớp nền cho các test khu admin: dựng sẵn user, sản phẩm, đơn hàng. */
abstract class AdminTestCase extends TestCase
{
    use RefreshDatabase;

    protected function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'is_active' => true]);
    }

    protected function customer(): User
    {
        return User::factory()->create(['role' => 'customer', 'is_active' => true]);
    }

    protected function makeProduct(array $override = []): Product
    {
        return Product::forceCreate(array_merge([
            'name' => 'Robusta 500g', 'price' => 100000, 'stock' => 10,
        ], $override));
    }

    protected function makeOrder(array $override = []): Order
    {
        static $n = 0;
        $n++;

        return Order::forceCreate(array_merge([
            'order_number'    => 'SR-TEST-' . str_pad((string) $n, 4, '0', STR_PAD_LEFT),
            'customer_name'   => 'Nguyen Van A',
            'customer_email'  => 'a@example.com',
            'customer_phone'  => '0901234567',
            'shipping_address' => '1 Le Loi',
            'shipping_city'   => 'Ho Chi Minh City',
            'payment_method'  => 'cod',
            'status'          => 'pending',
            'guest_subtotal'  => 100000,
            'subtotal'        => 100000,
            'delivery_fee'    => 30000,
            'total'           => 130000,
        ], $override));
    }

    protected function addItem(Order $order, Product $product, int $quantity): OrderItem
    {
        return OrderItem::forceCreate([
            'order_id'     => $order->id,
            'product_id'   => $product->id,
            'product_name' => $product->name,
            'guest_price'  => $product->price,
            'unit_price'   => $product->price,
            'quantity'     => $quantity,
            'line_total'   => $product->price * $quantity,
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Assumes the products table has at least: name, price, stock (adjust makeProduct() if it differs).
 */
class CheckoutTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(int $price = 100000, int $stock = 10): Product
    {
        return Product::forceCreate(['name' => 'Robusta 500g', 'price' => $price, 'stock' => $stock]);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Nguyen Van A', 'email' => 'a@example.com', 'phone' => '0901234567',
            'address' => '1 Le Loi', 'city' => 'Ho Chi Minh City', 'payment_method' => 'cod',
        ], $override);
    }

    public function test_guest_can_check_out_and_stock_is_reduced(): void
    {
        $product = $this->makeProduct();

        $response = $this->withSession(['cart' => [$product->id => 2]])->post('/checkout', $this->payload());

        $order = Order::firstOrFail();
        $response->assertRedirect(route('orders.confirmation', $order));
        $this->assertNull($order->user_id);
        $this->assertSame(200000 + 30000, (int) $order->total);
        $this->assertSame(8, (int) $product->fresh()->stock);
        $this->assertCount(1, $order->items);
    }

    public function test_member_gets_discount_and_order_is_in_history(): void
    {
        $product = $this->makeProduct();
        $user = User::factory()->create();

        $this->actingAs($user)->withSession(['cart' => [$product->id => 1]])->post('/checkout', $this->payload());

        $order = Order::firstOrFail();
        $this->assertSame($user->id, $order->user_id);
        $this->assertSame(10000, (int) $order->member_discount);
        $this->actingAs($user)->get('/orders')->assertOk()->assertSee($order->order_number);
    }

    public function test_cannot_order_more_than_stock(): void
    {
        $product = $this->makeProduct(stock: 1);

        $this->withSession(['cart' => [$product->id => 3]])->post('/checkout', $this->payload())
            ->assertSessionHasErrors('checkout');

        $this->assertSame(0, Order::count());
        $this->assertSame(1, (int) $product->fresh()->stock);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $product = $this->makeProduct();

        $this->withSession(['cart' => [$product->id => 1]])
            ->post('/checkout', $this->payload(['phone' => '123']))
            ->assertSessionHasErrors('phone');
    }

    public function test_coupon_is_applied_and_usage_counted(): void
    {
        $product = $this->makeProduct();
        Coupon::forceCreate(['code' => 'SAVE10', 'type' => 'percent', 'value' => 10, 'min_subtotal' => 0, 'used_count' => 0, 'is_active' => true]);

        $this->withSession(['cart' => [$product->id => 1]])
            ->postJson('/checkout/coupon', ['code' => 'save10'])->assertOk();
        $this->post('/checkout', $this->payload());

        $order = Order::firstOrFail();
        $this->assertSame(10000, (int) $order->coupon_discount);
        $this->assertSame(1, (int) Coupon::first()->used_count);
    }

    public function test_guest_cannot_view_someone_elses_order(): void
    {
        $product = $this->makeProduct();
        $this->withSession(['cart' => [$product->id => 1]])->post('/checkout', $this->payload());
        $order = Order::firstOrFail();

        $this->flushSession();
        $this->get(route('orders.confirmation', $order))->assertForbidden();

        $this->post('/orders/lookup', ['order_number' => $order->order_number, 'email' => 'a@example.com'])
            ->assertRedirect(route('orders.confirmation', $order));
        $this->get(route('orders.confirmation', $order))->assertOk();
    }
}


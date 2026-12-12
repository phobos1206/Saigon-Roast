<?php

namespace Tests\Unit;

use App\Models\Coupon;
use App\Models\Product;
use App\Services\PricingService;
use Tests\TestCase;

class PricingServiceTest extends TestCase
{
    private function items(): \Illuminate\Support\Collection
    {
        $a = (new Product())->forceFill(['id' => 1, 'name' => 'Robusta 500g', 'price' => 100000]);
        $b = (new Product())->forceFill(['id' => 2, 'name' => 'Phin filter', 'price' => 55000]);

        return collect([['product' => $a, 'quantity' => 2], ['product' => $b, 'quantity' => 1]]);
    }

    public function test_guest_pays_list_price_plus_delivery(): void
    {
        config(['shop.delivery_fee' => 30000, 'shop.member_discount_percent' => 10]);

        $t = (new PricingService())->calculate($this->items(), false);

        $this->assertSame(255000, $t['guest_subtotal']);
        $this->assertSame(0, $t['member_discount']);
        $this->assertSame(285000, $t['total']);
    }

    public function test_member_gets_ten_percent_off_guest_price(): void
    {
        config(['shop.delivery_fee' => 30000, 'shop.member_discount_percent' => 10]);

        $t = (new PricingService())->calculate($this->items(), true);

        $this->assertSame(25500, $t['member_discount']);
        $this->assertSame(229500, $t['subtotal']);
        $this->assertSame(259500, $t['total']);
    }

    public function test_percent_coupon_applies_after_member_discount(): void
    {
        config(['shop.delivery_fee' => 30000, 'shop.member_discount_percent' => 10]);
        $coupon = (new Coupon())->forceFill(['code' => 'SAVE10', 'type' => 'percent', 'value' => 10]);

        $t = (new PricingService())->calculate($this->items(), true, $coupon);

        $this->assertSame(22950, $t['coupon_discount']);
        $this->assertSame(236550, $t['total']); // 229500 - 22950 + 30000
    }

    public function test_fixed_coupon_never_exceeds_subtotal(): void
    {
        $coupon = (new Coupon())->forceFill(['type' => 'fixed', 'value' => 999999999]);

        $this->assertSame(255000, $coupon->discountFor(255000));
    }
}

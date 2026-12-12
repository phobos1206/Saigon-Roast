<?php

namespace Tests\Feature\Admin;

class AdminAccessTest extends AdminTestCase
{
    private function adminUrls(): array
    {
        return [
            route('admin.dashboard'),
            route('admin.orders.index'),
            route('admin.reports.index'),
            route('admin.products.index'),
            route('admin.categories.index'),
            route('admin.coupons.index'),
        ];
    }

    public function test_guest_is_redirected_to_login(): void
    {
        foreach ($this->adminUrls() as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_customer_is_forbidden(): void
    {
        $customer = $this->customer();

        foreach ($this->adminUrls() as $url) {
            $this->actingAs($customer)->get($url)->assertForbidden();
        }
    }

    public function test_customer_cannot_change_order_status(): void
    {
        $order = $this->makeOrder();

        $this->actingAs($this->customer())
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->status->value);
    }

    public function test_customer_cannot_export_csv(): void
    {
        $this->actingAs($this->customer())->get(route('admin.reports.exportCsv'))->assertForbidden();
    }

    public function test_admin_can_open_every_admin_page(): void
    {
        $admin = $this->admin();

        foreach ($this->adminUrls() as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }
}

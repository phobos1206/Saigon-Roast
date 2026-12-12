<?php

namespace Tests\Feature\Admin;

class OrderAdminTest extends AdminTestCase
{
    public function test_index_filters_by_status_and_searches(): void
    {
        $this->makeOrder(['order_number' => 'SR-AAA', 'customer_name' => 'Tran Binh', 'status' => 'pending']);
        $this->makeOrder(['order_number' => 'SR-BBB', 'customer_name' => 'Le Chi', 'status' => 'completed']);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', ['status' => 'completed']))
            ->assertSee('SR-BBB')->assertDontSee('SR-AAA');

        $this->actingAs($this->admin())
            ->get(route('admin.orders.index', ['search' => 'Tran']))
            ->assertSee('SR-AAA')->assertDontSee('SR-BBB');
    }

    public function test_show_page_displays_order_and_product_name_snapshot(): void
    {
        $product = $this->makeProduct(['name' => 'Cau Dat Arabica']);
        $order = $this->makeOrder(['order_number' => 'SR-SHOW']);
        $this->addItem($order, $product, 2);

        $this->actingAs($this->admin())
            ->get(route('admin.orders.show', $order))
            ->assertOk()->assertSee('SR-SHOW')->assertSee('Cau Dat Arabica');
    }

    public function test_valid_transition_updates_status(): void
    {
        $order = $this->makeOrder();

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame('processing', $order->fresh()->status->value);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $order = $this->makeOrder(['status' => 'completed']);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'pending'])
            ->assertSessionHasErrors('status');

        $this->assertSame('completed', $order->fresh()->status->value);
    }

    public function test_unknown_status_value_fails_validation(): void
    {
        $order = $this->makeOrder();

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'banana'])
            ->assertSessionHasErrors('status');
    }

    public function test_ajax_update_returns_json_with_next_transitions(): void
    {
        $order = $this->makeOrder();

        $this->actingAs($this->admin())
            ->patchJson(route('admin.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertOk()
            ->assertJsonPath('status', 'processing')
            ->assertJsonStructure(['message', 'label', 'badge_class', 'allowed_transitions']);
    }

    public function test_ajax_invalid_transition_returns_422(): void
    {
        $order = $this->makeOrder(['status' => 'cancelled']);

        $this->actingAs($this->admin())
            ->patchJson(route('admin.orders.updateStatus', $order), ['status' => 'processing'])
            ->assertStatus(422)
            ->assertJsonStructure(['message']);
    }

    public function test_cancelling_an_order_restores_stock(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->makeOrder();
        $this->addItem($order, $product, 2);

        $this->actingAs($this->admin())
            ->patch(route('admin.orders.updateStatus', $order), ['status' => 'cancelled']);

        $this->assertSame('cancelled', $order->fresh()->status->value);
        $this->assertSame(7, (int) $product->fresh()->stock);
    }

    public function test_a_cancelled_order_cannot_be_cancelled_again_so_stock_is_not_restored_twice(): void
    {
        $product = $this->makeProduct(['stock' => 5]);
        $order = $this->makeOrder();
        $this->addItem($order, $product, 2);
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.orders.updateStatus', $order), ['status' => 'cancelled']);
        $this->actingAs($admin)->patch(route('admin.orders.updateStatus', $order), ['status' => 'cancelled']);

        $this->assertSame(7, (int) $product->fresh()->stock);
    }
}

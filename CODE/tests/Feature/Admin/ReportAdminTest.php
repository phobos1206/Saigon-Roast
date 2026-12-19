<?php

namespace Tests\Feature\Admin;

class ReportAdminTest extends AdminTestCase
{
    public function test_dashboard_revenue_excludes_cancelled_orders(): void
    {
        $this->makeOrder(['total' => 100000, 'status' => 'pending']);
        $this->makeOrder(['total' => 50000, 'status' => 'cancelled']);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewHas('totalRevenue', fn ($v) => (int) $v === 100000)
            ->assertViewHas('totalOrders', 2);
    }

    public function test_dashboard_lists_low_stock_products_only(): void
    {
        $this->makeProduct(['name' => 'Gần hết hàng', 'stock' => 3]);
        $this->makeProduct(['name' => 'Còn nhiều hàng', 'stock' => 50]);

        $this->actingAs($this->admin())
            ->get(route('admin.dashboard'))
            ->assertSee('Gần hết hàng')->assertDontSee('Còn nhiều hàng');
    }

    public function test_report_counts_and_revenue_for_date_range(): void
    {
        $this->makeOrder(['total' => 200000, 'status' => 'completed']);
        $this->makeOrder(['total' => 80000, 'status' => 'cancelled']);
        $this->makeOrder(['total' => 120000, 'status' => 'pending', 'created_at' => now()->subYear()]);

        $today = now()->toDateString();

        $this->actingAs($this->admin())
            ->get(route('admin.reports.index', ['from_date' => $today, 'to_date' => $today]))
            ->assertOk()
            ->assertViewHas('totalOrders', 2)
            ->assertViewHas('completedOrders', 1)
            ->assertViewHas('cancelledOrders', 1)
            ->assertViewHas('totalRevenue', fn ($v) => (int) $v === 200000);
    }

    public function test_report_rejects_invalid_dates(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['from_date' => 'not-a-date']))
            ->assertSessionHasErrors('from_date');

        $this->actingAs($admin)
            ->get(route('admin.reports.index', ['from_date' => '2026-12-10', 'to_date' => '2026-12-01']))
            ->assertSessionHasErrors('to_date');
    }

    public function test_csv_export_downloads_orders_and_neutralises_formulas(): void
    {
        $this->makeOrder(['order_number' => 'SR-CSV1', 'customer_name' => '=HYPERLINK("http://evil")']);

        $response = $this->actingAs($this->admin())->get(route('admin.reports.exportCsv'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));

        $csv = $response->streamedContent();
        $this->assertStringContainsString('SR-CSV1', $csv);
        $this->assertStringContainsString("'=HYPERLINK", $csv); // đã chèn ' đứng trước công thức
    }
}

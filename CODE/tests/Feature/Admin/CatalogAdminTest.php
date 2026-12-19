<?php

namespace Tests\Feature\Admin;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class CatalogAdminTest extends AdminTestCase
{
    private function productData(array $override = []): array
    {
        return array_merge([
            'name' => 'Culi Rang Đậm', 'price' => 150000, 'stock' => 20, 'weight_grams' => 500, 'is_active' => 1,
        ], $override);
    }

    // ---------- Products ----------
    public function test_admin_can_create_product_with_auto_slug(): void
    {
        $category = Category::create(['name' => 'Hạt', 'slug' => 'hat']);

        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), $this->productData(['category_id' => $category->id]))
            ->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertSame('culi-rang-dam', $product->slug);
        $this->assertSame($category->id, $product->category_id);
    }

    public function test_duplicate_product_names_get_unique_slugs(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.products.store'), $this->productData());
        $this->actingAs($admin)->post(route('admin.products.store'), $this->productData());

        $this->assertEqualsCanonicalizing(['culi-rang-dam', 'culi-rang-dam-2'], Product::pluck('slug')->all());
    }

    public function test_product_validation_errors(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.products.store'), ['name' => '', 'price' => -5, 'stock' => 'abc', 'weight_grams' => 0])
            ->assertSessionHasErrors(['name', 'price', 'stock', 'weight_grams']);

        $this->assertSame(0, Product::count());
    }

    public function test_admin_can_update_and_delete_product(): void
    {
        $admin = $this->admin();
        $product = $this->makeProduct(['slug' => 'old']);

        $this->actingAs($admin)
            ->put(route('admin.products.update', $product), $this->productData(['name' => 'Tên mới', 'price' => 99000]))
            ->assertRedirect(route('admin.products.index'));

        $this->assertSame('Tên mới', $product->fresh()->name);
        $this->assertSame('old', $product->fresh()->slug); // slug giữ ổn định khi sửa

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))
            ->assertRedirect(route('admin.products.index'));
        $this->assertNull(Product::find($product->id));
    }

    public function test_deleting_product_keeps_order_history(): void
    {
        $product = $this->makeProduct(['name' => 'Sẽ bị xóa']);
        $order = $this->makeOrder();
        $this->addItem($order, $product, 1);

        $this->actingAs($this->admin())->delete(route('admin.products.destroy', $product));

        $item = $order->items()->first();
        $this->assertNull($item->product_id);
        $this->assertSame('Sẽ bị xóa', $item->product_name);
    }

    public function test_product_index_search_and_low_stock_filter(): void
    {
        $this->makeProduct(['name' => 'Alpha Roast', 'stock' => 2]);
        $this->makeProduct(['name' => 'Beta Roast', 'stock' => 40]);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.products.index', ['search' => 'Alpha']))
            ->assertSee('Alpha Roast')->assertDontSee('Beta Roast');

        $this->actingAs($admin)->get(route('admin.products.index', ['stock' => 'low']))
            ->assertSee('Alpha Roast')->assertDontSee('Beta Roast');
    }

    public function test_product_image_upload_is_stored(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('Cần extension GD để tạo ảnh giả.');
        }
        Storage::fake('public');

        $this->actingAs($this->admin())->post(route('admin.products.store'), $this->productData([
            'image' => UploadedFile::fake()->image('coffee.jpg', 200, 200),
        ]))->assertSessionHasNoErrors();

        $path = Product::firstOrFail()->image;
        Storage::disk('public')->assertExists($path);
    }

    public function test_non_image_upload_is_rejected(): void
    {
        $this->actingAs($this->admin())->post(route('admin.products.store'), $this->productData([
            'image' => UploadedFile::fake()->create('virus.exe', 10, 'application/octet-stream'),
        ]))->assertSessionHasErrors('image');
    }

    // ---------- Categories ----------
    public function test_admin_can_create_category_and_name_must_be_unique(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Cà phê hạt', 'is_active' => 1])
            ->assertRedirect(route('admin.categories.index'));
        $this->assertSame('ca-phe-hat', Category::firstOrFail()->slug);

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Cà phê hạt'])
            ->assertSessionHasErrors('name');
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $category = Category::create(['name' => 'Có hàng', 'slug' => 'co-hang']);
        $this->makeProduct(['category_id' => $category->id]);

        $this->actingAs($this->admin())->delete(route('admin.categories.destroy', $category))
            ->assertSessionHasErrors('delete');

        $this->assertNotNull(Category::find($category->id));
    }

    public function test_empty_category_can_be_deleted(): void
    {
        $category = Category::create(['name' => 'Trống', 'slug' => 'trong']);

        $this->actingAs($this->admin())->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertNull(Category::find($category->id));
    }

    // ---------- Coupons ----------
    public function test_coupon_code_is_stored_uppercase(): void
    {
        $this->actingAs($this->admin())->post(route('admin.coupons.store'), [
            'code' => ' summer10 ', 'type' => 'percent', 'value' => 10, 'is_active' => 1,
        ])->assertRedirect(route('admin.coupons.index'));

        $coupon = Coupon::firstOrFail();
        $this->assertSame('SUMMER10', $coupon->code);
        $this->assertNotNull(Coupon::findByCode('summer10'));
    }

    public function test_percent_coupon_cannot_exceed_100_but_fixed_can(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post(route('admin.coupons.store'), ['code' => 'BIG', 'type' => 'percent', 'value' => 150])
            ->assertSessionHasErrors('value');

        $this->actingAs($admin)->post(route('admin.coupons.store'), ['code' => 'BIG', 'type' => 'fixed', 'value' => 150000])
            ->assertSessionHasNoErrors();
    }

    public function test_duplicate_coupon_code_is_rejected(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.coupons.store'), ['code' => 'DUP', 'type' => 'fixed', 'value' => 1000]);

        $this->actingAs($admin)->post(route('admin.coupons.store'), ['code' => 'dup', 'type' => 'fixed', 'value' => 2000])
            ->assertSessionHasErrors('code');
    }

    public function test_coupon_can_be_updated_keeping_its_own_code(): void
    {
        $admin = $this->admin();
        $this->actingAs($admin)->post(route('admin.coupons.store'), ['code' => 'KEEP', 'type' => 'fixed', 'value' => 1000]);
        $coupon = Coupon::firstOrFail();

        $this->actingAs($admin)->put(route('admin.coupons.update', $coupon), [
            'code' => 'KEEP', 'type' => 'fixed', 'value' => 5000, 'min_subtotal' => 100000,
        ])->assertSessionHasNoErrors();

        $this->assertSame(5000, (int) $coupon->fresh()->value);
    }

    public function test_coupon_can_be_deleted(): void
    {
        $coupon = Coupon::create(['code' => 'DEL', 'type' => 'fixed', 'value' => 1000, 'min_subtotal' => 0, 'is_active' => true]);

        $this->actingAs($this->admin())->delete(route('admin.coupons.destroy', $coupon))
            ->assertRedirect(route('admin.coupons.index'));

        $this->assertNull(Coupon::find($coupon->id));
    }
}

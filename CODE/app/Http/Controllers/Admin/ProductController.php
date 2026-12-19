<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Support\UniqueSlug;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $products = Product::with('category')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . addcslashes($search, '%_\\') . '%'))
            ->when($request->filled('category'), fn ($q) => $q->where('category_id', $request->input('category')))
            ->when($request->input('status') === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn ($q) => $q->where('is_active', false))
            ->when($request->input('stock') === 'low', fn ($q) => $q->where('stock', '<=', 5))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        return view('admin.products.create', [
            'product'    => new Product(['is_active' => true, 'weight_grams' => 250, 'stock' => 0]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request)
    {
        $data = $this->payload($request);
        $data['slug'] = UniqueSlug::make(Product::class, $data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Đã thêm sản phẩm \"{$product->name}\".");
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product'    => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product)
    {
        $data = $this->payload($request);

        if ($request->hasFile('image')) {
            $this->deleteImage($product->image);
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('admin.products.index')
            ->with('success', "Đã cập nhật sản phẩm \"{$product->name}\".");
    }

    public function destroy(Product $product)
    {
        // order_items.product_id là nullOnDelete và đã lưu sẵn product_name,
        // nên xóa sản phẩm không làm mất lịch sử đơn hàng.
        $name = $product->name;
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')
            ->with('success', "Đã xóa sản phẩm \"{$name}\".");
    }

    private function payload(ProductRequest $request): array
    {
        $data = Arr::except($request->validated(), ['image']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }

    private function deleteImage(?string $path): void
    {
        // Ảnh có thể là URL ngoài (seed/nhập tay) -> chỉ xóa file do mình upload
        if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
            Storage::disk('public')->delete($path);
        }
    }
}

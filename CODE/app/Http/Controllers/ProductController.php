<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    private const SORTS = [
        'newest'     => 'Newest',
        'price_asc'  => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'name'       => 'Name A–Z',
    ];

    /** Danh sách sản phẩm: tìm kiếm, lọc theo danh mục + mức rang, sắp xếp, phân trang. */
    public function index(Request $request)
    {
        $data = $request->validate([
            'search'   => 'nullable|string|max:100',
            'category' => 'nullable|integer|min:1',
            'roast'    => 'nullable|string|max:50',
            'sort'     => 'nullable|in:' . implode(',', array_keys(self::SORTS)),
        ]);

        $query = Product::query()->with('category')->where('is_active', true);

        if (! empty($data['search'])) {
            $query->where('name', 'like', '%' . trim($data['search']) . '%');
        }
        if (! empty($data['category'])) {
            $query->where('category_id', $data['category']);
        }
        if (! empty($data['roast'])) {
            $query->where('roast_level', $data['roast']);
        }

        match ($data['sort'] ?? 'newest') {
            'price_asc'  => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name'       => $query->orderBy('name'),
            default      => $query->latest(),
        };

        return view('products.index', [
            'products'   => $query->paginate(12)->withQueryString(),
            'categories' => Category::where('is_active', true)->orderBy('name')->get(),
            'roasts'     => Product::where('is_active', true)->whereNotNull('roast_level')
                                ->distinct()->orderBy('roast_level')->pluck('roast_level'),
            'sorts'      => self::SORTS,
        ]);
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);

        $product->load('category');

        return view('products.show', compact('product'));
    }
}

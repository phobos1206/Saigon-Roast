<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Support\UniqueSlug;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('products')->orderBy('name')->paginate(10);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create', [
            'category' => new Category(['is_active' => true]),
        ]);
    }

    public function store(CategoryRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');
        $data['slug'] = UniqueSlug::make(Category::class, $data['name']);

        $category = Category::create($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã thêm danh mục \"{$category->name}\".");
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category)
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        $category->update($data);

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã cập nhật danh mục \"{$category->name}\".");
    }

    public function destroy(Category $category)
    {
        // Không cho xóa danh mục còn sản phẩm (tránh sản phẩm mất danh mục âm thầm)
        if ($category->products()->exists()) {
            return back()->withErrors([
                'delete' => "Không thể xóa \"{$category->name}\" vì còn sản phẩm thuộc danh mục này.",
            ]);
        }

        $name = $category->name;
        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', "Đã xóa danh mục \"{$name}\".");
    }
}

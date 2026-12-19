<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // quyền admin đã kiểm tra bằng middleware ở routes/admin.php
    }

    public function rules(): array
    {
        return [
            'name'          => ['required', 'string', 'max:150'],
            'category_id'   => ['nullable', 'integer', 'exists:categories,id'],
            'roast_level'   => ['nullable', 'string', 'max:50'],
            'origin'        => ['nullable', 'string', 'max:100'],
            'tasting_notes' => ['nullable', 'string', 'max:255'],
            'weight_grams'  => ['required', 'integer', 'min:1', 'max:100000'],
            'price'         => ['required', 'integer', 'min:0', 'max:1000000000'],
            'stock'         => ['required', 'integer', 'min:0', 'max:1000000'],
            'description'   => ['nullable', 'string', 'max:5000'],
            'image'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active'     => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'tên sản phẩm', 'category_id' => 'danh mục', 'weight_grams' => 'khối lượng',
            'price' => 'giá', 'stock' => 'tồn kho', 'image' => 'ảnh', 'description' => 'mô tả',
        ];
    }
}

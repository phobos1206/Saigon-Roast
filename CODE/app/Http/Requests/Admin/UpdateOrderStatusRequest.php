<?php

namespace App\Http\Requests\Admin;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Route đã được bảo vệ bởi middleware ['auth', 'admin']
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::enum(OrderStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Vui lòng chọn trạng thái đơn hàng.',
            'status.enum' => 'Trạng thái đơn hàng không hợp lệ.',
        ];
    }

    public function statusEnum(): OrderStatus
    {
        return OrderStatus::from($this->validated('status'));
    }
}

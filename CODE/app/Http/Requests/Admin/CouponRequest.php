<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CouponRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** Mã luôn lưu IN HOA (Coupon::findByCode tìm theo strtoupper). */
    protected function prepareForValidation(): void
    {
        if ($this->has('code')) {
            $this->merge(['code' => strtoupper(trim((string) $this->input('code')))]);
        }
    }

    public function rules(): array
    {
        // Giảm theo %: 1-100. Giảm cố định: số tiền VND.
        $valueRules = $this->input('type') === 'percent'
            ? ['required', 'integer', 'min:1', 'max:100']
            : ['required', 'integer', 'min:1', 'max:1000000000'];

        return [
            'code'         => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($this->route('coupon'))],
            'type'         => ['required', Rule::in(['percent', 'fixed'])],
            'value'        => $valueRules,
            'min_subtotal' => ['nullable', 'integer', 'min:0', 'max:1000000000'],
            'usage_limit'  => ['nullable', 'integer', 'min:1', 'max:1000000'],
            'expires_at'   => ['nullable', 'date'],
            'is_active'    => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.regex' => 'Mã chỉ gồm chữ cái, số, dấu gạch ngang hoặc gạch dưới.',
        ];
    }

    public function attributes(): array
    {
        return [
            'code' => 'mã giảm giá', 'type' => 'loại', 'value' => 'giá trị', 'min_subtotal' => 'đơn tối thiểu',
            'usage_limit' => 'giới hạn lượt dùng', 'expires_at' => 'ngày hết hạn',
        ];
    }
}

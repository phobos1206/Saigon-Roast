<?php

namespace App\Http\Requests;

use App\Enums\PaymentMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // guests are allowed to check out
    }

    public function rules(): array
    {
        return [
            'name'           => ['required', 'string', 'max:100'],
            'email'          => ['required', 'email:rfc', 'max:150'],
            'phone'          => ['required', 'regex:/^(0|\+84)[0-9]{9,10}$/'],
            'address'        => ['required', 'string', 'max:255'],
            'city'           => ['required', 'string', 'max:100'],
            'note'           => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a valid Vietnamese phone number, e.g. 0901234567 or +84901234567.',
        ];
    }
}

        return [
            'phone.regex' => 'Enter a valid Vietnamese phone number, e.g. 0901234567 or +84901234567.',
        ];
    }
}

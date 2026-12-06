<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Columns match the checkout coupons table: code, type, value, min_subtotal, usage_limit, used_count, is_active, expires_at. */
class CouponController extends Controller
{
    public function index()
    {
        $coupons = Coupon::latest()->paginate(10);

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.form', ['coupon' => new Coupon(['type' => 'percent', 'is_active' => true, 'min_subtotal' => 0])]);
    }

    public function store(Request $request)
    {
        Coupon::create($this->validated($request));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon created.');
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.form', compact('coupon'));
    }

    public function update(Request $request, Coupon $coupon)
    {
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('success', 'Coupon updated.');
    }

    public function destroy(Coupon $coupon)
    {
        // Orders only store coupon_code as plain text, so deleting a coupon does not affect placed orders.
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    private function validated(Request $request, ?Coupon $coupon = null): array
    {
        // Checkout looks codes up with strtoupper(trim(...)), so always store them in uppercase.
        $request->merge(['code' => strtoupper(trim((string) $request->input('code')))]);

        $data = $request->validate([
            'code'         => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9_-]+$/', Rule::unique('coupons', 'code')->ignore($coupon?->id)],
            'type'         => ['required', Rule::in(['percent', 'fixed'])],
            'value'        => ['required', 'integer', 'min:1', 'max:100000000'],
            'min_subtotal' => ['nullable', 'integer', 'min:0'],
            'usage_limit'  => ['nullable', 'integer', 'min:1'],
            'expires_at'   => ['nullable', 'date'],
        ], [
            'code.regex' => 'The code may only contain uppercase letters, digits, hyphens and underscores.',
        ]);

        if ($data['type'] === 'percent' && $data['value'] > 100) {
            throw ValidationException::withMessages(['value' => 'A percentage discount cannot exceed 100.']);
        }

        $data['min_subtotal'] = $data['min_subtotal'] ?? 0;
        $data['usage_limit']  = $data['usage_limit'] ?? null;
        $data['is_active']    = $request->boolean('is_active');

        return $data;
    }
}

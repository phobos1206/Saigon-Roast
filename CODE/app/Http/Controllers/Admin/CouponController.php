<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CouponRequest;
use App\Models\Coupon;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $coupons = Coupon::query()
            ->when($search !== '', fn ($q) => $q->where('code', 'like', '%' . addcslashes(strtoupper($search), '%_\\') . '%'))
            ->when($request->input('status') === 'active', fn ($q) => $q->where('is_active', true))
            ->when($request->input('status') === 'inactive', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.coupons.index', compact('coupons'));
    }

    public function create()
    {
        return view('admin.coupons.create', [
            'coupon' => new Coupon(['type' => 'percent', 'is_active' => true, 'min_subtotal' => 0]),
        ]);
    }

    public function store(CouponRequest $request)
    {
        $coupon = Coupon::create($this->payload($request));

        return redirect()->route('admin.coupons.index')
            ->with('success', "Đã tạo mã {$coupon->code}.");
    }

    public function edit(Coupon $coupon)
    {
        return view('admin.coupons.edit', compact('coupon'));
    }

    public function update(CouponRequest $request, Coupon $coupon)
    {
        $coupon->update($this->payload($request));

        return redirect()->route('admin.coupons.index')
            ->with('success', "Đã cập nhật mã {$coupon->code}.");
    }

    public function destroy(Coupon $coupon)
    {
        // Đơn hàng chỉ lưu chuỗi coupon_code (không có khóa ngoại) nên xóa mã không ảnh hưởng đơn cũ.
        $code = $coupon->code;
        $coupon->delete();

        return redirect()->route('admin.coupons.index')
            ->with('success', "Đã xóa mã {$code}.");
    }

    private function payload(CouponRequest $request): array
    {
        $data = $request->validated();
        $data['min_subtotal'] = (int) ($data['min_subtotal'] ?? 0);
        $data['usage_limit']  = $data['usage_limit'] ?? null;
        $data['is_active']    = $request->boolean('is_active');
        // Hết hạn vào cuối ngày được chọn
        $data['expires_at']   = ! empty($data['expires_at']) ? Carbon::parse($data['expires_at'])->endOfDay() : null;

        return $data;
    }
}

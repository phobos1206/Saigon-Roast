<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Services\CartService;
use App\Services\PricingService;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(
        private CartService $cart,
        private PricingService $pricing,
    ) {
    }

    public function index()
    {
        $items    = $this->cart->items();
        $isMember = auth()->check();
        $totals   = $this->pricing->calculate($items, $isMember);

        return view('cart.index', compact('items', 'totals', 'isMember'));
    }

    public function add(Request $request, int $id)
    {
        $request->validate(['quantity' => 'nullable|integer|min:1']);

        $product  = Product::where('is_active', true)->findOrFail($id);
        $quantity = (int) $request->input('quantity', 1);
        $newQuantity = $this->cart->quantityOf($product->id) + $quantity;

        if ($newQuantity > $product->stock) {
            $message = 'Not enough stock available.';

            return $request->expectsJson()
                ? response()->json(['success' => false, 'message' => $message], 422)
                : back()->with('error', $message);
        }

        $this->cart->set($product->id, $newQuantity);

        if ($request->expectsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => 'Product added to cart successfully.',
                'cart_count' => $this->cart->count(),
                'quantity'   => $newQuantity,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    /** AJAX: đổi số lượng, trả về tổng mới để cập nhật trang không cần reload. */
    public function update(Request $request, int $id): JsonResponse
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $product  = Product::where('is_active', true)->findOrFail($id);
        $quantity = (int) $request->input('quantity');

        if ($this->cart->quantityOf($product->id) === 0) {
            return response()->json(['success' => false, 'message' => 'Product not found in cart.'], 404);
        }
        if ($quantity > $product->stock) {
            return response()->json(['success' => false, 'message' => 'Not enough stock available.'], 422);
        }

        $this->cart->set($product->id, $quantity);

        return response()->json(['success' => true, 'message' => 'Cart updated successfully.'] + $this->payload());
    }

    /** AJAX: xoá sản phẩm khỏi giỏ. */
    public function remove(int $id): JsonResponse
    {
        if ($this->cart->quantityOf($id) === 0) {
            return response()->json(['success' => false, 'message' => 'Product not found in cart.'], 404);
        }

        $this->cart->remove($id);

        return response()->json(['success' => true, 'message' => 'Product removed from cart.'] + $this->payload());
    }

    private function payload(): array
    {
        $items  = $this->cart->items();
        $totals = $this->pricing->calculate($items, auth()->check());

        return [
            'cart_count'  => $this->cart->count(),
            'is_empty'    => $items->isEmpty(),
            'line_totals' => collect($totals['lines'])
                ->mapWithKeys(fn ($l) => [$l['product_id'] => Money::format($l['line_total'])])
                ->all(),
            'totals' => [
                'guest_subtotal'  => Money::format($totals['guest_subtotal']),
                'member_discount' => Money::format($totals['member_discount']),
                'has_member_discount' => $totals['member_discount'] > 0,
                'delivery_fee'    => Money::format($totals['delivery_fee']),
                'total'           => Money::format($totals['total']),
            ],
        ];
    }
}

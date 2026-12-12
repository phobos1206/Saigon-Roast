
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display shopping cart.
     */
    public function index()
    {
        $cart = session()->get('cart', []);

        $products = Product::whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('cart', 'products'));
    }

    /**
     * Add product to cart.
     */
    public function add(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'nullable|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        $quantity = (int) $request->input('quantity', 1);

        $cart = session()->get('cart', []);

        $newQuantity = ($cart[$id] ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            $message = 'Not enough stock available.';

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $message,
                ], 422);
            }

            return back()->with('error', $message);
        }

        $cart[$id] = $newQuantity;

        session()->put('cart', $cart);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Product added to cart successfully.',
                'cart_count' => array_sum($cart),
                'quantity' => $newQuantity,
            ]);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart!');
    }

    /**
     * Update product quantity in cart.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);

        $quantity = (int) $request->input('quantity');

        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available.',
            ], 422);
        }

        $cart = session()->get('cart', []);

        if (!array_key_exists($id, $cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart.',
            ], 404);
        }

        $cart[$id] = $quantity;

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
            'cart_count' => array_sum($cart),
            'quantity' => $quantity,
        ]);
    }

    /**
     * Remove product from cart.
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (!array_key_exists($id, $cart)) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found in cart.',
            ], 404);
        }

        unset($cart[$id]);

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart.',
            'cart_count' => array_sum($cart),
        ]);
    }
}

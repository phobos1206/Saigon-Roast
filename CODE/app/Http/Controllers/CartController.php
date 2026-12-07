
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        return view('cart.index', compact('cart', 'products'));
    }

    public function add(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $quantity = max(1, (int) $request->input('quantity', 1));

        $cart = session()->get('cart', []);
        $newQuantity = ($cart[$id] ?? 0) + $quantity;

        if ($newQuantity > $product->stock) {
            return back()->with('error', 'Not enough stock available.');
        }

        $cart[$id] = $newQuantity;
        session()->put('cart', $cart);

        return redirect()->route('cart.index')
            ->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($id);
        $quantity = (int) $request->quantity;

        if ($quantity > $product->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock available.',
            ], 422);
        }

        $cart = session()->get('cart', []);
        $cart[$id] = $quantity;
        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully.',
        ]);
    }

    public function remove($id)
    {
        $cart = session()->get('cart', []);

        unset($cart[$id]);

        session()->put('cart', $cart);

        return response()->json([
            'success' => true,
            'message' => 'Product removed from cart.',
        ]);
    }
}


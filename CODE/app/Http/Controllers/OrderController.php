<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** Member order history (auth middleware in routes). */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /** Used for both the confirmation page (guest + member) and the member's order detail. */
    public function show(Request $request, Order $order)
    {
        abort_unless($order->isAccessibleBy($request->user()), 403);

        return view('orders.show', [
            'order'      => $order->load('items'),
            'justPlaced' => $request->routeIs('orders.confirmation'),
        ]);
    }

    public function lookupForm()
    {
        return view('orders.lookup');
    }

    /** Guest order lookup by order number + email (advanced feature). */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'order_number' => ['required', 'string', 'max:30'],
            'email'        => ['required', 'email'],
        ]);

        $order = Order::where('order_number', strtoupper(trim($data['order_number'])))
            ->where('customer_email', $data['email'])
            ->first();

        if (! $order) {
            // Same message whether the number or the email is wrong: do not leak which one matched.
            return back()->withInput()->withErrors(['order_number' => 'No order matches that number and email.']);
        }

        $ids = (array) session('guest_order_ids', []);
        if (! in_array($order->id, $ids)) {
            session()->push('guest_order_ids', $order->id);
        }

        return redirect()->route('orders.confirmation', $order);
    }
}

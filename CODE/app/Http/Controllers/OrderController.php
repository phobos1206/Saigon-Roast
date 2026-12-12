<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** Member: danh sách đơn của chính mình. */
    public function index(Request $request)
    {
        $orders = $request->user()->orders()->latest()->paginate(10);

        return view('orders.index', compact('orders'));
    }

    /** Trang xác nhận đơn (orders.confirmation) và chi tiết đơn (orders.show). */
    public function show(Request $request, Order $order)
    {
        abort_unless($order->isAccessibleBy($request->user()), 403);

        $order->load('items');

        return view('orders.show', [
            'order'      => $order,
            'justPlaced' => $request->routeIs('orders.confirmation'),
        ]);
    }

    public function lookupForm()
    {
        return view('orders.lookup');
    }

    /** Khách vãng lai tra cứu đơn bằng mã đơn + email. */
    public function lookup(Request $request)
    {
        $data = $request->validate([
            'order_number' => ['required', 'string', 'max:30'],
            'email'        => ['required', 'email', 'max:150'],
        ]);

        $order = Order::where('order_number', strtoupper(trim($data['order_number'])))
            ->whereRaw('LOWER(customer_email) = ?', [strtolower(trim($data['email']))])
            ->first();

        // Cùng một thông báo cho mọi trường hợp sai để không lộ đơn nào tồn tại.
        if (! $order) {
            return back()->withInput()
                ->withErrors(['order_number' => 'Không tìm thấy đơn hàng khớp với mã đơn và email này.']);
        }

        if (! in_array($order->id, (array) session('guest_order_ids', []))) {
            session()->push('guest_order_ids', $order->id);
        }

        return redirect()->route('orders.confirmation', $order);
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::latest()
            ->status($request->input('status'))
            ->search($request->input('search'))
            ->paginate(10)
            ->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items.product', 'user');

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order)
    {
        $newStatus = $request->statusEnum();

        try {
            $updatedOrder = DB::transaction(function () use ($order, $newStatus) {
                // Lock the order row to avoid race conditions
                $lockedOrder = Order::whereKey($order->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                // Reject invalid status transitions on the server side
                if (! $lockedOrder->status->canTransitionTo($newStatus)) {
                    throw ValidationException::withMessages([
                        'status' => "Cannot change status from '{$lockedOrder->status->label()}' to '{$newStatus->label()}'.",
                    ]);
                }

                // When cancelling, restore product stock (with a row lock on the product)
                if ($newStatus === OrderStatus::Cancelled) {
                    $lockedOrder->load('items');
                    foreach ($lockedOrder->items as $item) {
                        if ($item->product_id) {
                            $product = Product::whereKey($item->product_id)
                                ->lockForUpdate()
                                ->first();
                            if ($product) {
                                $product->increment('stock', $item->quantity);
                            }
                        }
                    }

                    // Give back one coupon use (checkout incremented used_count when the order was placed)
                    if ($lockedOrder->coupon_code) {
                        Coupon::where('code', $lockedOrder->coupon_code)
                            ->where('used_count', '>', 0)
                            ->decrement('used_count');
                    }
                }

                $lockedOrder->update(['status' => $newStatus]);

                return $lockedOrder->fresh();
            });
        } catch (ValidationException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->validator->errors()->first('status'),
                ], 422);
            }

            return redirect()
                ->route('admin.orders.show', $order)
                ->withErrors($e->errors());
        }

        $message = "Order #{$updatedOrder->order_number} status changed to '{$updatedOrder->status->label()}'.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'status' => $updatedOrder->status->value,
                'label' => $updatedOrder->status->label(),
                'badge_class' => $updatedOrder->status->badgeClass(),
                'allowed_transitions' => collect($updatedOrder->status->allowedTransitions())
                    ->map(fn (OrderStatus $st) => [
                        'value' => $st->value,
                        'label' => $st->label(),
                    ])
                    ->values(),
            ]);
        }

        return redirect()
            ->route('admin.orders.show', $updatedOrder)
            ->with('success', $message);
    }
}

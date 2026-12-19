<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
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
                // Khóa dòng đơn hàng để tránh race condition
                $lockedOrder = Order::whereKey($order->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                // Chặn chuyển trạng thái sai ở phía server
                if (! $lockedOrder->status->canTransitionTo($newStatus)) {
                    throw ValidationException::withMessages([
                        'status' => "Không thể chuyển từ \"{$lockedOrder->status->label()}\" sang \"{$newStatus->label()}\".",
                    ]);
                }

                // Nếu hủy đơn thì hoàn lại tồn kho sản phẩm (có khóa dòng product)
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

        $message = "Đã cập nhật trạng thái đơn #{$updatedOrder->order_number} sang \"{$updatedOrder->status->label()}\".";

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

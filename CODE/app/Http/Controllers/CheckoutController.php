<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Exceptions\CheckoutException;
use App\Http\Requests\CheckoutRequest;
use App\Models\Coupon;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\PricingService;
use App\Support\Money;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    private const COUPON_SESSION = 'checkout.coupon';

    public function __construct(
        private CartService $cart,
        private PricingService $pricing,
        private CheckoutService $checkout,
    ) {
    }

    public function index(Request $request)
    {
        if ($this->cart->isEmpty()) {
            return redirect($this->cartUrl())->with('error', 'Your cart is empty.');
        }

        [$items, $totals] = $this->currentPricing($request);
        $user = $request->user();

        $defaults = [
            'name'    => $user->name ?? '',
            'email'   => $user->email ?? '',
            'phone'   => $user->phone ?? '',
            'address' => $user->address ?? '',
            'city'    => $user->city ?? '',
        ];

        return view('checkout.index', [
            'items'    => $items,
            'totals'   => $totals,
            'defaults' => $defaults,
            'isMember' => $user !== null,
            'methods'  => PaymentMethod::cases(),
        ]);
    }

    public function store(CheckoutRequest $request)
    {
        try {
            $order = $this->checkout->placeOrder(
                $request->validated(),
                $request->user(),
                session(self::COUPON_SESSION),
            );
        } catch (CheckoutException $e) {
            return redirect()->route('checkout.index')
                ->withInput()
                ->withErrors(['checkout' => $e->getMessage()]);
        }

        $this->cart->clear();
        session()->forget(self::COUPON_SESSION);

        if (! $request->user()) {
            session()->push('guest_order_ids', $order->id);
        }

        return $order->payment_method === PaymentMethod::Card
            ? redirect()->route('checkout.payment', $order)
            : redirect()->route('orders.confirmation', $order);
    }

    /** AJAX: apply a coupon and return the recalculated totals. */
    public function applyCoupon(Request $request): JsonResponse
    {
        $data = $request->validate(['code' => ['required', 'string', 'max:50']]);

        [$items] = $this->currentPricing($request, withCoupon: false);
        if ($items->isEmpty()) {
            return response()->json(['message' => 'Your cart is empty.'], 422);
        }

        $base   = $this->pricing->calculate($items, $request->user() !== null);
        $coupon = Coupon::findByCode($data['code']);
        $error  = $coupon ? $coupon->errorFor($base['subtotal']) : 'Coupon code not found.';

        if ($error) {
            return response()->json(['message' => $error], 422);
        }

        session([self::COUPON_SESSION => $coupon->code]);
        $totals = $this->pricing->calculate($items, $request->user() !== null, $coupon);

        return response()->json([
            'message' => "Coupon {$coupon->code} applied.",
            'totals'  => $this->formatTotals($totals),
        ]);
    }

    /** AJAX: remove the applied coupon. */
    public function removeCoupon(Request $request): JsonResponse
    {
        session()->forget(self::COUPON_SESSION);
        [, $totals] = $this->currentPricing($request);

        return response()->json([
            'message' => 'Coupon removed.',
            'totals'  => $this->formatTotals($totals),
        ]);
    }

    // ---- simulated payment -------------------------------------------------

    public function payment(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->isPaid() || $order->payment_method !== PaymentMethod::Card) {
            return redirect()->route('orders.confirmation', $order);
        }

        return view('checkout.payment', compact('order'));
    }

    public function pay(Request $request, Order $order)
    {
        $this->authorizeOrder($request, $order);

        if ($order->isPaid() || $order->payment_method !== PaymentMethod::Card) {
            return redirect()->route('orders.confirmation', $order);
        }

        if ($request->input('outcome') === 'success') {
            $order->update(['payment_status' => 'paid', 'paid_at' => now()]);

            return redirect()->route('orders.confirmation', $order)
                ->with('success', 'Payment successful (simulated).');
        }

        return redirect()->route('checkout.payment', $order)
            ->with('error', 'Payment was declined (simulated). You can try again.');
    }

    // ---- helpers -----------------------------------------------------------

    /** @return array{0: \Illuminate\Support\Collection, 1: array} */
    private function currentPricing(Request $request, bool $withCoupon = true): array
    {
        $items    = $this->cart->items();
        $isMember = $request->user() !== null;
        $coupon   = null;

        if ($withCoupon && ($code = session(self::COUPON_SESSION))) {
            $coupon = Coupon::findByCode($code);
            $base   = $this->pricing->calculate($items, $isMember);

            // A coupon that became invalid (expired, cart changed) is silently dropped.
            if (! $coupon || $coupon->errorFor($base['subtotal'])) {
                session()->forget(self::COUPON_SESSION);
                $coupon = null;
            }
        }

        return [$items, $this->pricing->calculate($items, $isMember, $coupon)];
    }

    private function formatTotals(array $t): array
    {
        return [
            'guest_subtotal'  => Money::format($t['guest_subtotal']),
            'member_discount' => Money::format($t['member_discount']),
            'coupon_code'     => $t['coupon_code'],
            'coupon_discount' => Money::format($t['coupon_discount']),
            'has_coupon'      => $t['coupon_discount'] > 0,
            'delivery_fee'    => Money::format($t['delivery_fee']),
            'total'           => Money::format($t['total']),
        ];
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->isAccessibleBy($request->user()), 403);
    }

    private function cartUrl(): string
    {
        return \Illuminate\Support\Facades\Route::has('cart.index') ? route('cart.index') : url('/cart');
    }
}

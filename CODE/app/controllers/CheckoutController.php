<?php

class CheckoutController extends Controller
{
    const COUPON_SESSION = 'checkout_coupon';

    private $pricing;
    private $checkout;

    public function __construct()
    {
        $this->pricing  = new PricingService();
        $this->checkout = new CheckoutService($this->pricing);
    }

    /** GET checkout: delivery form + order summary. */
    public function index(): void
    {
        if (Cart::isEmpty()) {
            $this->flash('error', 'Your cart is empty.');
            $this->redirectUrl(link_to('cart'));
        }

        [$items, $totals] = $this->currentPricing();
        $user = $this->user();

        $defaults = [
            'name'  => $user['name'] ?? '',
            'email' => $user['email'] ?? '',
            'phone' => $user['phone'] ?? '',
            'address' => $user['address'] ?? '',
            'city'  => $user['city'] ?? '',
        ];

        $this->view('checkout/index', [
            'totals'   => $totals,
            'defaults' => $defaults,
            'isMember' => $user !== null,
            'methods'  => PaymentMethod::all(),
        ], 'Checkout');
    }

    /** POST checkout/store: validate, create the order, move on to payment or confirmation. */
    public function store(): void
    {
        $this->verifyCsrf();

        [$clean, $errors] = CheckoutValidator::validate($_POST);
        if ($errors) {
            $this->backWithErrors('checkout', $errors, $clean);
        }

        try {
            $order = $this->checkout->placeOrder($clean, $this->user(), $_SESSION[self::COUPON_SESSION] ?? null);
        } catch (CheckoutException $e) {
            $this->backWithErrors('checkout', ['checkout' => $e->getMessage()], $clean);
        }

        Cart::clear();
        unset($_SESSION[self::COUPON_SESSION]);

        if ($this->user() === null) {
            OrderModel::rememberGuestOrder((int) $order['id']);
        }

        if ($order['payment_method'] === PaymentMethod::CARD) {
            $this->redirect('checkout/payment', ['number' => $order['order_number']]);
        }
        $this->redirect('orders/confirmation', ['number' => $order['order_number']]);
    }

    /** POST checkout/coupon (AJAX, JSON): {"action":"apply"|"remove","code":"SAVE10"}. */
    public function coupon(): void
    {
        $this->verifyCsrf();

        $items = Cart::items();
        if (!$items) {
            $this->json(['ok' => false, 'message' => 'Your cart is empty.'], 422);
        }

        $body     = $this->jsonBody();
        $isMember = $this->user() !== null;

        if (($body['action'] ?? 'apply') === 'remove') {
            unset($_SESSION[self::COUPON_SESSION]);
            $totals = $this->pricing->calculate($items, $isMember);
            $this->json(['ok' => true, 'message' => 'Coupon removed.', 'totals' => $this->pricing->formatted($totals)]);
        }

        $code = strtoupper(trim((string) ($body['code'] ?? '')));
        if ($code === '' || strlen($code) > 50) {
            $this->json(['ok' => false, 'message' => 'Enter a coupon code first.'], 422);
        }

        $coupon = Coupon::findByCode($code);
        $base   = $this->pricing->calculate($items, $isMember);
        $error  = $coupon ? $coupon->errorFor($base['subtotal']) : 'Coupon code not found.';
        if ($error) {
            $this->json(['ok' => false, 'message' => $error], 422);
        }

        $_SESSION[self::COUPON_SESSION] = $coupon->code;
        $totals = $this->pricing->calculate($items, $isMember, $coupon);
        $this->json(['ok' => true, 'message' => 'Coupon ' . $coupon->code . ' applied.', 'totals' => $this->pricing->formatted($totals)]);
    }

    // ---- simulated payment ---------------------------------------------------

    /** GET checkout/payment?number=... */
    public function payment(): void
    {
        $order = $this->ownedOrderFromQuery();

        if ($order['payment_status'] === 'paid' || $order['payment_method'] !== PaymentMethod::CARD) {
            $this->redirect('orders/confirmation', ['number' => $order['order_number']]);
        }
        $this->view('checkout/payment', ['order' => $order], 'Payment');
    }

    /** POST checkout/pay: pretends to talk to a payment gateway. */
    public function pay(): void
    {
        $this->verifyCsrf();
        $order = $this->ownedOrderFromQuery();
        $params = ['number' => $order['order_number']];

        if ($order['payment_status'] === 'paid' || $order['payment_method'] !== PaymentMethod::CARD) {
            $this->redirect('orders/confirmation', $params);
        }

        if (($_POST['outcome'] ?? '') === 'success') {
            OrderModel::markPaid((int) $order['id']);
            $this->flash('success', 'Payment successful (simulated).');
            $this->redirect('orders/confirmation', $params);
        }

        $this->flash('error', 'Payment was declined (simulated). You can try again.');
        $this->redirect('checkout/payment', $params);
    }

    // ---- helpers -------------------------------------------------------------

    /** Cart items + totals, dropping a coupon that stopped being valid (expired, cart changed...). */
    private function currentPricing(): array
    {
        $items    = Cart::items();
        $isMember = $this->user() !== null;
        $coupon   = null;

        if (!empty($_SESSION[self::COUPON_SESSION])) {
            $coupon = Coupon::findByCode($_SESSION[self::COUPON_SESSION]);
            $base   = $this->pricing->calculate($items, $isMember);
            if (!$coupon || $coupon->errorFor($base['subtotal'])) {
                unset($_SESSION[self::COUPON_SESSION]);
                $coupon = null;
            }
        }
        return [$items, $this->pricing->calculate($items, $isMember, $coupon)];
    }

    private function ownedOrderFromQuery(): array
    {
        $order = OrderModel::findByNumber((string) ($_GET['number'] ?? ''));
        if ($order === null) {
            $this->abort(404, 'Order not found.');
        }
        if (!OrderModel::canAccess($order, $this->user())) {
            $this->abort(403, 'You cannot access this order.');
        }
        return $order;
    }
}

<?php

class OrderController extends Controller
{
    /** GET orders: the logged-in member's order history. */
    public function index(): void
    {
        $user = $this->user();
        if ($user === null) {
            $this->flash('error', 'Please log in to see your orders.');
            $this->redirectUrl(link_to('login'));
        }

        $perPage = (int) Config::get('shop.orders_per_page', 10);
        $page    = max(1, (int) ($_GET['page'] ?? 1));
        $total   = OrderModel::countForUser((int) $user['id']);

        $this->view('orders/index', [
            'orders'     => OrderModel::forUser((int) $user['id'], $perPage, ($page - 1) * $perPage),
            'page'       => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ], 'My orders');
    }

    /** GET orders/show?number=... and GET orders/confirmation?number=... (same page, different banner). */
    public function show(): void
    {
        $this->display(false);
    }

    public function confirmation(): void
    {
        $this->display(true);
    }

    /** GET orders/lookup: form for guests. */
    public function lookupForm(): void
    {
        $this->view('orders/lookup', [], 'Find my order');
    }

    /** POST orders/lookup: guest finds an order by order number + email. */
    public function lookup(): void
    {
        $this->verifyCsrf();

        $number = trim((string) ($_POST['order_number'] ?? ''));
        $email  = trim((string) ($_POST['email'] ?? ''));
        $order  = ($number !== '' && $email !== '') ? OrderModel::findByNumberAndEmail($number, $email) : null;

        if ($order === null) {
            // Same message whether the number or the email is wrong: do not reveal which one matched.
            $this->backWithErrors('orders/lookup', ['order_number' => 'No order matches that number and email.'],
                ['order_number' => $number, 'email' => $email]);
        }

        OrderModel::rememberGuestOrder((int) $order['id']);
        $this->redirect('orders/show', ['number' => $order['order_number']]);
    }

    private function display(bool $justPlaced): void
    {
        $order = OrderModel::findByNumber((string) ($_GET['number'] ?? ''));
        if ($order === null) {
            $this->abort(404, 'Order not found.');
        }
        if (!OrderModel::canAccess($order, $this->user())) {
            $this->abort(403, 'You cannot access this order.');
        }

        $this->view('orders/show', [
            'order'      => $order,
            'items'      => OrderModel::items((int) $order['id']),
            'justPlaced' => $justPlaced,
        ], 'Order ' . $order['order_number']);
    }
}

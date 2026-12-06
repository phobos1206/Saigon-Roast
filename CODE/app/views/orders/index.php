<?php /** @var array $orders  @var int $page  @var int $totalPages */ ?>
<h1>My orders</h1>

<?php if (!$orders): ?>
    <p class="alert alert-info">You have not placed any orders yet.</p>
<?php else: ?>
    <table class="summary">
        <caption class="sr-only">Your orders, newest first</caption>
        <thead>
            <tr><th scope="col">Order</th><th scope="col">Date</th><th scope="col">Status</th><th scope="col">Payment</th><th scope="col" class="num">Total</th><th scope="col"><span class="sr-only">Details</span></th></tr>
        </thead>
        <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td><strong><?= e($order['order_number']) ?></strong></td>
                    <td><?= e(date('d/m/Y', strtotime($order['created_at']))) ?></td>
                    <td><span class="<?= e(OrderStatus::badge($order['status'])) ?>"><?= e(OrderStatus::label($order['status'])) ?></span></td>
                    <td><?= $order['payment_status'] === 'paid' ? 'Paid' : 'Unpaid' ?></td>
                    <td class="num"><?= e(money($order['total'])) ?></td>
                    <td><a href="<?= e(url('orders/show', ['number' => $order['order_number']])) ?>">Details</a></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($totalPages > 1): ?>
        <nav class="pager" aria-label="Order pages">
            <?php if ($page > 1): ?><a href="<?= e(url('orders', ['page' => $page - 1])) ?>">← Newer</a><?php endif; ?>
            <span>Page <?= e($page) ?> of <?= e($totalPages) ?></span>
            <?php if ($page < $totalPages): ?><a href="<?= e(url('orders', ['page' => $page + 1])) ?>">Older →</a><?php endif; ?>
        </nav>
    <?php endif; ?>
<?php endif; ?>

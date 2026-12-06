<?php /** @var array $order  @var array $items  @var bool $justPlaced  @var array|null $user */ ?>
<?php if ($justPlaced): ?>
    <section class="alert alert-success">
        <h1>Thank you, <?= e($order['customer_name']) ?>! Your order has been placed.</h1>
        <p>Order number: <strong><?= e($order['order_number']) ?></strong></p>
        <?php if ($user === null): ?>
            <p>Keep your order number and email: you can look the order up later with
                <a href="<?= e(url('orders/lookup')) ?>">Find my order</a>.</p>
        <?php endif; ?>
    </section>
<?php else: ?>
    <h1>Order <?= e($order['order_number']) ?></h1>
<?php endif; ?>

<div class="checkout-grid">
    <section aria-labelledby="items-title">
        <h2 id="items-title">Items</h2>
        <table class="summary">
            <caption class="sr-only">Products in order <?= e($order['order_number']) ?></caption>
            <thead>
                <tr><th scope="col">Product</th><th scope="col" class="num">Price</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Total</th></tr>
            </thead>
            <tbody>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <td><?= e($item['product_name']) ?></td>
                        <td class="num">
                            <?= e(money($item['unit_price'])) ?>
                            <?php if ((int) $item['unit_price'] < (int) $item['guest_price']): ?>
                                <br><del class="muted"><?= e(money($item['guest_price'])) ?></del>
                            <?php endif; ?>
                        </td>
                        <td class="num"><?= e($item['quantity']) ?></td>
                        <td class="num"><?= e(money($item['line_total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th scope="row" colspan="3">Guest price</th><td class="num"><?= e(money($order['guest_subtotal'])) ?></td></tr>
                <?php if ((int) $order['member_discount'] > 0): ?>
                    <tr class="discount"><th scope="row" colspan="3">Member discount</th><td class="num">− <?= e(money($order['member_discount'])) ?></td></tr>
                <?php endif; ?>
                <?php if ((int) $order['coupon_discount'] > 0): ?>
                    <tr class="discount"><th scope="row" colspan="3">Coupon <?= e($order['coupon_code']) ?></th><td class="num">− <?= e(money($order['coupon_discount'])) ?></td></tr>
                <?php endif; ?>
                <tr><th scope="row" colspan="3">Delivery fee</th><td class="num"><?= e(money($order['delivery_fee'])) ?></td></tr>
                <tr class="total"><th scope="row" colspan="3">Total</th><td class="num"><?= e(money($order['total'])) ?></td></tr>
            </tfoot>
        </table>
    </section>

    <aside aria-labelledby="info-title" class="card">
        <h2 id="info-title">Order information</h2>
        <dl>
            <dt>Status</dt>
            <dd><span class="<?= e(OrderStatus::badge($order['status'])) ?>"><?= e(OrderStatus::label($order['status'])) ?></span></dd>
            <dt>Payment</dt>
            <dd><?= e(PaymentMethod::label($order['payment_method'])) ?> – <strong><?= $order['payment_status'] === 'paid' ? 'Paid' : 'Unpaid' ?></strong>
                <?php if ($order['payment_status'] !== 'paid' && $order['payment_method'] === PaymentMethod::CARD): ?>
                    <br><a class="btn btn-small" href="<?= e(url('checkout/payment', ['number' => $order['order_number']])) ?>">Pay now</a>
                <?php endif; ?>
            </dd>
            <dt>Placed on</dt>
            <dd><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></dd>
            <dt>Delivery to</dt>
            <dd>
                <address>
                    <?= e($order['customer_name']) ?><br>
                    <?= e($order['shipping_address']) ?>, <?= e($order['shipping_city']) ?><br>
                    <?= e($order['customer_phone']) ?> · <?= e($order['customer_email']) ?>
                </address>
            </dd>
            <?php if (!empty($order['note'])): ?>
                <dt>Note</dt><dd><?= e($order['note']) ?></dd>
            <?php endif; ?>
        </dl>
        <?php if ($user !== null): ?>
            <p><a href="<?= e(url('orders')) ?>">← All my orders</a></p>
        <?php endif; ?>
    </aside>
</div>

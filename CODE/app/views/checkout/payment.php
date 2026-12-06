<?php /** @var array $order */ ?>
<h1>Pay for order <?= e($order['order_number']) ?></h1>

<section class="card narrow">
    <p class="muted">Amount due</p>
    <p class="big"><?= e(money($order['total'])) ?></p>

    <p class="alert alert-info">This is a simulated payment page. No card details are collected and no money is charged.</p>

    <form action="<?= e(url('checkout/pay', ['number' => $order['order_number']])) ?>" method="post" class="stack">
        <?= csrf_field() ?>
        <button type="submit" name="outcome" value="success" class="btn btn-primary">Simulate successful payment</button>
        <button type="submit" name="outcome" value="fail" class="btn btn-ghost">Simulate failed payment</button>
    </form>
</section>

<p><a href="<?= e(url('orders/confirmation', ['number' => $order['order_number']])) ?>">View order without paying now</a></p>

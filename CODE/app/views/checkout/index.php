<?php
/** @var array $totals  @var array $defaults  @var bool $isMember  @var array $methods  @var array $errors */
$scripts = ['js/checkout.js'];
$fields = [
    // name, label, input type, autocomplete, extra attributes
    ['name',    'Full name',       'text',  'name',           'maxlength="100"'],
    ['email',   'Email',           'email', 'email',          'maxlength="150"'],
    ['phone',   'Phone',           'tel',   'tel',            'pattern="(0|\+84)[0-9]{9,10}" title="e.g. 0901234567 or +84901234567"'],
    ['address', 'Street address',  'text',  'street-address', 'maxlength="255"'],
    ['city',    'City / Province', 'text',  'address-level2', 'maxlength="100"'],
];
?>
<h1>Checkout</h1>

<?php if (!empty($errors['checkout'])): ?>
    <p class="alert alert-error" role="alert"><?= e($errors['checkout']) ?></p>
<?php endif; ?>

<?php if (!$isMember): ?>
    <p class="alert alert-info">You are checking out as a guest.
        <a href="<?= e(link_to('login')) ?>">Log in</a> to get <?= e(Config::get('shop.member_discount_percent')) ?>% member pricing.</p>
<?php endif; ?>

<div class="checkout-grid">
    <section aria-labelledby="delivery-title">
        <h2 id="delivery-title">Your details</h2>

        <form id="checkout-form" action="<?= e(url('checkout/store')) ?>" method="post">
            <?= csrf_field() ?>

            <fieldset>
                <legend>Delivery details</legend>

                <?php foreach ($fields as [$name, $label, $type, $auto, $extra]): ?>
                    <div class="field">
                        <label for="<?= e($name) ?>"><?= e($label) ?></label>
                        <input type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>"
                               value="<?= e(old($name, $defaults[$name] ?? '')) ?>"
                               autocomplete="<?= e($auto) ?>" <?= $extra ?> required>
                        <?php if (field_error($name)): ?>
                            <p class="error"><?= e(field_error($name)) ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <div class="field">
                    <label for="note">Note <span class="muted">(optional)</span></label>
                    <textarea id="note" name="note" rows="2" maxlength="500"><?= e(old('note')) ?></textarea>
                    <?php if (field_error('note')): ?><p class="error"><?= e(field_error('note')) ?></p><?php endif; ?>
                </div>
            </fieldset>

            <fieldset>
                <legend>Payment method</legend>
                <?php foreach ($methods as $value => $label): ?>
                    <div class="radio">
                        <input type="radio" id="pm-<?= e($value) ?>" name="payment_method" value="<?= e($value) ?>"
                               <?= old('payment_method', 'cod') === $value ? 'checked' : '' ?>>
                        <label for="pm-<?= e($value) ?>"><?= e($label) ?></label>
                    </div>
                <?php endforeach; ?>
                <?php if (field_error('payment_method')): ?><p class="error"><?= e(field_error('payment_method')) ?></p><?php endif; ?>
                <p class="muted">No real payment is taken: the card option only simulates a result.</p>
            </fieldset>

            <button type="submit" class="btn btn-primary btn-block" id="place-order">Place order</button>
        </form>
    </section>

    <aside aria-labelledby="summary-title">
        <h2 id="summary-title">Order summary</h2>

        <table class="summary" id="summary-table">
            <caption class="sr-only">Items in your order and the amount to pay</caption>
            <thead>
                <tr><th scope="col">Product</th><th scope="col" class="num">Qty</th><th scope="col" class="num">Amount</th></tr>
            </thead>
            <tbody>
                <?php foreach ($totals['lines'] as $line): ?>
                    <tr>
                        <td><?= e($line['product_name']) ?></td>
                        <td class="num"><?= e($line['quantity']) ?></td>
                        <td class="num"><?= e(money($line['line_total'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr><th scope="row" colspan="2">Guest price</th><td class="num" id="sum-guest"><?= e(money($totals['guest_subtotal'])) ?></td></tr>
                <tr class="discount" <?= $totals['member_discount'] > 0 ? '' : 'hidden' ?>>
                    <th scope="row" colspan="2">Member discount (<?= e(Config::get('shop.member_discount_percent')) ?>%)</th>
                    <td class="num">− <?= e(money($totals['member_discount'])) ?></td>
                </tr>
                <tr class="discount" id="row-coupon" <?= $totals['coupon_discount'] > 0 ? '' : 'hidden' ?>>
                    <th scope="row" colspan="2">Coupon <span id="sum-coupon-code"><?= e($totals['coupon_code']) ?></span></th>
                    <td class="num">− <span id="sum-coupon"><?= e(money($totals['coupon_discount'])) ?></span></td>
                </tr>
                <tr><th scope="row" colspan="2">Delivery fee</th><td class="num" id="sum-delivery"><?= e(money($totals['delivery_fee'])) ?></td></tr>
                <tr class="total"><th scope="row" colspan="2">Total</th><td class="num" id="sum-total"><?= e(money($totals['total'])) ?></td></tr>
            </tfoot>
        </table>

        <section id="coupon-box" class="coupon" aria-labelledby="coupon-title" data-endpoint="<?= e(url('checkout/coupon')) ?>">
            <h3 id="coupon-title">Coupon code</h3>
            <div class="coupon-row">
                <input type="text" id="coupon-code" placeholder="Enter code" maxlength="50"
                       value="<?= e($totals['coupon_code']) ?>" aria-label="Coupon code">
                <button type="button" class="btn" data-action="apply">Apply</button>
                <button type="button" class="btn btn-ghost" data-action="remove" <?= $totals['coupon_code'] ? '' : 'hidden' ?>>Remove</button>
            </div>
            <p id="coupon-msg" role="status"></p>
        </section>
    </aside>
</div>

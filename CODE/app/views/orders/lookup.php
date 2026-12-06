<h1>Find my order</h1>
<p class="muted">Enter the order number from your confirmation and the email used at checkout.</p>

<form action="<?= e(url('orders/lookup')) ?>" method="post" class="card narrow">
    <?= csrf_field() ?>
    <div class="field">
        <label for="order_number">Order number</label>
        <input type="text" id="order_number" name="order_number" placeholder="SR-261205-ABC12"
               value="<?= e(old('order_number')) ?>" required>
        <?php if (field_error('order_number')): ?><p class="error"><?= e(field_error('order_number')) ?></p><?php endif; ?>
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= e(old('email')) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Find order</button>
</form>

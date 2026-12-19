<?php $__env->startSection('title', 'Your cart'); ?>

<?php $__env->startSection('content'); ?>
<?php $money = fn ($v) => \App\Support\Money::format($v); ?>
<div class="container py-4">
    <h2 class="mb-4">Your Shopping Cart</h2>
    <div id="cart-message"></div>

    <div id="cart-empty" <?php if($items->isNotEmpty()): ?> hidden <?php endif; ?>>
        <p>Your shopping cart is empty.</p>
        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-dark">Browse Products</a>
    </div>

    <div id="cart-content" class="row g-4" <?php if($items->isEmpty()): ?> hidden <?php endif; ?>>
        <div class="col-lg-8">
            <div class="card shadow-sm">
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Product</th><th>Price</th><th style="width:110px">Quantity</th><th class="text-end">Subtotal</th><th></th></tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $p = $item['product']; ?>
                                <tr id="cart-row-<?php echo e($p->id); ?>">
                                    <td><a class="text-decoration-none text-dark" href="<?php echo e(route('products.show', $p->id)); ?>"><?php echo e($p->name); ?></a></td>
                                    <td>
                                        <?php if($isMember): ?>
                                            <?php echo e($money($p->member_price)); ?>

                                            <div class="small text-muted text-decoration-line-through"><?php echo e($money($p->price)); ?></div>
                                        <?php else: ?>
                                            <?php echo e($money($p->price)); ?>

                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <input type="number" class="form-control form-control-sm cart-quantity" min="1" max="<?php echo e($p->stock); ?>"
                                               value="<?php echo e($item['quantity']); ?>" data-id="<?php echo e($p->id); ?>" data-prev="<?php echo e($item['quantity']); ?>">
                                    </td>
                                    <td class="text-end" id="line-<?php echo e($p->id); ?>"><?php echo e($money($p->{$isMember ? 'member_price' : 'price'} * $item['quantity'])); ?></td>
                                    <td class="text-end"><button class="btn btn-outline-danger btn-sm remove-item" data-id="<?php echo e($p->id); ?>">Remove</button></td>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-dark mt-3">← Continue shopping</a>
        </div>

        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header fw-semibold">Summary</div>
                <div class="card-body">
                    <dl class="row small mb-3">
                        <dt class="col-7 fw-normal">Guest price</dt>
                        <dd class="col-5 text-end" id="sum-guest"><?php echo e($money($totals['guest_subtotal'])); ?></dd>

                        <dt class="col-7 fw-normal text-success" id="row-member-label" <?php if(! $totals['member_discount']): ?> hidden <?php endif; ?>>Member discount (<?php echo e(config('shop.member_discount_percent')); ?>%)</dt>
                        <dd class="col-5 text-end text-success" id="row-member-value" <?php if(! $totals['member_discount']): ?> hidden <?php endif; ?>>− <span id="sum-member"><?php echo e($money($totals['member_discount'])); ?></span></dd>

                        <dt class="col-7 fw-normal">Delivery fee</dt>
                        <dd class="col-5 text-end" id="sum-delivery"><?php echo e($money($totals['delivery_fee'])); ?></dd>

                        <dt class="col-7 fs-5 border-top pt-2">Total</dt>
                        <dd class="col-5 fs-5 fw-bold text-end border-top pt-2" id="sum-total"><?php echo e($money($totals['total'])); ?></dd>
                    </dl>
                    <p class="small text-muted">Coupon codes can be applied at checkout.</p>
                    <div class="d-grid">
                        <a href="<?php echo e(route('checkout.index')); ?>" class="btn btn-sr btn-lg">Proceed to checkout</a>
                    </div>
                    <?php if(auth()->guard()->guest()): ?>
                        <p class="small mt-3 mb-0">No account needed. <a href="<?php echo e(route('register')); ?>">Join</a> or <a href="<?php echo e(route('login')); ?>">log in</a> to get <?php echo e(config('shop.member_discount_percent')); ?>% off.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    const csrf = document.querySelector('meta[name=csrf-token]').content;
    const $ = (id) => document.getElementById(id);

    function message(text, isError) {
        const box = $('cart-message');
        box.innerHTML = '<div class="alert py-2 ' + (isError ? 'alert-danger' : 'alert-success') + '"></div>';
        box.firstChild.textContent = text;
    }

    function render(data) {
        $('cart-count').textContent = data.cart_count;
        if (data.is_empty) {
            $('cart-content').hidden = true;
            $('cart-empty').hidden = false;
            return;
        }
        Object.entries(data.line_totals).forEach(([id, text]) => { const el = $('line-' + id); if (el) el.textContent = text; });
        const t = data.totals;
        $('sum-guest').textContent = t.guest_subtotal;
        $('sum-member').textContent = t.member_discount;
        $('row-member-label').hidden = $('row-member-value').hidden = !t.has_member_discount;
        $('sum-delivery').textContent = t.delivery_fee;
        $('sum-total').textContent = t.total;
    }

    async function call(url, method, body) {
        const response = await fetch(url, {
            method,
            headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json'},
            body: body ? JSON.stringify(body) : undefined
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Request failed.'));
        return data;
    }

    document.querySelectorAll('.cart-quantity').forEach((input) => {
        input.addEventListener('change', async function () {
            try {
                const data = await call('/cart/update/' + this.dataset.id, 'PATCH', {quantity: this.value});
                this.dataset.prev = this.value;
                message(data.message, false);
                render(data);
            } catch (err) {
                this.value = this.dataset.prev;   // roll back to the last valid quantity
                message(err.message, true);
            }
        });
    });

    document.querySelectorAll('.remove-item').forEach((button) => {
        button.addEventListener('click', async function () {
            if (!confirm('Remove this product from your cart?')) return;
            try {
                const data = await call('/cart/remove/' + this.dataset.id, 'DELETE');
                $('cart-row-' + this.dataset.id).remove();
                message(data.message, false);
                render(data);
            } catch (err) {
                message(err.message, true);
            }
        });
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/cart/index.blade.php ENDPATH**/ ?>
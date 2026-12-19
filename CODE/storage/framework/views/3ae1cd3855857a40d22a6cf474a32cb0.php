<?php $__env->startSection('title', $product->name); ?>

<?php $__env->startSection('content'); ?>
<?php $money = fn ($v) => \App\Support\Money::format($v); ?>
<div class="container py-4">
    <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary btn-sm mb-4">← Back to products</a>

    <div class="row g-4">
        <div class="col-md-5">
            <div class="product-thumb rounded" style="height: 320px; font-size: 6rem;">☕</div>
        </div>

        <div class="col-md-7">
            <?php if($product->category): ?>
                <div class="small text-muted mb-1"><?php echo e($product->category->name); ?></div>
            <?php endif; ?>
            <h2><?php echo e($product->name); ?></h2>

            <div class="my-3">
                <?php if(auth()->guard()->check()): ?>
                    <span class="h4 text-danger"><?php echo e($money($product->member_price)); ?></span>
                    <span class="text-muted text-decoration-line-through ms-2"><?php echo e($money($product->price)); ?></span>
                    <span class="badge bg-success ms-1">Member price</span>
                <?php else: ?>
                    <span class="h4 text-danger"><?php echo e($money($product->price)); ?></span>
                    <div class="small text-success">Log in as a member to pay <?php echo e($money($product->member_price)); ?>.</div>
                <?php endif; ?>
            </div>

            <dl class="row small mb-3">
                <?php if($product->roast_level): ?><dt class="col-4 col-md-3">Roast level</dt><dd class="col-8 col-md-9"><?php echo e($product->roast_level); ?></dd><?php endif; ?>
                <?php if($product->origin): ?><dt class="col-4 col-md-3">Origin</dt><dd class="col-8 col-md-9"><?php echo e($product->origin); ?></dd><?php endif; ?>
                <?php if($product->tasting_notes): ?><dt class="col-4 col-md-3">Tasting notes</dt><dd class="col-8 col-md-9"><?php echo e($product->tasting_notes); ?></dd><?php endif; ?>
                <?php if($product->weight_grams): ?><dt class="col-4 col-md-3">Weight</dt><dd class="col-8 col-md-9"><?php echo e($product->weight_grams); ?> g</dd><?php endif; ?>
                <dt class="col-4 col-md-3">Availability</dt>
                <dd class="col-8 col-md-9">
                    <?php if($product->stock > 0): ?>
                        <span class="text-success">In stock (<?php echo e($product->stock); ?> left)</span>
                    <?php else: ?>
                        <span class="text-danger">Out of stock</span>
                    <?php endif; ?>
                </dd>
            </dl>

            <?php if($product->description): ?>
                <p><?php echo e($product->description); ?></p>
            <?php endif; ?>

            <div id="add-message"></div>

            <form id="add-form" action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" class="row g-2 align-items-end" style="max-width: 360px;">
                <?php echo csrf_field(); ?>
                <div class="col-5">
                    <label for="quantity" class="form-label small mb-1">Quantity</label>
                    <input type="number" name="quantity" id="quantity" class="form-control" value="1" min="1" max="<?php echo e(max(1, $product->stock)); ?>" required>
                </div>
                <div class="col-7 d-grid">
                    <button type="submit" class="btn btn-sr" <?php if($product->stock <= 0): echo 'disabled'; endif; ?>>Add to cart</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.getElementById('add-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    const box = document.getElementById('add-message');
    const button = this.querySelector('button[type=submit]');
    button.disabled = true;
    try {
        const response = await fetch(this.action, {
            method: 'POST',
            headers: {'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content, 'Accept': 'application/json'},
            body: new FormData(this)
        });
        const data = await response.json();
        if (!response.ok) throw new Error(data.message || (data.errors ? Object.values(data.errors)[0][0] : 'Could not add to cart.'));
        document.getElementById('cart-count').textContent = data.cart_count;
        box.innerHTML = '<div class="alert alert-success py-2">' + data.message + ' <a href="<?php echo e(route('cart.index')); ?>">View cart</a></div>';
    } catch (err) {
        box.innerHTML = '<div class="alert alert-danger py-2"></div>';
        box.firstChild.textContent = err.message;
    } finally {
        button.disabled = false;
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/products/show.blade.php ENDPATH**/ ?>
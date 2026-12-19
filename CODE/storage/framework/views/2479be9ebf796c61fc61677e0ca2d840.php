
<?php $money = fn ($v) => \App\Support\Money::format($v); ?>
<div class="card h-100 shadow-sm product-card">
    <div class="product-thumb rounded-top">☕</div>
    <div class="card-body d-flex flex-column">
        <h5 class="card-title mb-1"><?php echo e($product->name); ?></h5>
        <div class="small text-muted mb-2">
            <?php if($product->roast_level): ?><span class="badge text-bg-light border"><?php echo e($product->roast_level); ?> roast</span><?php endif; ?>
            <?php if($product->weight_grams): ?><span class="badge text-bg-light border"><?php echo e($product->weight_grams); ?> g</span><?php endif; ?>
            <?php if($product->origin): ?><span class="badge text-bg-light border"><?php echo e($product->origin); ?></span><?php endif; ?>
        </div>
        <?php if($product->tasting_notes): ?>
            <p class="card-text small text-muted fst-italic mb-2"><?php echo e($product->tasting_notes); ?></p>
        <?php endif; ?>

        <div class="mt-auto">
            <?php if(auth()->guard()->check()): ?>
                <div>
                    <span class="fw-bold"><?php echo e($money($product->member_price)); ?></span>
                    <small class="text-muted text-decoration-line-through ms-1"><?php echo e($money($product->price)); ?></small>
                    <span class="badge bg-success ms-1">Member price</span>
                </div>
            <?php else: ?>
                <div class="fw-bold"><?php echo e($money($product->price)); ?></div>
                <div class="small text-success">Member price: <?php echo e($money($product->member_price)); ?></div>
            <?php endif; ?>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <?php if($product->stock > 0): ?>
                    <span class="small text-success">In stock</span>
                <?php else: ?>
                    <span class="small text-danger">Out of stock</span>
                <?php endif; ?>
                <a href="<?php echo e(route('products.show', $product->id)); ?>" class="btn btn-dark btn-sm">View details</a>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/products/_card.blade.php ENDPATH**/ ?>
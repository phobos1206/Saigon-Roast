<?php $__env->startSection('title', 'Specialty Vietnamese Coffee'); ?>

<?php $__env->startSection('content'); ?>
<section class="py-5" style="background: linear-gradient(135deg, #4A2C2A, #7a4b3a); color: #fff;">
    <div class="container py-4">
        <h1 class="display-5 fw-bold">Fresh Vietnamese coffee, roasted for you.</h1>
        <p class="lead mb-4">Robusta, arabica and blends from Vietnam's highlands, plus phin filters and brewing gear.
            Order as a guest in minutes, or join and save <?php echo e(config('shop.member_discount_percent')); ?>% on every order.</p>
        <a href="<?php echo e(route('products.index')); ?>" class="btn btn-sr btn-lg me-2">Shop coffee</a>
        <?php if(auth()->guard()->guest()): ?>
            <a href="<?php echo e(route('register')); ?>" class="btn btn-outline-light btn-lg">Become a member</a>
        <?php endif; ?>
    </div>
</section>

<div class="container py-5">
    <?php if($categories->isNotEmpty()): ?>
        <div class="mb-4">
            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="btn btn-outline-dark btn-sm me-1 mb-1" href="<?php echo e(route('products.index', ['category' => $category->id])); ?>"><?php echo e($category->name); ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <h2 class="h4 mb-3">New &amp; in stock</h2>
    <div class="row g-4">
        <?php $__empty_1 = true; $__currentLoopData = $featured; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="col-12 col-sm-6 col-lg-4">
                <?php echo $__env->make('products._card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p class="text-muted">No products yet.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/home.blade.php ENDPATH**/ ?>
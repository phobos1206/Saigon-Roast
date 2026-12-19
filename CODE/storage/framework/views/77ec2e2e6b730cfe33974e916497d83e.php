<?php $__env->startSection('title', 'Shop'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-4">
    <h2 class="mb-4">Our Coffee Products</h2>

    <form action="<?php echo e(route('products.index')); ?>" method="GET" class="card card-body shadow-sm mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small mb-1" for="search">Search</label>
                <input id="search" type="text" name="search" class="form-control" placeholder="Search coffee..." value="<?php echo e(request('search')); ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="category">Category</label>
                <select id="category" name="category" class="form-select">
                    <option value="">All</option>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($category->id); ?>" <?php if((string) request('category') === (string) $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="roast">Roast level</label>
                <select id="roast" name="roast" class="form-select">
                    <option value="">Any</option>
                    <?php $__currentLoopData = $roasts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $roast): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($roast); ?>" <?php if(request('roast') === $roast): echo 'selected'; endif; ?>><?php echo e($roast); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label small mb-1" for="sort">Sort by</label>
                <select id="sort" name="sort" class="form-select">
                    <?php $__currentLoopData = $sorts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php if(request('sort', 'newest') === $value): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="col-6 col-md-2 d-grid d-md-flex gap-2">
                <button class="btn btn-dark flex-fill" type="submit">Apply</button>
                <a href="<?php echo e(route('products.index')); ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </div>
    </form>

    <?php if($products->count()): ?>
        <div class="row g-4">
            <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-12 col-sm-6 col-lg-4">
                    <?php echo $__env->make('products._card', ['product' => $product], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-4">
            <?php echo e($products->links('pagination::bootstrap-5')); ?>

        </div>
    <?php else: ?>
        <div class="alert alert-light border">No products match your filters.</div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/products/index.blade.php ENDPATH**/ ?>
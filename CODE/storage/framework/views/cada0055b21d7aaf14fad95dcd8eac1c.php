<?php $__env->startSection('title', 'Sửa sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4 fw-bold">Sửa sản phẩm</h2>
<?php echo $__env->make('admin.products._form', ['action' => route('admin.products.update', $product), 'method' => 'PUT'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4 fw-bold">Tổng quan cửa hàng</h2>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng doanh thu</small>
            <h4 class="fw-bold mt-1 text-success"><?php echo e(number_format($totalRevenue)); ?> đ</h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng đơn hàng</small>
            <h4 class="fw-bold mt-1"><?php echo e($totalOrders); ?></h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Đơn chờ xử lý</small>
            <h4 class="fw-bold mt-1 text-warning"><?php echo e($pendingOrders); ?></h4>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card p-3">
            <small class="text-muted">Tổng sản phẩm</small>
            <h4 class="fw-bold mt-1"><?php echo e($totalProducts); ?></h4>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-3">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Đơn hàng gần đây</h5>
                <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td class="fw-semibold">#<?php echo e($order->order_number); ?></td>
                                <td><?php echo e($order->customer_name); ?></td>
                                <td><?php echo e(number_format($order->total)); ?> đ</td>
                                <td>
                                    <span class="badge <?php echo e($order->status->badgeClass()); ?>">
                                        <?php echo e($order->status->label()); ?>

                                    </span>
                                </td>
                                <td>
                                    <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-coffee">Chi tiết</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr><td colspan="5" class="text-center text-muted">Chưa có đơn hàng nào.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3">
            <h5 class="mb-3 fw-bold">Sắp hết hàng (≤ 5)</h5>
            <ul class="list-group list-group-flush">
                <?php $__empty_1 = true; $__currentLoopData = $lowStockProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                        <span><?php echo e($product->name); ?></span>
                        <span class="badge bg-danger rounded-pill">Còn <?php echo e($product->stock); ?></span>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <li class="list-group-item px-0 text-muted">Tồn kho ổn định.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>


<?php $__env->startSection('title', 'Quản lý đơn hàng'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4 fw-bold">Quản lý đơn hàng</h2>

<form method="GET" action="<?php echo e(route('admin.orders.index')); ?>" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>"
                   class="form-control" placeholder="Tìm mã đơn, tên hoặc email khách...">
        </div>
        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">-- Tất cả trạng thái --</option>
                <?php $__currentLoopData = \App\Enums\OrderStatus::cases(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $statusCase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($statusCase->value); ?>"
                        <?php echo e(request('status') === $statusCase->value ? 'selected' : ''); ?>>
                        <?php echo e($statusCase->label()); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Lọc</button>
            <a href="<?php echo e(route('admin.orders.index')); ?>" class="btn btn-outline-secondary">Xóa lọc</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Mã đơn</th>
                    <th>Khách hàng</th>
                    <th>Loại</th>
                    <th>Ngày đặt</th>
                    <th>Tổng tiền</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td class="fw-semibold">#<?php echo e($order->order_number); ?></td>
                        <td>
                            <?php echo e($order->customer_name); ?><br>
                            <small class="text-muted"><?php echo e($order->customer_email); ?></small>
                        </td>
                        <td>
                            <span class="badge <?php echo e($order->user_id ? 'bg-info text-dark' : 'bg-light text-dark border'); ?>">
                                <?php echo e($order->user_id ? 'Member' : 'Guest'); ?>

                            </span>
                        </td>
                        <td><?php echo e($order->created_at->format('d/m/Y H:i')); ?></td>
                        <td class="fw-semibold"><?php echo e(number_format($order->total)); ?> đ</td>
                        <td>
                            <span class="badge <?php echo e($order->status->badgeClass()); ?>">
                                <?php echo e($order->status->label()); ?>

                            </span>
                        </td>
                        <td>
                            <a href="<?php echo e(route('admin.orders.show', $order)); ?>" class="btn btn-sm btn-coffee">Xem / Cập nhật</a>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Không tìm thấy đơn hàng phù hợp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?php echo e($orders->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>
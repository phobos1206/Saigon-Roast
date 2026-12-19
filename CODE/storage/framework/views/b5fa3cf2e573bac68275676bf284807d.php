

<?php $__env->startSection('title', 'Báo cáo doanh thu'); ?>

<?php $__env->startSection('content'); ?>
<h2 class="mb-4 fw-bold">Báo cáo doanh thu</h2>

<form method="GET" action="<?php echo e(route('admin.reports.index')); ?>" class="card p-3 mb-4">
    <div class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small">Từ ngày</label>
            <input type="date" name="from_date" value="<?php echo e($fromDate); ?>" class="form-control">
        </div>
        <div class="col-md-4">
            <label class="form-label small">Đến ngày</label>
            <input type="date" name="to_date" value="<?php echo e($toDate); ?>" class="form-control">
        </div>
        <div class="col-md-4 d-flex gap-2">
            <button type="submit" class="btn btn-coffee flex-grow-1">Xem báo cáo</button>
            <a href="<?php echo e(route('admin.reports.exportCsv', ['from_date' => $fromDate, 'to_date' => $toDate])); ?>"
               class="btn btn-outline-success">Xuất CSV</a>
        </div>
    </div>
</form>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Doanh thu (trừ đơn hủy)</small>
            <h4 class="fw-bold text-success mt-1"><?php echo e(number_format($totalRevenue)); ?> đ</h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Tổng đơn hàng</small>
            <h4 class="fw-bold mt-1"><?php echo e($totalOrders); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Đơn hoàn thành</small>
            <h4 class="fw-bold text-primary mt-1"><?php echo e($completedOrders); ?></h4>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3">
            <small class="text-muted">Đơn đã hủy</small>
            <h4 class="fw-bold text-danger mt-1"><?php echo e($cancelledOrders); ?></h4>
        </div>
    </div>
</div>

<div class="card p-3">
    <h5 class="fw-bold mb-3">Doanh thu theo ngày</h5>
    <table class="table table-hover mb-0">
        <thead>
            <tr>
                <th>Ngày</th>
                <th>Số đơn hàng</th>
                <th class="text-end">Doanh thu</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $dailySales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e(\Carbon\Carbon::parse($row->date)->format('d/m/Y')); ?></td>
                    <td><?php echo e($row->order_count); ?></td>
                    <td class="text-end fw-semibold"><?php echo e(number_format($row->revenue)); ?> đ</td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="3" class="text-center text-muted py-3">Không có dữ liệu trong khoảng thời gian này.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/admin/reports/index.blade.php ENDPATH**/ ?>
<?php $__env->startSection('title', 'Quản lý sản phẩm'); ?>

<?php $__env->startSection('content'); ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold mb-0">Sản phẩm</h2>
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-coffee">+ Thêm sản phẩm</a>
</div>

<form method="GET" action="<?php echo e(route('admin.products.index')); ?>" class="card p-3 mb-4">
    <div class="row g-2">
        <div class="col-md-4">
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" class="form-control" placeholder="Tìm theo tên sản phẩm...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select">
                <option value="">-- Tất cả danh mục --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php if((string) request('category') === (string) $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Mọi trạng thái</option>
                <option value="active" <?php if(request('status') === 'active'): echo 'selected'; endif; ?>>Đang bán</option>
                <option value="inactive" <?php if(request('status') === 'inactive'): echo 'selected'; endif; ?>>Ẩn</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2 align-items-center">
            <div class="form-check me-auto">
                <input class="form-check-input" type="checkbox" name="stock" value="low" id="low" <?php if(request('stock') === 'low'): echo 'checked'; endif; ?>>
                <label class="form-check-label" for="low">Sắp hết (≤ 5)</label>
            </div>
            <button type="submit" class="btn btn-coffee">Lọc</button>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="btn btn-outline-secondary">Xóa</a>
        </div>
    </div>
</form>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr><th style="width:70px"></th><th>Tên</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th class="text-end">Thao tác</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php
                        $img = $p->image;
                        $src = $img ? (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://']) ? $img : asset('storage/' . $img)) : null;
                    ?>
                    <tr>
                        <td><?php if($src): ?><img src="<?php echo e($src); ?>" alt="" class="rounded" style="width:56px;height:56px;object-fit:cover;"><?php endif; ?></td>
                        <td class="fw-semibold"><?php echo e($p->name); ?><br><small class="text-muted"><?php echo e($p->weight_grams); ?>g <?php if($p->roast_level): ?>· <?php echo e($p->roast_level); ?><?php endif; ?></small></td>
                        <td><?php echo e($p->category?->name ?? '—'); ?></td>
                        <td><?php echo e(number_format($p->price)); ?> đ</td>
                        <td><span class="badge <?php echo e($p->stock <= 5 ? 'bg-danger' : 'bg-secondary'); ?>"><?php echo e($p->stock); ?></span></td>
                        <td><span class="badge <?php echo e($p->is_active ? 'bg-success' : 'bg-secondary'); ?>"><?php echo e($p->is_active ? 'Đang bán' : 'Ẩn'); ?></span></td>
                        <td class="text-end">
                            <a href="<?php echo e(route('admin.products.edit', $p)); ?>" class="btn btn-sm btn-outline-secondary">Sửa</a>
                            <form method="POST" action="<?php echo e(route('admin.products.destroy', $p)); ?>" class="d-inline"
                                  onsubmit="return confirm('Xóa sản phẩm này? Lịch sử đơn hàng vẫn được giữ.')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Không có sản phẩm phù hợp.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="mt-3"><?php echo e($products->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/admin/products/index.blade.php ENDPATH**/ ?>
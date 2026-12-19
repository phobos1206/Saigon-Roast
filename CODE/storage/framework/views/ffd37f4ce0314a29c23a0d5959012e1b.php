<?php $__env->startSection('title', 'Đăng nhập - Saigon Roast'); ?>

<?php $__env->startSection('content'); ?>
<div class="container py-5" style="max-width: 460px;">
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">
            <h2 class="h4 fw-bold mb-1 text-center">Đăng nhập Thành viên</h2>
            <p class="text-muted small text-center mb-4">
                Đăng nhập để nhận ưu đãi giảm <strong><?php echo e(config('shop.member_discount_percent', 10)); ?>%</strong> cho mọi đơn hàng.
            </p>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger small"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" type="email" name="email" value="<?php echo e(old('email')); ?>" class="form-control" required autofocus>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input id="password" type="password" name="password" class="form-control" required>
                </div>

                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small" for="remember">Ghi nhớ đăng nhập</label>
                </div>

                <button type="submit" class="btn btn-dark w-100">Đăng nhập</button>
            </form>

            <hr class="my-4">
            <p class="text-center small mb-0">
                Chưa có tài khoản? <a href="<?php echo e(route('register')); ?>">Đăng ký thành viên ngay</a>
            </p>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/auth/login.blade.php ENDPATH**/ ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> - Saigon Roast</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --sr-coffee: #4A2C2A;
            --sr-coffee-dark: #361F1E;
            --sr-cream: #FAF6F0;
            --sr-accent: #C87D55;
        }
        body { background-color: var(--sr-cream); color: #2D2424; }
        .sidebar {
            min-height: 100vh;
            background-color: var(--sr-coffee);
            color: #fff;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            border-radius: 6px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: var(--sr-accent);
            color: #fff;
        }
        .btn-coffee {
            background-color: var(--sr-coffee);
            color: #fff;
        }
        .btn-coffee:hover {
            background-color: var(--sr-coffee-dark);
            color: #fff;
        }
        .card { border: none; box-shadow: 0 2px 8px rgba(74, 44, 42, 0.08); }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar p-3">
            <h4 class="fw-bold mb-4 text-center border-bottom pb-3">Saigon Roast</h4>
            <ul class="nav flex-column">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.orders.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.orders.index')); ?>">Đơn hàng (Orders)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.reports.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.reports.index')); ?>">Báo cáo (Reports)</a>
                </li>
                <hr class="border-light opacity-25">
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.products.index')); ?>">Sản phẩm (Products)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.categories.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.categories.index')); ?>">Danh mục (Categories)</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo e(request()->routeIs('admin.coupons.*') ? 'active' : ''); ?>"
                       href="<?php echo e(route('admin.coupons.index')); ?>">Mã giảm giá (Coupons)</a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-4">
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?php echo e(session('success')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?php echo e($errors->first()); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\Saigon-Roast\CODE\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
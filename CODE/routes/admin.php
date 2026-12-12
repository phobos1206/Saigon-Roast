<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Middleware\EnsureUserIsAdmin;
use Illuminate\Support\Facades\Route;

// Thêm vào cuối routes/web.php:   require __DIR__ . '/admin.php';
//
// Dùng thẳng class EnsureUserIsAdmin nên KHÔNG cần đăng ký alias 'admin'
// trong bootstrap/app.php. (Nếu nhóm đã có alias 'admin' thì thay bằng 'admin' cũng được.)

Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // 1. Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        // 2. Quản lý đơn hàng (id là số: whereNumber tránh nhầm với đường dẫn khác)
        Route::controller(OrderController::class)->prefix('orders')->name('orders.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{order}', 'show')->whereNumber('order')->name('show');
            Route::patch('/{order}/status', 'updateStatus')->whereNumber('order')->name('updateStatus');
        });

        // 3. Báo cáo doanh thu + xuất CSV
        Route::controller(ReportController::class)->prefix('reports')->name('reports.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/export-csv', 'exportCsv')->middleware('throttle:10,1')->name('exportCsv');
        });

        // 4. CRUD sản phẩm, danh mục, mã giảm giá (không cần trang show)
        Route::resource('products', ProductController::class)->except('show');
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('coupons', CouponController::class)->except('show');
    });

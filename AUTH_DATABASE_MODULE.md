# Database, Authentication & Member Pricing Module (Trần Kim Ngân)

## Tích hợp vào repo chính `Saigon-Roast`
1. Copy toàn bộ thư mục `CODE/`, `DATABASE/`, `DATA/` vào thư mục gốc của dự án `Saigon-Roast`.
2. Trong `CODE/routes/web.php`, thêm dòng:
   ```php
   require __DIR__ . '/auth.php';
   ```
3. Trong `CODE/bootstrap/app.php` (Laravel 11/12) hoặc `app/Http/Kernel.php` (Laravel 10), đăng ký middleware alias `'admin'`:
   ```php
   ->withMiddleware(function (Middleware $middleware) {
       $middleware->alias([
           'admin' => \App\Http\Middleware\EnsureUserIsAdmin::class,
       ]);
   })
   ```
4. Chạy migration & seeder dữ liệu mẫu:
   ```bash
   php artisan migrate
   php artisan db:seed --class=SaigonRoastSeeder
   ```
5. Tài khoản test mặc định:
   - **Admin:** `admin@saigonroast.vn` / `Admin@123`
   - **Member:** `lan.member@saigonroast.vn` / `Member@123`

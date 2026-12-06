# Admin area module

Covers management of **products, categories and coupons**, and completes the existing orders, dashboard and reports screens in the repo.

## Installation (copy over the project root)
1. Copy `app/`, `database/`, `resources/views/` and `routes/admin.php` into the project (files with the same name are overwritten, see the table below).
2. Add this line at the end of `routes/web.php`:  `require __DIR__ . '/admin.php';`
3. `php artisan migrate`
4. (Optional) `php artisan db:seed --class=AdminSeeder`, then log in with `admin@saigonroast.test` / `password`.
5. `php artisan storage:link` so product images are visible.

## Changes to existing files (issues found while reading the repo)
| File | Problem | Fix |
|---|---|---|
| `resources/views/admin/orders/index.blade.php` | Was a copy of the dashboard, so the Orders page failed (missing `$totalRevenue`, ...) | Rewritten as an order list with search and status filter |
| `app/Enums/OrderStatus.php` | Missing `allowedTransitions()`, `canTransitionTo()` and `badgeClass()`, which the admin controller and views call | Added all three; flow: pending → processing → shipped → completed, cancellable while pending/processing |
| `app/Models/Order.php` | Did not use the `HasOrderScopes` trait, so `Order::revenue()`, `status()`, `search()` and `betweenDates()` did not exist | Added `use HasOrderScopes;` |
| `app/Http/Controllers/Admin/OrderController.php` | Used `order_code` (column was renamed to `order_number`); cancelling did not give back the coupon use; message strings had unescaped nested quotes (PHP parse error) | Fixed column name and the strings; cancelling decrements the coupon's `used_count` |
| `resources/views/layouts/admin.blade.php` | The Products/Categories/Coupons links were `#` | Linked to the routes; shows `session('error')` |

## New files
- `routes/admin.php`: all `/admin` routes (route names match the existing views: `admin.orders.updateStatus`, `admin.reports.exportCsv`, ...).
- `app/Http/Middleware/EnsureUserIsAdmin.php`: only `role = admin` (or `is_admin`) can enter `/admin`; everyone else gets a 403. Used directly in the routes, so no alias registration is needed.
- `Admin/ProductController`, `CategoryController`, `CouponController` plus their views.
- Coupons use the checkout's columns: `code, type, value, min_subtotal, usage_limit, used_count, is_active, expires_at`; codes are always stored in uppercase.

## Files that may already exist elsewhere (delete them if so)
`Product` and `Category` (model + migration) and the migration adding `users.role`. Checkout only needs `products.id, name, price, stock`.
These migrations use the timestamp `2026_12_05_09000x` so they run **before** `order_items` (which needs the products table).
If your auth uses a column other than `role`, change the condition in one place: `EnsureUserIsAdmin`.

## Business rules
- A category that still has products cannot be deleted. Deleting a product does not affect past orders (order_items store the name and price).
- Cancelling an order restores stock (with row locks) and gives back one coupon use, all in a single transaction.
- Revenue = orders that are not cancelled (`Order::revenue()`).

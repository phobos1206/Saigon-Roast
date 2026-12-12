# Checkout & Order Flow module (Nhi) – Laravel

Covers: guest + member checkout, member price, fixed delivery fee, one coupon rule (AJAX apply),
simulated payment, order confirmation, member order history, guest order lookup.

## Files (all owned by Nhi)
- `app/Http/Controllers/{CheckoutController,OrderController}.php`, `app/Http/Requests/CheckoutRequest.php`
- `app/Services/{CartService,PricingService,CheckoutService}.php`, `app/Exceptions/CheckoutException.php`, `app/Support/Money.php`
- `app/Models/{Order,OrderItem,Coupon}.php`, `app/Enums/{OrderStatus,PaymentMethod}.php`
- `database/migrations/2026_12_05_10000{1,2,3}_*.php` (coupons, orders, order_items), `config/shop.php`
- `resources/views/checkout/*`, `resources/views/orders/*`, `routes/checkout.php`
- `tests/Feature/CheckoutTest.php`, `tests/Unit/PricingServiceTest.php`

## Shared with the admin area (Phuong Anh / Thai)
- `OrderStatus` (enum) has `label()`, `badge()`/`badgeClass()`, `allowedTransitions()`, `canTransitionTo()`.
  Flow: pending -> processing -> shipped -> completed; pending/processing can be cancelled.
- `Order` uses the admin's trait `App\Models\Traits\HasOrderScopes` (scopes status, search, betweenDates, revenue).
- `orders` columns used by the admin: order_number, customer_*, shipping_*, status, payment_*, guest_subtotal,
  member_discount, subtotal, coupon_code, coupon_discount, delivery_fee, total, user_id, created_at.

## Needed from the rest of the team
| Owner | What checkout expects |
|---|---|
| Laravel skeleton (project owner) | composer.json, artisan, bootstrap/, routes/web.php with `require __DIR__.'/checkout.php';` |
| Ngan (database / auth) | `App\Models\Product` (id, name, price in whole VND, stock) and `App\Models\User`; login (`auth` middleware, route name `login`) |
| Uyen (cart) | Cart in `session('cart') = [product_id => quantity]` (only `CartService` reads it); layout `resources/views/layouts/app.blade.php` with `@yield('content')`; route name `cart.index` (fallback `/cart`) |
| Phuong Anh / Thai (admin) | routes `admin.*` + `admin` middleware; the `coupons` table is created by Nhi's migration (delete it if you already have one with the same columns) |

## Run
1. Make sure the migration of `products` has an EARLIER timestamp than `2026_12_05_100003_create_order_items_table.php`
   (rename the prefix of Nhi's migrations if not).
2. `php artisan migrate` then `php artisan test`.

## Rules (all in `PricingService`)
guest price -> member price (10%, config `shop.member_discount_percent`) -> coupon (percent or fixed, after the
member discount, never above the subtotal) -> + fixed delivery fee (30,000 VND, config `shop.delivery_fee`).
Totals are always recalculated on the server.

## Git
```
git checkout -b feature/checkout-order-flow
git add CODE
git commit -m "feat: checkout and order flow"
git push -u origin feature/checkout-order-flow   # then open a Pull Request into main
```

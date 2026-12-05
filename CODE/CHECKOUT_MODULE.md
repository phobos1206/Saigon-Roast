# Checkout & Order Flow module (Nhi)

Covers: guest + member checkout, one member price rule, fixed delivery fee, one coupon rule (AJAX apply),
simulated payment, order confirmation, member order history, guest order lookup.

## Install (copy into the Laravel project root = CODE/)
1. Copy `app/`, `config/shop.php`, `database/migrations/`, `resources/views/`, `routes/checkout.php`, `tests/`.
2. Add to the end of `routes/web.php`:  `require __DIR__ . '/checkout.php';`
3. `php artisan migrate`
4. In the cart page, link the "Checkout" button to `route('checkout.index')`.

## Assumptions about other members' work (change here if theirs differ)
| Owner | Assumption | Where to adapt |
|---|---|---|
| Database / auth (Ngân) | `App\Models\Product` with `id, name, price (whole VND), stock`; `users` table; any logged-in user = member | `PricingService`, `CheckoutService` |
| Product / cart (Uyên) | Cart lives in `session('cart') = [product_id => quantity]` | `app/Services/CartService.php` only |
| Admin (Phương Anh, Thái) | `coupons` table (my migration is a placeholder: delete it if theirs exists); admin changes `orders.status` using `App\Enums\OrderStatus` | migration, `Coupon` model |
| Layout | `layouts.app` with `@yield('content')`, Bootstrap 5, route names `login`, `cart.index` (fallback `/cart`) | views |

Optional `users` columns `phone`, `address`, `city` pre-fill the checkout form if they exist.

## Rules implemented (all in `PricingService`)
guest price → member price = 10% off (config `shop.member_discount_percent`) → coupon (percent or fixed, applied after member discount, never above subtotal) → + fixed delivery fee 30,000 ₫ (config `shop.delivery_fee`).
Totals are always recalculated on the server; the browser total is display only.

## Safety
- Order creation is one DB transaction; products are row-locked, so two buyers cannot oversell the last item.
- Item names/prices are copied into `order_items`, so later product edits never change old orders.
- Guests can open only orders they placed in this session or looked up with order number + email.

## Git workflow (suggested)
```
git checkout -b feature/checkout-order-flow
git add CODE
git commit -m "feat: checkout, order flow, simulated payment, order history"
git push -u origin feature/checkout-order-flow   # then open a Pull Request into main
```

## Not done / out of scope
Order cancellation by customer, real emails (the page says "confirmation will be sent": either send a mail or reword), admin order screens.

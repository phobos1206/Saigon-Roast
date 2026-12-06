<?php
// Plain-PHP test script (no PHPUnit needed).   Run:  php tests/run_tests.php
// It uses an in-memory SQLite database, so it never touches your MySQL data.

define('SR_TESTING', true);
define('SR_ROOT', dirname(__DIR__));
$_SERVER['SCRIPT_NAME'] = '/checkout/index.php';
require SR_ROOT . '/app/core/bootstrap.php';

$pass = 0; $fail = 0;
function check(string $name, bool $condition, string $detail = ''): void
{
    global $pass, $fail;
    if ($condition) { $pass++; echo "  ok   $name\n"; }
    else            { $fail++; echo "  FAIL $name $detail\n"; }
}
function same(string $name, $expected, $actual): void
{
    check($name, $expected === $actual, '(expected ' . var_export($expected, true) . ', got ' . var_export($actual, true) . ')');
}

/** Fresh in-memory database with 2 products, 3 coupons and 1 member before each group of tests. */
function freshDb(): PDO
{
    $pdo = new PDO('sqlite::memory:', null, null, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec(file_get_contents(__DIR__ . '/schema_sqlite.sql'));
    $pdo->exec("INSERT INTO products (name, price, stock) VALUES ('Robusta 500g', 100000, 10), ('Phin filter', 55000, 5)");
    $pdo->exec("INSERT INTO coupons (code, type, value, min_subtotal, usage_limit) VALUES
        ('SAVE10', 'percent', 10, 0, NULL), ('BIG50', 'fixed', 50000, 500000, NULL), ('ONCE', 'fixed', 10000, 0, 1)");
    $pdo->exec("INSERT INTO coupons (code, type, value, expires_at) VALUES ('OLD', 'percent', 10, '2020-01-01 00:00:00')");
    $pdo->exec("INSERT INTO users (name, email) VALUES ('Member', 'member@example.com')");
    Database::use($pdo);
    $_SESSION = [];
    return $pdo;
}

$valid = ['name' => 'Nguyen Van A', 'email' => 'a@example.com', 'phone' => '0901234567',
          'address' => '1 Le Loi', 'city' => 'Ho Chi Minh City', 'note' => '', 'payment_method' => 'cod'];
$member = ['id' => 1, 'name' => 'Member', 'email' => 'member@example.com'];

echo "Pricing\n";
$pdo = freshDb();
Config::set('shop.delivery_fee', 30000);
Config::set('shop.member_discount_percent', 10);
$items = Cart::items();
$_SESSION['cart'] = [1 => 2, 2 => 1];
$items = Cart::items();
$pricing = new PricingService();
$g = $pricing->calculate($items, false);
same('guest subtotal', 255000, $g['guest_subtotal']);
same('guest total = subtotal + delivery', 285000, $g['total']);
$m = $pricing->calculate($items, true);
same('member discount is 10% of guest price', 25500, $m['member_discount']);
same('member total', 259500, $m['total']);
$mc = $pricing->calculate($items, true, Coupon::findByCode('save10'));
same('coupon applies after member discount', 22950, $mc['coupon_discount']);
same('total with member + coupon', 236550, $mc['total']);
same('fixed coupon never exceeds subtotal', 255000, (new Coupon())->fromRow(['id'=>9,'code'=>'X','type'=>'fixed','value'=>999999999,'min_subtotal'=>0,'usage_limit'=>null,'used_count'=>0,'is_active'=>1,'expires_at'=>null])->discountFor(255000));
same('empty cart has no delivery fee', 0, $pricing->calculate([], false)['delivery_fee']);

echo "Coupon rules\n";
check('expired coupon rejected', Coupon::findByCode('OLD')->errorFor(100000) !== null);
check('minimum order enforced', Coupon::findByCode('BIG50')->errorFor(100000) !== null);
check('minimum order met', Coupon::findByCode('BIG50')->errorFor(600000) === null);
check('unknown code is null', Coupon::findByCode('NOPE') === null);

echo "Validation\n";
[$clean, $errors] = CheckoutValidator::validate($valid);
same('valid input has no errors', [], $errors);
[, $errors] = CheckoutValidator::validate(['phone' => '123'] + $valid);
check('bad phone rejected', isset($errors['phone']));
[$clean, $errors] = CheckoutValidator::validate(['phone' => '+84 901 234 567'] + $valid);
same('phone with spaces is accepted and cleaned', '+84901234567', $clean['phone']);
[, $errors] = CheckoutValidator::validate(['email' => 'not-an-email'] + $valid);
check('bad email rejected', isset($errors['email']));
[, $errors] = CheckoutValidator::validate(['payment_method' => 'bitcoin'] + $valid);
check('unknown payment method rejected', isset($errors['payment_method']));
[, $errors] = CheckoutValidator::validate([]);
same('empty form: 6 required fields fail', 6, count($errors));

echo "Placing orders\n";
$pdo = freshDb();
$_SESSION['cart'] = [1 => 2];
$service = new CheckoutService(new PricingService());
$order = $service->placeOrder($valid, null);
same('guest order total (2 x 100000 + 30000)', 230000, (int) $order['total']);
check('guest order has no user', $order['user_id'] === null);
same('status starts as pending', 'pending', $order['status']);
same('stock reduced', 8, (int) $pdo->query('SELECT stock FROM products WHERE id = 1')->fetchColumn());
$orderItems = OrderModel::items((int) $order['id']);
same('one order item', 1, count($orderItems));
same('item snapshot keeps the product name', 'Robusta 500g', $orderItems[0]['product_name']);
check('order number format', (bool) preg_match('/^SR-\d{6}-[A-Z0-9]{5}$/', $order['order_number']));

$_SESSION['cart'] = [1 => 1];
$order = $service->placeOrder($valid, $member);
same('member order total (90000 + 30000)', 120000, (int) $order['total']);
same('member order is linked to the user', 1, (int) $order['user_id']);
same('member discount stored', 10000, (int) $order['member_discount']);

echo "Stock safety\n";
$pdo = freshDb();
$_SESSION['cart'] = [1 => 3, 2 => 6];   // product 2 only has 5
$threw = false;
try { $service->placeOrder($valid, null); } catch (CheckoutException $e) { $threw = true; $msg = $e->getMessage(); }
check('ordering more than the stock is refused', $threw);
check('message names the product', $threw && strpos($msg, 'Phin filter') !== false);
same('no order was created', 0, (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn());
same('stock of the other item untouched', 10, (int) $pdo->query('SELECT stock FROM products WHERE id = 1')->fetchColumn());

$_SESSION['cart'] = [];
$threw = false;
try { $service->placeOrder($valid, null); } catch (CheckoutException $e) { $threw = true; }
check('empty cart is refused', $threw);

// Rollback: stock disappears between the check and the update -> whole order must be undone.
$_SESSION['cart'] = [1 => 2];
$pdo->exec("CREATE TRIGGER steal_stock BEFORE INSERT ON order_items BEGIN UPDATE products SET stock = 0 WHERE id = NEW.product_id; END");
$threw = false;
try { $service->placeOrder($valid, null); } catch (CheckoutException $e) { $threw = true; }
check('race on the last item is detected', $threw);
same('transaction rolled back: no order saved', 0, (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn());
same('transaction rolled back: no items saved', 0, (int) $pdo->query('SELECT COUNT(*) FROM order_items')->fetchColumn());

echo "Coupons at checkout\n";
$pdo = freshDb();
$_SESSION['cart'] = [1 => 1];
$order = $service->placeOrder($valid, null, 'save10');
same('coupon discount stored (10% of 100000)', 10000, (int) $order['coupon_discount']);
same('coupon code stored uppercase', 'SAVE10', $order['coupon_code']);
same('coupon use counted', 1, (int) $pdo->query("SELECT used_count FROM coupons WHERE code = 'SAVE10'")->fetchColumn());

$_SESSION['cart'] = [1 => 1];
$service->placeOrder($valid, null, 'ONCE');
$_SESSION['cart'] = [1 => 1];
$threw = false;
try { $service->placeOrder($valid, null, 'ONCE'); } catch (CheckoutException $e) { $threw = true; }
check('coupon with usage_limit 1 cannot be used twice', $threw);

$_SESSION['cart'] = [1 => 1];
$threw = false;
try { $service->placeOrder($valid, null, 'NOPE'); } catch (CheckoutException $e) { $threw = true; }
check('unknown coupon refused', $threw);

echo "Access control\n";
$pdo = freshDb();
$_SESSION['cart'] = [1 => 1];
$guestOrder = $service->placeOrder($valid, null);
$_SESSION = [];
check('stranger cannot open a guest order', !OrderModel::canAccess($guestOrder, null));
$found = OrderModel::findByNumberAndEmail($guestOrder['order_number'], 'A@Example.com');
check('lookup by number + email (case-insensitive email)', $found !== null);
check('lookup with wrong email fails', OrderModel::findByNumberAndEmail($guestOrder['order_number'], 'x@y.com') === null);
OrderModel::rememberGuestOrder((int) $guestOrder['id']);
check('after lookup the guest can open it', OrderModel::canAccess($guestOrder, null));
$_SESSION['cart'] = [1 => 1];
$memberOrder = $service->placeOrder($valid, $member);
$_SESSION = [];
check('owner can open a member order', OrderModel::canAccess($memberOrder, $member));
check('another member cannot', !OrderModel::canAccess($memberOrder, ['id' => 2, 'name' => 'X', 'email' => 'x']));

echo "Controllers + views\n";
$pdo = freshDb();
$_SESSION = ['cart' => [1 => 2, 2 => 1]];
function run(callable $fn): array
{
    ob_start();
    try { $fn(); $signal = null; } catch (ResponseSignal $s) { $signal = $s; }
    $html = ob_get_clean();
    return [$html, $signal];
}

[$html, $sig] = run(function () { (new CheckoutController())->index(); });
check('checkout page renders', $sig === null && strpos($html, '<h1>Checkout</h1>') !== false);
check('page uses semantic header/main/footer', strpos($html, '<header') !== false && strpos($html, '<main') !== false && strpos($html, '<footer') !== false);
check('form has labels, fieldset and required fields', strpos($html, '<legend>Delivery details</legend>') !== false && strpos($html, 'for="phone"') !== false && strpos($html, 'required') !== false);
check('summary shows the guest total', strpos($html, '285.000') !== false);
check('guest notice is shown', strpos($html, 'checking out as a guest') !== false);

$_SESSION['user'] = $member;
[$html, $sig] = run(function () { (new CheckoutController())->index(); });
check('member sees the discount row', strpos($html, 'Member discount') !== false && strpos($html, '259.500') !== false);
unset($_SESSION['user']);

// store without CSRF token
$_POST = $valid;
[$html, $sig] = run(function () { (new CheckoutController())->store(); });
check('POST without CSRF token is refused (419)', $sig !== null && $sig->kind === 'abort' && $sig->getCode() === 419);

// store with invalid data -> back to the form with errors
$_POST = ['csrf' => csrf_token(), 'phone' => 'abc'] + $valid;
[$html, $sig] = run(function () { (new CheckoutController())->store(); });
check('invalid form redirects back', $sig !== null && $sig->kind === 'redirect' && strpos($sig->payload, 'r=checkout') !== false);
check('errors are kept for the next page', isset($_SESSION['errors']['phone']));
[$html] = run(function () { (new CheckoutController())->index(); });
check('error message is displayed', strpos($html, 'valid Vietnamese phone number') !== false);
check('errors are cleared after being shown', empty($_SESSION['errors']));

// store OK (cash on delivery)
$_POST = ['csrf' => csrf_token()] + $valid;
[$html, $sig] = run(function () { (new CheckoutController())->store(); });
check('valid order redirects to confirmation', $sig !== null && $sig->kind === 'redirect' && strpos($sig->payload, 'orders%2Fconfirmation') !== false);
check('cart is emptied after ordering', Cart::isEmpty());
check('guest order remembered in the session', count($_SESSION['guest_orders'] ?? []) === 1);
$number = $pdo->query('SELECT order_number FROM orders')->fetchColumn();
$_GET = ['number' => $number];
[$html, $sig] = run(function () { (new OrderController())->confirmation(); });
check('confirmation page shows the order number', $sig === null && strpos($html, $number) !== false && strpos($html, 'Thank you') !== false);
check('confirmation lists status Pending', strpos($html, 'badge-pending') !== false);

// card payment flow
$_SESSION['cart'] = [2 => 1];
$_POST = ['csrf' => csrf_token(), 'payment_method' => 'card'] + $valid;
[, $sig] = run(function () { (new CheckoutController())->store(); });
check('card order redirects to the payment page', $sig !== null && strpos($sig->payload, 'checkout%2Fpayment') !== false);
$cardNumber = $pdo->query("SELECT order_number FROM orders WHERE payment_method = 'card'")->fetchColumn();
$_GET = ['number' => $cardNumber];
$_POST = ['csrf' => csrf_token(), 'outcome' => 'fail'];
[, $sig] = run(function () { (new CheckoutController())->pay(); });
same('failed payment stays unpaid', 'unpaid', $pdo->query("SELECT payment_status FROM orders WHERE order_number = '$cardNumber'")->fetchColumn());
$_POST = ['csrf' => csrf_token(), 'outcome' => 'success'];
[, $sig] = run(function () { (new CheckoutController())->pay(); });
same('successful payment marks the order paid', 'paid', $pdo->query("SELECT payment_status FROM orders WHERE order_number = '$cardNumber'")->fetchColumn());

// access control through the controller
$_SESSION = [];
$_GET = ['number' => $number];
[, $sig] = run(function () { (new OrderController())->show(); });
check('a stranger gets 403 on someone else\'s order', $sig !== null && $sig->getCode() === 403);
$_GET = ['number' => 'SR-000000-NOPE1'];
[, $sig] = run(function () { (new OrderController())->show(); });
check('unknown order gets 404', $sig !== null && $sig->getCode() === 404);

// AJAX coupon endpoint (a JSON request has no form fields, only the CSRF header)
$_POST = [];
$_SESSION = ['cart' => [1 => 1]];
$_SERVER['HTTP_X_CSRF_TOKEN'] = csrf_token();
$GLOBALS['SR_JSON_BODY'] = json_encode(['action' => 'apply', 'code' => 'save10']);
[, $sig] = run(function () { (new CheckoutController())->coupon(); });
check('coupon AJAX returns json ok', $sig !== null && $sig->kind === 'json' && $sig->payload['ok'] === true);
same('coupon AJAX returns formatted total (100000 - 10000 + 30000)', '120.000 ₫', $sig->payload['totals']['total']);
$GLOBALS['SR_JSON_BODY'] = json_encode(['action' => 'apply', 'code' => 'nope']);
[, $sig] = run(function () { (new CheckoutController())->coupon(); });
check('bad coupon returns 422', $sig !== null && $sig->getCode() === 422 && $sig->payload['ok'] === false);
$GLOBALS['SR_JSON_BODY'] = json_encode(['action' => 'remove']);
[, $sig] = run(function () { (new CheckoutController())->coupon(); });
check('remove coupon clears it', $sig->payload['ok'] === true && empty($_SESSION['checkout_coupon']));
$_SERVER['HTTP_X_CSRF_TOKEN'] = 'wrong';
[, $sig] = run(function () { (new CheckoutController())->coupon(); });
check('AJAX without a valid CSRF header is refused', $sig !== null && $sig->getCode() === 419);

// XSS: names with HTML must be escaped
$pdo = freshDb();
$_SESSION['cart'] = [1 => 1];
$evil = ['name' => '<script>alert(1)</script>'] + $valid;
$o = $service->placeOrder($evil, null);
OrderModel::rememberGuestOrder((int) $o['id']);
$_GET = ['number' => $o['order_number']];
[$html] = run(function () { (new OrderController())->show(); });
check('HTML in customer data is escaped', strpos($html, '<script>alert(1)') === false && strpos($html, '&lt;script&gt;') !== false);

echo "\n$pass passed, $fail failed\n";
exit($fail === 0 ? 0 : 1);

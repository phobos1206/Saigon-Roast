<?php
// Configuration for the checkout module (XAMPP defaults: user root, empty password).
// The SR_* environment variables are only used by the automated tests.
return [
    'db' => [
        'dsn'  => getenv('SR_DB_DSN') ?: 'mysql:host=localhost;dbname=saigon_roast;charset=utf8mb4',
        'user' => getenv('SR_DB_USER') !== false ? getenv('SR_DB_USER') : 'root',
        'pass' => getenv('SR_DB_PASS') !== false ? getenv('SR_DB_PASS') : '',
    ],
    'shop' => [
        'member_discount_percent' => 10,    // members pay 10% less than the guest price
        'delivery_fee'            => 30000, // fixed fee in VND
        'orders_per_page'         => 10,
    ],
    // Pages owned by teammates (paths are relative to this module's index.php).
    'links' => [
        'home'  => '../index.php',
        'cart'  => '../cart.php',
        'login' => '../login.php',
    ],
];

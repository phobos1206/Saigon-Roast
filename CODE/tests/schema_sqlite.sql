-- SQLite version of the tables, used ONLY by run_tests.php (in-memory database).
CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, email TEXT);
CREATE TABLE products (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT, price INTEGER, stock INTEGER);
CREATE TABLE coupons (
    id INTEGER PRIMARY KEY AUTOINCREMENT, code TEXT UNIQUE, type TEXT, value INTEGER,
    min_subtotal INTEGER DEFAULT 0, usage_limit INTEGER NULL, used_count INTEGER DEFAULT 0,
    is_active INTEGER DEFAULT 1, expires_at TEXT NULL
);
CREATE TABLE orders (
    id INTEGER PRIMARY KEY AUTOINCREMENT, order_number TEXT UNIQUE, user_id INTEGER NULL,
    customer_name TEXT, customer_email TEXT, customer_phone TEXT, shipping_address TEXT, shipping_city TEXT,
    note TEXT NULL, payment_method TEXT, payment_status TEXT DEFAULT 'unpaid', paid_at TEXT NULL,
    status TEXT DEFAULT 'pending', guest_subtotal INTEGER, member_discount INTEGER DEFAULT 0, subtotal INTEGER,
    coupon_code TEXT NULL, coupon_discount INTEGER DEFAULT 0, delivery_fee INTEGER DEFAULT 0, total INTEGER,
    created_at TEXT
);
CREATE TABLE order_items (
    id INTEGER PRIMARY KEY AUTOINCREMENT, order_id INTEGER, product_id INTEGER NULL, product_name TEXT,
    guest_price INTEGER, unit_price INTEGER, quantity INTEGER, line_total INTEGER
);

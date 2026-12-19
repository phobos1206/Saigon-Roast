# Saigon Roast – Specialty Vietnamese Coffee E-commerce Website

Web E-commerce Project – University of Transport Ho Chi Minh City (UTH)
Team code: **WEB_2627302_05**

Saigon Roast is an online store for specialty Vietnamese coffee: whole beans, ground coffee, Phin filters and brewing accessories. Customers can buy as a guest or register as a member to get a fixed member discount.

## Repository structure

- `CODE/`: Complete Laravel web application source code (routes, controllers, models, Blade views, migrations, seeders).
- `DATABASE/`: Database schema (`schema.sql`) and database design files.
- `DATA/`: Sample data used for testing (`sample-data/`) and optional CSV files (`csv/`).
- `DOCUMENTATION/`: Student information, setup instructions, test cases and the final report.
- `VIDEO/`: Link to the YouTube demonstration video.

## Technology stack

| Layer | Choice |
| --- | --- |
| Backend | Laravel (PHP 8.3+), MVC, Eloquent ORM, Blade templates |
| Database | MySQL (migrations and seeders for sample data) |
| Frontend | HTML, CSS (Bootstrap 5), JavaScript with Fetch/AJAX |
| Authentication | Laravel authentication with two roles: Customer and Administrator |
| Tools | Git and GitHub |

## Main features

**Customers and guests**
- Product listing with categories, search, roast-level filter and sorting; product detail page with stock status
- Shopping cart with AJAX quantity update
- Guest checkout and member checkout (no account is required to buy)
- One member rule: 10% off the guest price (see `CODE/config/shop.php`)
- Fixed delivery fee (30,000 VND) and one coupon rule (sample code `SAIGON10`)
- Simulated payment and order confirmation
- Member order history with order status; guest order lookup by order number and email

**Administrator**
- Dashboard and sales report (with CSV export)
- Manage products, categories, coupons and orders; update order status

## Quick start

Full instructions are in [`DOCUMENTATION/SETUP.md`](DOCUMENTATION/SETUP.md). In short:

```bash
cd CODE
composer install
copy .env.example .env      # cp on macOS/Linux
php artisan key:generate
# create database "saigon_roast" in phpMyAdmin, set DB_* in .env
php artisan migrate
php artisan db:seed --class=SaigonRoastSeeder
php artisan serve
```

Open `http://127.0.0.1:8000`.

## Test accounts

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@saigonroast.vn` | `Admin@123` |
| Member | `lan.member@saigonroast.vn` | `Member@123` |

The administrator area is at `/admin`.

## Team

| No. | Member | Main responsibility |
| --- | --- | --- |
| 1 | Ngô Nguyễn Ý Nhi | Project management, Git workflow, checkout and order flow |
| 2 | Trần Kim Ngân | Database design, authentication, customer account and member pricing |
| 3 | Trần Ngọc Trúc Uyên | Product browsing UI, cart, AJAX interactions, responsive design |
| 4 | Nguyễn Thị Phương Anh | Administrator area: products, categories, orders, coupons, reports |
| 5 | Nguyễn Trần Duy Thái | Administrator area and test cases |

Repository: https://github.com/phobos1206/Saigon-Roast

## Submission checklist

1. All application source code is inside `CODE/` (without `vendor/`, `node_modules/` or `.env`).
2. `DOCUMENTATION/STUDENT_INFO.md` and `DOCUMENTATION/SETUP.md` are completed.
3. `DOCUMENTATION/TEST_CASES.xlsx` contains the team's test cases and results.
4. The final report is exported as `DOCUMENTATION/FINAL_REPORT.pdf`.
5. The YouTube link is in `VIDEO/DEMO_LINK.txt`.

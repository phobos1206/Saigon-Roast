# Setup and Usage Instructions

All commands that start with `php artisan`, `composer` or `npm` must be run inside the `CODE/` folder (the folder that contains the file `artisan`), not in the repository root.

## 1. Required software

- Windows with **XAMPP** (Apache + MySQL), or any PHP/MySQL stack
- **PHP 8.3 or newer** with these extensions enabled: `mysqli`, `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`
- **Composer 2.x**
- **Node.js 18+** and npm (only needed to build Vite assets)
- **Git**

## 2. Get the source code

```bash
git clone https://github.com/phobos1206/Saigon-Roast.git
cd Saigon-Roast/CODE
```

## 3. Install dependencies and create the environment file

```bash
composer install
npm install
copy .env.example .env        # Windows (use cp on macOS/Linux)
php artisan key:generate
```

## 4. Create and configure the database

1. Start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Open `http://localhost/phpmyadmin` and click **New**.
3. Create a database named `saigon_roast` with collation `utf8mb4_unicode_ci`.
4. Open `CODE/.env` and set these values:

```
APP_NAME="Saigon Roast"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=saigon_roast
DB_USERNAME=root
DB_PASSWORD=
SESSION_DRIVER=database
```

XAMPP uses the user `root` with an empty password by default.

## 5. Create tables and load sample data

Run inside `CODE/`:

```bash
php artisan migrate
php artisan db:seed --class=SaigonRoastSeeder
php artisan config:clear
```

Run `migrate` first and `db:seed` after it. The seeder creates the two test accounts, 3 categories, sample products and the coupon `SAIGON10` (10% off, minimum order 150,000 VND).

Alternative: import `DATABASE/schema.sql` into the `saigon_roast` database in phpMyAdmin. The `sessions` table is created by `php artisan migrate`.

## 6. Build assets and start the application

```bash
npm run build
php artisan serve
```

Open `http://127.0.0.1:8000`.

If you use XAMPP with a virtual host (for example `saigonroast.test`), point its document root to `CODE/public`.

## 7. Test accounts

| Role | Email | Password |
| --- | --- | --- |
| Administrator | `admin@saigonroast.vn` | `Admin@123` |
| Member (customer) | `lan.member@saigonroast.vn` | `Member@123` |
| Guest | no account needed | - |

The administrator area is at `/admin` (for example `http://127.0.0.1:8000/admin`). The login page is `/login`.

Shop rules are set in `CODE/config/shop.php`: member discount 10% and fixed delivery fee 30,000 VND.

## 8. Short demonstration guide

**Guest checkout**
1. Open the product list, then search or filter by category and roast level.
2. Open a product, add it to the cart, and change the quantity in the cart (AJAX).
3. Go to checkout without logging in, enter the delivery information and optionally apply the coupon `SAIGON10`.
4. Complete the simulated payment and view the order confirmation. The guest can look the order up later at `/orders/lookup` using the order number and email.

**Member pricing**
1. Log in as `lan.member@saigonroast.vn`.
2. Product prices show the member price (10% off the guest price). The cart and checkout summary show the guest price, discount, delivery fee and final total.
3. Place an order and check it in **Order history**.

**Administrator**
1. Log in as `admin@saigonroast.vn` and open `/admin`.
2. Manage products, categories and coupons; update an order's status; view the dashboard and sales report.
3. Log in as the member again and confirm the new status appears in the order history.

## 9. Troubleshooting

| Problem | Solution |
| --- | --- |
| `Could not open input file: artisan` | You are in the wrong folder. Run `cd CODE` first. |
| phpMyAdmin: "The mysqli extension is missing" | Open `C:\xampp\php\php.ini`, change `;extension=mysqli` to `extension=mysqli`, save, then stop and start Apache. |
| `SQLSTATE[HY000] [1049] Unknown database 'saigon_roast'` | Create the database `saigon_roast` in phpMyAdmin (step 4), then run `php artisan migrate`. |
| Missing `vendor` folder or `Class not found` errors | Run `composer install` inside `CODE/`. |
| No styles or broken layout | Run `npm install` and `npm run build`. |
| Cannot log in as administrator | Run `php artisan migrate`, then `php artisan db:seed --class=SaigonRoastSeeder`, then `php artisan config:clear`. Use the exact email and password in section 7 (case-sensitive). |
| Admin password was changed or the account has the wrong role | Run `php artisan tinker`, then: `\App\Models\User::where('email','admin@saigonroast.vn')->update(['password'=>\Illuminate\Support\Facades\Hash::make('Admin@123'),'role'=>'admin','is_active'=>true]);` and type `exit`. |
| Changes in `.env` are not applied | Run `php artisan config:clear`. |

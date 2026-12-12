# VNT Restaurant CRM

POS and back-office management system built with Laravel for a multi-branch F&B business.

<p align="center">
  <img src="public/images/logo/logo-pos.png" alt="VNT POS logo" width="150">
</p>

## Overview

This project is not a generic Laravel starter. It models the day-to-day operation of a restaurant business: reservations, table service, checkout, stock movement, customers, staff operations, and reporting.

Everything runs behind a staff login under `/pos`. The root URL `/` redirects there.

> Earlier versions also shipped a public customer website (menu, branches, news, contact, online booking) and a website-settings admin. Both have been removed; this repository is now CRM-only.

## Live Demo

- POS / CRM interface: https://restaurant.bambi.io.vn/pos/kiot
- Test account:
  - `location_code`: `tbqdonghia`
  - `phone`: `0123456789`
  - `password`: `abc@123`

## Modules

| Module | Main routes | What it covers |
| --- | --- | --- |
| Login and dashboard | `/pos/login`, `/pos/kiot` | Branch login, daily revenue snapshot, completed orders, active tables, and dashboard charts |
| Cashier flow | `/pos/cashier`, `/pos/invoice` | Table service, order building, discount/promotion handling, payment methods (including VNPay), and invoice history |
| Reservation management | `/pos/booking` | Booking queue, table assignment, booking detail, receive/cancel flow, and pre-ordered items |
| Menu and promotions | `/pos/product`, `/pos/promotion` | Product catalog, categories, pricing, and promotional campaigns |
| Multi-branch operations | `/pos/location`, `/pos/regions`, `/pos/table` | Branches, areas, regions, tables, status control, and operational mapping |
| Inventory and recipe logic | `/pos/ingredient`, `/pos/import`, `/pos/export`, `/pos/inventory` | Ingredients, import/export, inventory checks, recipe usage, and stock deduction on checkout |
| Customer and staff ops | `/pos/customer`, `/pos/staff`, `/pos/role`, `/pos/work-schedule`, `/pos/attendance`, `/pos/payroll` | Customer records, role/permission management, shifts, attendance, and payroll |
| Reporting and analytics | `/pos/daily-report`, `/pos/sales-report`, `/pos/staff-report`, `/pos/sales-analysis`, `/pos/product-analysis` | End-of-day reporting, sales trends, product insights, branch/staff comparisons, and gross profit views |

## Core Workflow

```mermaid
flowchart LR
    C[Booking queue] --> D[Cashier]
    D --> E[Table service and order editing]
    E --> F[Checkout]
    F --> G[Invoice records]
    F --> H[use_stock stored procedure]
    H --> I[inventory_log and product availability]
    G --> J[Reports and analytics]
    I --> J
```

## Technical Highlights

- `Laravel 9` application with Blade-rendered POS screens
- Custom `staff` authentication guard for employee login
- Fine-grained role permissions defined in `config/permissions.php`
- MySQL dump includes:
  - triggers for code generation and totals
  - `use_stock` stored procedure for inventory deduction during checkout
  - `product_available` view for availability and cost visibility
- Dashboard and analysis screens use aggregated revenue, cost, and product data rather than static demo widgets
- Sample operational data is included to make the repo demonstrable without building seed data from scratch

## Local Setup

### Prerequisites

- PHP 8+
- Composer
- Node.js + npm
- MySQL or MariaDB (XAMPP works)

### Steps

1. Install dependencies:

```bash
composer install
npm install
```

2. Copy the environment file and generate the app key:

```bash
copy .env.example .env
php artisan key:generate
```

3. Create a database named `vnt_restaurant` and import `database/vnt_restaurant.sql`.

4. Apply the migrations that came after the dump. Run them with `--path`: a plain `php artisan migrate` would try to recreate tables the dump already contains and fail.

```bash
php artisan migrate --path=database/migrations/2026_07_03_000000_create_bank_transactions_table.php --path=database/migrations/2026_07_03_000001_alter_invoice_status_column.php --path=database/migrations/2026_07_07_000002_add_unit_price_and_discount_to_invoice_detail.php --path=database/migrations/2026_12_12_000001_drop_website_tables.php --path=database/migrations/2026_12_12_000002_drop_slug_from_location_table.php
```

5. Build assets, link storage, and start the server:

```bash
npm run build
php artisan storage:link
php artisan serve
```

6. Open `http://127.0.0.1:8000` (set `APP_URL` in `.env` to match).

## Demo Login

For a fresh local setup after importing the sample database, reset a demo staff password with Tinker and use the first staff account already present in the dump:

```bash
php artisan tinker
```

```php
$user = App\Models\Staff::first();
$user->password = bcrypt('Password@123');
$user->save();
$user->only(['name', 'phone', 'location_code']);
```

Then log in at `/pos/login` with:

- `location_code`: value returned by the snippet
- `phone`: value returned by the snippet
- `password`: `Password@123`

## Database Notes

`database/vnt_restaurant.sql` is the fastest way to evaluate the project because it already contains:

- schema
- sample master data
- sample operational data
- triggers
- stored procedure(s)
- SQL view(s)

The dump predates the CRM-only change, so it still creates the old website tables (`news`, `contact`, `location_details`, `location_detail_sections`) and `location.slug`. The `drop_website_tables` and `drop_slug_from_location_table` migrations in step 4 remove them.

Migrations are included in the repo, but the SQL dump is the most complete representation of the business logic and demo data currently used by the application.

## Tech Stack

- Laravel 9
- PHP 8
- Blade templates
- Vanilla JavaScript
- MySQL / MariaDB
- Chart.js
- Vite
- HTML/CSS

# 🍼 Baby Stock — Wholesale Baby Clothing Stock Management

A clean, single-admin Laravel 11 web application for managing stock, sales, and profitability in a wholesale baby clothing business.

---

## ✨ Features

- **Product catalogue** with image upload, cost/sell pricing, and category tagging
- **Size series management** (e.g. 3M-12M, 1Y-3Y) with pieces-per-pack tracking
- **Per-product stock tracking** by series, with low-stock alerts
- **Sales recording** with automatic profit calculation and stock decrement
- **Dashboard** with summary KPIs, best sellers, client profit breakdown, and low-stock warnings
- **Full sales history** with totals footer

---

## 🛠 Requirements

- PHP 8.2+
- Composer
- Node.js 18+ & npm
- MySQL 8+

---

## 🚀 Setup Instructions

### 1. Clone and install dependencies

```bash
git clone <your-repo-url> baby_stock
cd baby_stock

composer install
npm install
```

### 2. Configure environment

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=baby_stock
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 3. Create database

In MySQL:
```sql
CREATE DATABASE baby_stock CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 4. Run migrations

```bash
php artisan migrate
```

### 5. Create storage symlink (for image uploads)

```bash
php artisan storage:link
```

### 6. Build frontend assets

```bash
npm run build
```

> For development with hot-reload, run `npm run dev` in a separate terminal.

### 7. Start the development server

```bash
php artisan serve
```

Visit [http://localhost:8000](http://localhost:8000)

---

## 📁 Project Structure

```
app/
  Http/Controllers/
    DashboardController.php    # KPIs, best sellers, low stock
    ProductController.php      # CRUD + image upload
    SeriesController.php       # CRUD for size series
    SaleController.php         # Record sales + stock decrement
  Models/
    Product.php
    Series.php
    ProductSeries.php
    Sale.php

database/migrations/
  ...create_products_table.php
  ...create_series_table.php
  ...create_product_series_table.php
  ...create_sales_table.php

resources/views/
  layouts/app.blade.php        # Master layout with nav
  dashboard.blade.php
  products/  index, create, edit
  series/    index, create, edit
  sales/     index, create

routes/web.php
```

---

## 🗄 Database Schema

| Table | Key Fields |
|-------|-----------|
| `products` | name, category, color, cost_price, sell_price, image_path |
| `series` | name, sizes, pieces_per_pack |
| `product_series` | product_id, series_id, stock_quantity, low_stock_threshold |
| `sales` | product_series_id, client_name, packs_sold, total_revenue, total_cost, profit, sold_at |

---

## 📸 Image Storage

Product images are stored in `storage/app/public/products/` and served via the `public` disk symlink. Make sure to run `php artisan storage:link` before uploading images.

---

## 💡 Usage Tips

1. **Start with Series** — Create your size series (e.g. "3M-12M") before adding products.
2. **Add Products** — When creating a product, check the series you want to assign and enter initial stock.
3. **Record Sales** — Use the "Record Sale" page. Stock decrements automatically.
4. **Monitor Dashboard** — The dashboard highlights low-stock items and shows profit per client.

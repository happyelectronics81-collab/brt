# ohhyess — Digital Product Selling Website

A 100% responsive PHP + MySQL e-commerce platform for selling digital products. Built with
[MDBootstrap](https://mdbootstrap.com/) for a Material-Design look on mobile and a polished,
professional layout on desktop.

> Mobile feels like a native app (AppBar + bottom nav). Desktop feels like a modern eCommerce site
> (top navbar, product grid, sidebar dashboard).

## Features

### User Side (Frontend)
- Auth: Signup / Login / Forgot password / Reset / Profile (name, email, password change)
- Landing page: Hero with CTA, featured products, testimonials, FAQ, footer
- Product listing: grid on desktop, scrollable cards on mobile, filters (category, price, popularity), search
- Product detail: title, description, screenshots, price, "Buy Now / Add to Cart", related products
- Cart + Checkout: order summary, coupon codes, configurable payment gateway (Stripe/Razorpay/PayPal)
- Orders / Downloads: purchased list, secure signed download URLs with optional expiry, invoice PDF
- Support: contact form, FAQ, ticketing
- Dark + Light mode toggle (persisted in `localStorage`)

### Admin Side
- Secure admin login + role-based access (Super Admin / Editor)
- Products: add / edit / delete, upload digital files (kept outside webroot), screenshots, status
- Orders & Payments: view all orders, transaction IDs, manual refunds, gateway API key settings
- Users: list, block / unblock, view purchase history per user
- Coupons: flat / percentage, expiry, usage limits
- Reports: daily / monthly sales, top-selling products, revenue & tax summary
- Support: ticket inbox + responses, manage FAQ
- Settings: gateway keys, tax (GST/VAT), branding (logo / name / footer), email notifications

## Tech

- **Backend**: PHP 8.1+ (vanilla — no heavy framework), PDO
- **Frontend**: PHP server-rendered views + [MDBootstrap 7](https://mdbootstrap.com/docs/standard/)
  (loaded from CDN — no build step required)
- **Database**: MySQL 5.7+ / MariaDB 10+ in production, **SQLite** for zero-setup local dev
- **Files**: Digital products stored in `storage/files/` (outside webroot), downloads gated by signed URLs

## Quick start (zero setup, SQLite)

```bash
# 1. Install PHP 8.1+ (with pdo, pdo_sqlite, gd, mbstring, curl)
sudo apt-get install -y php php-cli php-sqlite3 php-gd php-mbstring php-curl php-xml

# 2. Initialise the database + seed demo data
php database/migrate.php
php database/seed.php

# 3. Run the dev server (router script handles signed-token paths)
php -S 127.0.0.1:8000 -t public public/router.php

# 4. Open
#    http://127.0.0.1:8000          (user site)
#    http://127.0.0.1:8000/admin    (admin dashboard)
```

### Demo credentials (after seeding)
- **Admin**:   `admin@ohhyess.test`  / `admin123`
- **User**:    `demo@ohhyess.test`   / `demo1234`

## MySQL (production)

1. Create a database and user:
   ```sql
   CREATE DATABASE ohhyess CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   CREATE USER 'ohhyess'@'localhost' IDENTIFIED BY 'change-me';
   GRANT ALL PRIVILEGES ON ohhyess.* TO 'ohhyess'@'localhost';
   ```
2. Copy `.env.example` to `.env` and set:
   ```env
   DB_DRIVER=mysql
   DB_HOST=127.0.0.1
   DB_NAME=ohhyess
   DB_USER=ohhyess
   DB_PASS=change-me
   ```
3. Apply the schema:
   ```bash
   mysql -u ohhyess -p ohhyess < database/schema.mysql.sql
   php database/seed.php
   ```

## Project layout

```
public/            web root (serve this with Apache/Nginx/php -S)
  index.php          front controller + router
  assets/            css, js, img
app/
  Core/              Router, Controller, Model, DB, Session, View, Csrf, Auth, Mail, Money
  Controllers/       HomeController, AuthController, ProductController, CartController,
                     CheckoutController, OrderController, AccountController, SupportController,
                     AdminController, Admin\\ProductController, Admin\\OrderController, ...
  Models/            User, Product, Category, Order, OrderItem, Coupon, Setting, Ticket,
                     Download, Review
  Views/             site/, account/, admin/, auth/, layouts/, partials/
config/            app.php, db.php, payments.php
database/          migrate.php, seed.php, schema.mysql.sql, schema.sqlite.sql
storage/           files/ (digital products, outside webroot), sessions/, logs/
```

## Security notes

- All POST routes require a CSRF token (issued per-session, validated in middleware).
- Passwords hashed with `password_hash()` (bcrypt, cost 12).
- Digital files are NEVER served directly — every download is a one-shot signed URL with optional expiry.
- Sessions use `httponly` + `samesite=Lax` cookies; admin routes additionally require `is_admin=1`.
- File uploads in admin are restricted by mime + extension allowlist.

## License

MIT

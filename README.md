# VALUE STATION

PHP/MySQL e-commerce MVP for the VALUE STATION clothing storefront.

## Stack

- Frontend: `product.php`, shared layout in `includes/site-shell.php`, CSS in `assets/css/`, and modular JS in `assets/js/`
- Backend APIs: `api/*.php` and `api/products/*.php`
- Admin: `admin/index.php` for hero slide management
- Database: MySQL, with the current size-chart migration in `database/size_charts.sql`

## Public Repository Notes

- Real secrets must live in `.env`; `.env` is ignored by Git.
- Use `.env.example` as the template for local configuration.
- Runtime uploads in `assets/uploads/` are ignored so customer/admin-uploaded media is not committed.
- Admin/write APIs require `ADMIN_API_TOKEN` when the site is not running on localhost.
- WhatsApp, Instagram, contact email, and store location values are storefront content. Keep or replace them depending on what you want public.

## Setup

1. Create a local `.env` from `.env.example` and set your database values.
2. Import your main database schema for `products`, `product_images`, `product_variants`, `hero_slides`, `site_settings`, and `instagram_videos`.
3. Import `database/size_charts.sql` if you want size-guide support.
4. For a hosted/admin environment, set `ADMIN_API_TOKEN` to a long random value.
5. Serve the project from PHP/XAMPP or another PHP-capable web server.

## Important Deployment Check

This folder currently does not contain a storefront `index.php`; only `product.php` and `admin/index.php` are present. Restore or add the home page before deploying the complete storefront.

## Demo Fallback

If MySQL is not connected, read-only storefront APIs can still use the demo dataset in `api/demo-data.php`. Admin writes remain disabled until the required database tables are available.

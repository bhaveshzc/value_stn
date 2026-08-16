<<<<<<< HEAD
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
=======
<img width="1918" height="947" alt="Screenshot 2026-08-16 110935" src="https://github.com/user-attachments/assets/09c7f54f-6546-4cd7-a4d9-b6713d72b1c5" />
# VALUE STATION

https://valuestation.xo.je/?i=1

A premium black-and-white clothing eCommerce MVP built with PHP, MySQL, vanilla JS, and Swiper.js.

## Stack

- Frontend: `index.php`, `product.php`, `assets/css/styles.css`, modular JS in `assets/js/`
- Backend APIs: `api/*.php`
- Admin: `admin/index.php`
- Database: normalized MySQL schema in [database/schema.sql](/C:/xampp/htdocs/value_S/database/schema.sql) and seed data in [database/seed.sql](/C:/xampp/htdocs/value_S/database/seed.sql)

## Features

- Sticky luxury header with sidebar nav and cart drawer
- Dynamic hero carousel powered by `hero_slides`
- Responsive new arrivals slider and compact product grid
- Product detail page with gallery, size selection, and color selection
- Local storage cart with quantity controls and WhatsApp checkout
- Custom Instagram-style video slider with modal playback
- Footer policy links powered by `site_settings`
- Hero slide admin CRUD at [admin/index.php](/C:/xampp/htdocs/value_S/admin/index.php)

## Setup

1. Create the database and tables by importing [schema.sql](/C:/xampp/htdocs/value_S/database/schema.sql).
2. Import the sample content from [seed.sql](/C:/xampp/htdocs/value_S/database/seed.sql).
3. If your MySQL credentials differ from XAMPP defaults, update [api/config.php](/C:/xampp/htdocs/value_S/api/config.php).
4. Open the storefront at `http://localhost/value_S/`.
5. Open the admin at `http://localhost/value_S/admin/`.

## Demo fallback

If MySQL is not connected yet, the storefront still renders using the demo dataset in [api/demo-data.php](/C:/xampp/htdocs/value_S/api/demo-data.php). Admin writes remain disabled until the database is available.
>>>>>>> 07aa59bcdd454c678f4d61ff069149614ffb26b8

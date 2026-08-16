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

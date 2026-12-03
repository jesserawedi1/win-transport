# Win Transport

Custom PHP MVC public transit application with MySQL persistence, live vehicle position API, and QR code ticket management.

## Architecture

- `public/` — Front controller (`index.php`), `.htaccess`, CSS tokens/components/map stylesheets, and JS modules (`purchase.js`, `map.js`).
- `app/core/` — Singleton PDO `Database`, `Router`, base `Controller` (`render`, `json`, `redirect`), and abstract `Model`.
- `app/models/` — `Line`, `Stop`, `Works`, `Vehicle`, `Ticket`, and `User`.
- `app/controllers/` — `LineController`, `MapController`, `TicketController`, and `AuthController`.
- `app/views/` — Shared layout (`header.php`, `footer.php`) and views for `lines`, `map`, and `tickets`.
- `config/config.php` — Database credentials and `BASE_URL` (ignored by Git via `.gitignore`).
- `database/schema.sql` — Database schema with foreign keys, explicit `CHECK` constraints, and seed records.

## Setup

1. Start Apache and MySQL in XAMPP (PHP extensions `pdo_mysql` and `mbstring` must be enabled - they are by default).
2. Import `database/schema.sql` into MySQL. The file is identical in `frontoffice/` and `backoffice/` (both apps share the `win_transport` database) and can be imported several times without creating duplicates.
3. Place the project in `C:\xampp\htdocs\win-transport`.
4. Frontoffice: `http://localhost/win-transport/frontoffice/public/` - note: `BASE_URL` in `frontoffice/config/config.php` must match the URL path you use.
5. Backoffice: `http://localhost/win-transport/backoffice/public/` - default admin account `admin@wintransport.tn` / `password` (change it after the first login).
# LashLuxe — PHP MySQL CRUD (Clients, Services, Bookings)

Simple CRUD admin for Lash Luxe salon. Built with PHP + MySQL (mysqli).

## Structure
- `includes/` — db connection and header/footer
- `public/` — all accessible admin pages (clients/services/bookings)
- `assets/` — CSS
- `sql/database.sql` — DB schema

## Run locally (XAMPP/MAMP)
1. Import `sql/database.sql` into phpMyAdmin.
2. Put project in your webroot (e.g., `htdocs/php-crud-lashluxe`).
3. Update DB credentials in `includes/db.php` if needed.
4. Visit `http://localhost/php-crud-lashluxe/public/index.php`.

## Deploy
- Deploy to any PHP-compatible hosting and create a remote MySQL database.
- Update `includes/db.php` with remote DB credentials.

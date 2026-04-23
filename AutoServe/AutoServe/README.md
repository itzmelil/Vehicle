# AutoServe - Vehicle Maintenance System with POS

## Stack
- Frontend: HTML, CSS, JavaScript
- Backend: PHP (PDO prepared statements)
- Database: MySQL

## Setup (XAMPP / Local PHP)
1. Copy `AutoServe` into `htdocs` (or your PHP web root).
2. Import `database/autoserve.sql` in phpMyAdmin / MySQL client.
3. Configure database credentials (optional via environment variables):
   - `DB_HOST` (default: `localhost`)
   - `DB_NAME` (default: `autoserve`)
   - `DB_USER` (default: `root`)
   - `DB_PASS` (default: empty)
4. If hosted in a different subdirectory, set:
   - `AUTO_SERVE_BASE_URL` (default: `/AutoServe`)
5. Open your configured URL (example: `http://localhost/AutoServe`).

## Default Accounts
- Admin: `admin@autoserve.local` / `admin123`
- Staff: `staff@autoserve.local` / `staff123`

## Key Features
- Admin module: dashboard, POS, products/services, inventory logs, stock in/out, bookings, reports.
- Staff module: dashboard, POS, products/services list, bookings, sales history.
- Customer website: home, products, services, booking form, contact form.
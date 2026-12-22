# RX Employee Management System

PHP + MySQLi + MySQL admin dashboard for managing employees, salaries, positions and departments.

## Install on XAMPP (Windows / macOS / Linux)
1. Install XAMPP and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the `rx_employee_management` folder into XAMPP's web root:
   - Windows: `C:\xampp\htdocs\`
   - macOS: `/Applications/XAMPP/htdocs/`
   - Linux: `/opt/lampp/htdocs/`
3. Open **http://localhost/phpmyadmin**, click **Import**, choose `database.sql`, then click **Go**.
   This creates the `rx_employee_management` database, tables and sample data.
4. Open **http://localhost/rx_employee_management/**
5. Log in with **admin / admin123** (the admin account is created automatically on first run
   with a `password_hash()` hash). Change this password for any real use.

## Database settings
Edit the constants at the top of `partials/db_connect.php` if your MySQL user/password differ
(XAMPP default: user `root`, empty password). The currency symbol is also set there (`CURRENCY`).

## Security notes
Prepared statements everywhere, `password_hash`/`password_verify`, session ID regeneration at login,
CSRF tokens on all forms, output escaping, server-side validation, and POST-only deletes.

## Troubleshooting
- "Database connection failed": MySQL is not running, or `database.sql` wasn't imported.
- Blank page / errors: use PHP 7.4+ (XAMPP 8.x recommended; needs the `mysqlnd` driver, which XAMPP includes).

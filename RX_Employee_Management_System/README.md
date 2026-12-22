# RX Employee Management System

## XAMPP installation
1. Extract this folder into `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost/phpmyadmin/` and import `database.sql`.
4. Default connection is MySQL user `root` with an empty password. If yours differs, edit `partials/db_connect.php`.
5. Open `http://localhost/RX_Employee_Management_System/setup_admin.php` and create the first admin account (username 3+ characters, password 8+ characters).
6. Delete `setup_admin.php` after creating the account.
7. Sign in at `http://localhost/RX_Employee_Management_System/`.

## Included
Admin login/logout, session-protected pages, password hashing, employee CRUD, department CRUD, search by employee name/ID, status filter, department employee counts, dashboard summary cards, sample departments/employees, prepared statements, output escaping, CSRF form tokens and responsive styling.

No default admin password is supplied: create one through the setup page. Salary is displayed in PKR. This is an educational local project; review security and configure HTTPS/rate limiting before any public deployment.

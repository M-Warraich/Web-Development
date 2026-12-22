RX SUPERMARKET - SETUP GUIDE

1. Install and open XAMPP.
2. Start Apache and MySQL.
3. Copy the RX_Supermarket folder into C:\xampp\htdocs\
4. Open http://localhost/phpmyadmin
5. Choose Import and import database.sql from this project.
   Alternatively, open database.sql in the SQL tab and run it.
6. Check partials/_dbconnect.php. Default XAMPP settings are:
   host=localhost, username=root, password=(blank), database=rx_supermarket
7. Open http://localhost/RX_Supermarket/
8. Create an account, log in, and add grocery product records.

PROJECT NOTES
- Every product has a user_id that links it to its owner.
- Signup uses password_hash(); login uses password_verify().
- SQL queries use MySQLi prepared statements.
- Protected pages include auth.php.
- The login_log.txt file is created automatically after a successful login
  if PHP has permission to write in the project folder.
- Bootstrap is loaded from its CDN, so an internet connection is needed
  for Bootstrap styling. The custom CSS and PHP run locally.

IMPORTANT
This is an educational grocery-record management project. It manages each
account's own grocery product records; it is not a live payment or delivery
platform. Use a test password, not a personal password.

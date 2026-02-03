Education Management System (EMS)
--------------------------------
How to use:
1. Place the folder 'education_management_system' in your web server root (e.g., /var/www/html/).
2. Edit includes/db.php to set DB credentials if needed.
3. Run setup.php from server or import sql/database.sql into MySQL to create database and tables.
   - setup.php requires CLI mysql client access from the PHP environment; alternatively import sql/database.sql via phpMyAdmin or mysql client.
4. Default admin sample row in database.sql contains a placeholder password hash. Create a real admin user by registering in DB or change password via PHP using password_hash().
5. Login at index.php. Students can self-register using register.php.

Notes:
- This is a demo starter project. Add CSRF protection, input validation and secure password handling for production.

# Installation Guide

## Requirements

- PHP 8.0 or higher
- MySQL 5.7 or MariaDB
- Apache/Nginx Web Server

## Local Development (Laragon/XAMPP)

1. **Clone/Copy Project**:

   - Place the project folder in your web root (e.g., `C:\laragon\www\Res`).

2. **Database Setup**:

   - Open your browser and navigate to: `http://localhost/Res/install/index.php` (or your domain/install/index.php)
   - Click **Install Database** to automatically create the database and tables.
   - Alternatively, import `install/setup.sql` using PHPMyAdmin.

3. **Configuration**:

   - Edit `config/config.php` if your database credentials differ from default (root/empty).
   - `BASE_URL` is automatically detected, but you can override it if needed.

4. **Ready**:
   - Access the site.

## cPanel / Shared Hosting

1. **Upload Files**:

   - Zip the project contents.
   - Upload to `public_html` or a subdirectory via File Manager.
   - Extract the files.

2. **Create Database**:

   - Go to **MySQL Database Wizard** in cPanel.
   - Create a database (e.g., `user_resurrection`).
   - Create a user and password.
   - Assign user to database with ALL PRIVILEGES.

3. **Import SQL**:

   - Go to **PHPMyAdmin**.
   - Select your new database.
   - Import `install/setup.sql`.

4. **Update Config**:

   - Edit `config/config.php` with your database credentials:
     ```php
     // BASE_URL is auto-detected, no need to change unless necessary
     define('DB_HOST', 'localhost');
     define('DB_USER', 'your_db_user');
     define('DB_PASS', 'your_db_password');
     define('DB_NAME', 'your_db_name');
     ```

5. **Permissions**:
   - Ensure `uploads/` folder is writable (755 or 777 permissions).

## Troubleshooting

- **404 Errors**: Check `BASE_URL` in config.
- **Database Error**: Verify credentials in `config/database.php`.
- **Session Issues**: Ensure `session.save_path` is writable on the server.

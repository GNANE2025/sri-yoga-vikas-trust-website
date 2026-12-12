# Sri Yoga Vikas Trust — Production Deployment Guide

This document provides step-by-step instructions for deploying the Sri Yoga Vikas Trust web application to a live production server (cPanel, Plesk, VPS, Cloud, or shared hosting).

---

## 1. Server Requirements

Ensure your hosting environment meets the following specifications:

| Requirement | Minimum Version / Specification | Notes |
| :--- | :--- | :--- |
| **PHP** | **8.1+** (PHP 8.2 or 8.3 recommended) | Strict typing enabled |
| **Database** | **MySQL 8.0+** or **MariaDB 10.4+** | Full `utf8mb4` character set support |
| **Web Server** | **Apache 2.4+** or **Nginx** (with PHP-FPM) | `mod_rewrite` enabled for clean URLs |
| **PHP Extensions** | `pdo`, `pdo_mysql`, `mbstring`, `fileinfo`, `session`, `json` | Required for database, i18n, and file uploads |
| **SSL/TLS** | **HTTPS Certificate** (e.g., Let's Encrypt) | Required for secure logins & session cookies |

---

## 2. Database Setup

1. **Create Database**:
   - In your hosting control panel (cPanel / Plesk / phpMyAdmin / MySQL CLI), create a new MySQL database:
     ```sql
     CREATE DATABASE sri_yoga_vikas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
     ```
2. **Create Database User & Grant Privileges**:
   - Create a dedicated database user and grant `ALL PRIVILEGES` on the newly created database.
3. **Import Baseline Schema**:
   - Import [`database/database.sql`](database/database.sql) using phpMyAdmin's **Import** tab or the command line:
     ```bash
     mysql -u <db_user> -p <db_name> < database/database.sql
     ```
   - This provisions all 14 tables, default programs, teachers, weekly schedule slots, and initial settings.

---

## 3. File Upload & Directory Permissions

1. **Upload Files**:
   - Upload the project codebase to your web root directory (e.g., `public_html/` or `/var/www/html/`).
   - **Do NOT upload**:
     - `.git/` folder or Git configuration files
     - Local test scripts (e.g., `reset-admin.php`)
     - Local IDE / editor workspace folders
2. **Set File & Folder Permissions**:
   - Standard PHP directories: `755` (`drwxr-xr-x`)
   - Standard PHP and asset files: `644` (`-rw-r--r--`)
   - Upload directory permissions:
     ```bash
     chmod -R 755 assets/uploads/
     ```

---

## 4. Environment Configuration

The application dynamically configures itself via [`config/database.php`](config/database.php) using 5 standard environment variables:

| Variable | Description | Example (Production) | Local Default (Fallback) |
| :--- | :--- | :--- | :--- |
| `SRI_YOGA_BASE_URL` | Application root URL path (empty string if hosted at apex domain) | `""` *(for https://domain.com)* | `/sri-yoga-vikas` |
| `SRI_YOGA_DB_HOST` | MySQL database host or socket | `localhost` or `127.0.0.1` or RDS endpoint | `localhost` |
| `SRI_YOGA_DB_NAME` | MySQL database name | `sriyoga_production` | `sri_yoga_vikas` |
| `SRI_YOGA_DB_USER` | MySQL database username | `sriyoga_user` | `root` |
| `SRI_YOGA_DB_PASS` | MySQL database password | `StrongSecretPass123!` | `""` |

### Setting Environment Variables:

#### Option A: Apache `.htaccess` (or VirtualHost)
Add the following directives to your root `.htaccess` file:
```apache
# Environment Overrides for Production
SetEnv SRI_YOGA_BASE_URL ""
SetEnv SRI_YOGA_DB_HOST "localhost"
SetEnv SRI_YOGA_DB_NAME "sriyoga_production"
SetEnv SRI_YOGA_DB_USER "sriyoga_user"
SetEnv SRI_YOGA_DB_PASS "StrongSecretPass123!"
```

#### Option B: Server Environment (Linux / systemd / PHP-FPM)
In your PHP-FPM pool configuration (`/etc/php/8.x/fpm/pool.d/www.conf`):
```ini
env[SRI_YOGA_BASE_URL] = ""
env[SRI_YOGA_DB_HOST] = "127.0.0.1"
env[SRI_YOGA_DB_NAME] = "sriyoga_production"
env[SRI_YOGA_DB_USER] = "sriyoga_user"
env[SRI_YOGA_DB_PASS] = "StrongSecretPass123!"
```

---

## 5. Security & Post-Launch Verification Checklist

- [ ] **Disable Display Errors**: In the production `php.ini`, confirm error display is turned off:
  ```ini
  display_errors = Off
  display_startup_errors = Off
  log_errors = On
  error_log = /var/log/php_errors.log
  ```
- [ ] **Enable Secure Cookies**: Once SSL is installed, enable secure cookies in `php.ini`:
  ```ini
  session.cookie_secure = 1
  session.cookie_httponly = 1
  session.cookie_samesite = "Lax"
  ```
- [ ] **Remove Temporary Tools**: Ensure `reset-admin.php` and any temporary debug files are deleted from the web root.
- [ ] **Update Default Admin Password**: Log in to the admin panel at `/admin/login.php` using default credentials (`sriyogavikastrust@gmail.com` / `admin123`) and immediately update the credentials or password in the database.
- [ ] **Verify Core Features**:
  1. Test public navigation (Home, About, Classes, Schedule, Teachers, Gallery, Contact).
  2. Test language switcher (English ⇄ Telugu).
  3. Test Member Registration & Login flow.
  4. Test Class Booking submission on `/schedule.php`.
  5. Verify bookings appear in Admin Panel (`/admin/bookings.php`).

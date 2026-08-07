# Library Management System (PHP + MySQL)

A responsive, database-driven Library Management System built with PHP, MySQL, Bootstrap 5, HTML5, CSS3 and JavaScript.

## Features

- Admin authentication with secure password hashing
- Session-based access control
- Admin profile management
- Update admin name and email
- Change password from the Admin Profile using the current password
- Book management: add, edit, delete and status management
- Category-based book organization
- Student management
- Book issue and return management
- Overdue loan tracking
- Subscription plans and purchase history
- Dashboard statistics and recent activity
- Responsive Bootstrap UI
- Reusable alerts, navigation and database/model structure

> **Authentication scope:** This project uses a single Admin account. Email-based "Forgot Password" / password-reset functionality is intentionally not included. If the Admin forgets the password, reset it through a controlled database/admin maintenance process using a password generated with `password_hash()`.

## Technology Stack

- PHP 8+
- MySQL / MariaDB
- Bootstrap 5
- HTML5 / CSS3
- Vanilla JavaScript / jQuery for DataTables
- Font Awesome
- XAMPP for local development

## Project Structure

```text
library-management-system/
├── assets/
│   ├── css/
│   ├── image/
│   └── js/
├── auth/
│   ├── auth_check.php
│   ├── login.php
│   ├── logout.php
│   └── profile.php
├── books/
├── students/
├── loans/
├── subscriptions/
├── models/
├── config/
├── include/
├── database/
├── dashboard.php
└── index.php
```

## Local Setup (XAMPP)

1. Install and start **Apache** and **MySQL** in XAMPP.
2. Copy the project into:

```text
C:\xampp\htdocs\Projects\library-management-system
```

3. Create a MySQL database named:

```text
lms_db
```

4. Import your complete LMS database export containing the project tables (`books`, `categories`, `students`, `loans`, subscriptions, etc.).
5. Run `database/auth_migration.sql` if the `users` table is not already present.
6. Create the first Admin account using a secure password hash. Do **not** keep a public admin-creation/setup script on the server.

Example PHP command for generating a password hash:

```php
password_hash('YOUR_STRONG_PASSWORD', PASSWORD_DEFAULT);
```

Insert the generated hash into the `users.password` column.

7. Verify `config/config.php` matches your local database settings.
8. Open:

```text
http://localhost/projects/library-management-system/
```

The root URL redirects to the appropriate page based on authentication state.

## Authentication

The project uses:

- `password_hash()` for storing passwords
- `password_verify()` for login verification
- PHP sessions for authentication state
- `session_regenerate_id(true)` after successful login
- `requireLogin()` to protect admin pages
- `isLoggedIn()` to check authentication state
- `redirectIfLoggedIn()` to prevent logged-in users from returning to the login page
- Admin Profile > Change Password for password changes

### Admin profile

The Admin can open **My Profile** from the top-right account menu and:

- Update name
- Update email
- Change password after verifying the current password

### Password recovery

Email-based password reset is **not part of this version**. This keeps the authentication system simple and appropriate for a single-admin LMS project.

If the Admin is locked out, generate a new password hash in a controlled environment:

```php
password_hash('YOUR_NEW_STRONG_PASSWORD', PASSWORD_DEFAULT);
```

Then update the `users.password` field in the database with the generated hash. Never store a plain-text password in the database.

## Database

The project archive does not include the complete production database export. Export the actual database from phpMyAdmin after final testing and import that export on the hosting server.

The file:

```text
database/auth_migration.sql
```

contains only the authentication `users` table definition needed when that table does not already exist.

## Production Deployment Checklist

### 1. Upload files

Upload the project to your hosting account's web root or configured application directory.

### 2. Create the database

Create a MySQL/MariaDB database and import your complete local LMS database export.

### 3. Update `config/config.php`

Replace the local database credentials with the credentials supplied by your hosting provider:

```php
define("BASE_URL", "https://your-domain.com/");
define("SERVER_NAME", "YOUR_DB_HOST");
define("USER_NAME", "YOUR_DB_USER");
define("PASSWORD", "YOUR_DB_PASSWORD");
define("DATABASE", "YOUR_DB_NAME");
```

Do not commit real production credentials to GitHub.

### 4. Enable HTTPS

Deploy the application behind HTTPS and force HTTPS using your hosting control panel/web server configuration.

### 5. Create the Admin account

Create the Admin account using a controlled process and a password generated with:

```php
password_hash('YOUR_STRONG_PASSWORD', PASSWORD_DEFAULT);
```

Do not leave a public `create-admin.php` or similar setup script on the server.

### 6. Test authentication

Test:

- Correct login
- Wrong email/password
- Inactive account
- Logout
- Direct access to protected pages while logged out
- Redirect when an already logged-in Admin opens the login page
- Profile update
- Change password
- Login with the changed password

### 7. Test all LMS modules

Test:

- Dashboard
- Books CRUD and status
- Categories
- Students CRUD
- Issue loan
- Return loan
- Overdue handling
- Subscription plans
- Purchase history
- Alerts
- Responsive layouts on desktop and mobile

## Production Security Notes

The current project is suitable as a portfolio/learning LMS with a single Admin account.

For a public production system, consider adding as a later hardening phase:

- CSRF protection for state-changing forms
- Secure session cookie configuration
- Login rate limiting
- Security headers
- Server-side error logging
- Regular database backups
- Least-privilege database credentials

## Deployment Reminder

Before going live:

- Remove development/debug output
- Use production database credentials
- Enable HTTPS
- Change the default Admin password
- Remove temporary setup scripts
- Back up the database
- Verify file permissions
- Test login/logout and every major LMS workflow

## Author

Library Management System project built as a PHP/MySQL full-stack learning and portfolio project.

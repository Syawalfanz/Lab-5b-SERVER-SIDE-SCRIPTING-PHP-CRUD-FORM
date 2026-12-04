# User Management System (PHP + MySQL)

Simple registration, login, and user management (view, update, delete) with session protection.

## Setup
1. Copy all files into `C:\xampp\htdocs\<folder>`
2. Import `database.sql` in phpMyAdmin
3. Change the database name in `db.php` if needed
4. Open `http://localhost/<folder>/login.html`

## Features
- Registration with hashed passwords (`password_hash`)
- Login with `password_verify` and session
- Every page except registration is protected by session
- Update / Delete users
- Logout destroys the session
- Prepared statements (SQL injection protection) and `htmlspecialchars` (XSS protection)
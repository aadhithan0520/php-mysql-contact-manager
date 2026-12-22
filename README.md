# PHP MySQL Contact Manager

A secure contact-management web application built with **core PHP, MySQL (PDO prepared statements), HTML, CSS, Bootstrap and JavaScript**. Fully runnable — clone it and follow the steps below.

[![PHP Lint](https://github.com/aadhithan0520/php-mysql-contact-manager/actions/workflows/php-lint.yml/badge.svg)](https://github.com/aadhithan0520/php-mysql-contact-manager/actions/workflows/php-lint.yml)

![PHP MySQL Contact Manager screenshot](docs/screenshot.png)

## Features

- Add, view, edit and delete contacts
- Search by name, email or phone
- Server-side form validation
- PDO prepared statements (SQL-injection safe)
- CSRF token protection on forms
- Responsive Bootstrap interface

## Tech Stack

- PHP 8+
- MySQL (primary) — SQLite supported for a zero-setup demo
- HTML, CSS, Bootstrap
- JavaScript

## Run it (MySQL — recommended)

Requirements: PHP 8+ with the `pdo_mysql` extension, and MySQL (or XAMPP, which includes both).

```bash
git clone https://github.com/aadhithan0520/php-mysql-contact-manager.git
cd php-mysql-contact-manager

# 1. Create the database and table
mysql -u root -p < database.sql
#    (XAMPP alternative: start Apache + MySQL, open phpMyAdmin,
#     and import database.sql)

# 2. If your MySQL user/password is not root with no password,
#    copy the config example and edit it:
cp src/config.example.php src/config.php

# 3. Start the built-in PHP server
php -S localhost:8000 -t public
```

Then open **http://localhost:8000**.

### XAMPP alternative

Copy the project folder into `htdocs`, import `database.sql` in phpMyAdmin, then open `http://localhost/php-mysql-contact-manager/` (the root `index.php` redirects to `public/`).

## Run it (SQLite demo — no database setup)

```bash
DB_DRIVER=sqlite php -S localhost:8000 -t public
```

Open **http://localhost:8000**. The `contacts` table is created automatically in `database.sqlite`.

## Configuration

Database settings come from environment variables (`DB_HOST`, `DB_PORT`, `DB_NAME`, `DB_USER`, `DB_PASS`, `DB_DRIVER`) or from `src/config.php` (see `src/config.example.php`). Defaults suit a local XAMPP setup: host `127.0.0.1`, database `contact_manager`, user `root`, no password.

## Project Structure

```
php-mysql-contact-manager/
├── database.sql            # MySQL schema + sample contacts
├── index.php               # Redirects to public/ (XAMPP convenience)
├── public/
│   ├── index.php           # Contact list + search
│   ├── create.php          # Add contact
│   ├── edit.php            # Edit contact
│   ├── delete.php          # Delete contact (POST + CSRF)
│   └── _form.php           # Shared form partial
└── src/
    ├── db.php              # PDO connection, escaping, CSRF helpers
    └── config.example.php  # Copy to config.php to customise
```

## Author

**Aadhithan M** — PHP Laravel Web Developer, Coimbatore
Portfolio: https://aadhithan0520.github.io
LinkedIn: https://www.linkedin.com/in/aadhithan0520/
GitHub: https://github.com/aadhithan0520

## License

This project is open source and available under the [MIT License](LICENSE).

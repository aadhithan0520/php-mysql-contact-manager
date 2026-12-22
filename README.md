# PHP MySQL Contact Manager

A secure contact-management web application built with **core PHP, MySQL (PDO prepared statements), HTML, CSS, Bootstrap and JavaScript**.

## Features

- Add, view, edit and delete contacts
- Search by name, email or phone
- Server-side form validation
- PDO prepared statements (SQL-injection safe)
- CSRF token protection on forms
- Responsive Bootstrap interface

## Tech Stack

- PHP 8+
- MySQL
- HTML, CSS, Bootstrap
- JavaScript

## Project Structure

```text
php-mysql-contact-manager/
├── public/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
├── src/
│   └── db.php
└── README.md
```

## Getting Started

1. Create the database:

```sql
CREATE DATABASE contact_manager;
USE contact_manager;

CREATE TABLE contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    address VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

2. Update database credentials in `src/db.php`.
3. Run the built-in PHP server:

```bash
php -S localhost:8000 -t public
```

4. Open `http://localhost:8000`.

## Author

**Aadhithan M** — PHP Laravel Web Developer, Coimbatore

- Portfolio: https://aadhithan0520.github.io
- LinkedIn: https://www.linkedin.com/in/aadhithan0520/
- Email: aadhithan0520@gmail.com

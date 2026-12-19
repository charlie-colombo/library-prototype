# Municipal Library Web App (CN5006, Part A)

A PHP/MySQL web application for a municipal library. Part A covers the public
home page, user registration and login with two roles (member and librarian),
and the skeleton of the dashboard with role-based access control.

## Requirements

- XAMPP (Apache + MySQL/MariaDB + PHP 8) or similar

## Setup

1. Copy the project folder into `C:\xampp\htdocs\` (for example `library-prototype`).
2. Start **Apache** and **MySQL** in the XAMPP Control Panel.
3. Open `http://localhost/phpmyadmin`, go to **Import**, and import
   `database/library.sql`. It creates the `library_db` database and all tables.
4. The database settings are in `config/database.php`
   (host `localhost`, user `root`, empty password, database `library_db`).
5. Open `http://localhost/library-prototype/`.

## Registration codes

| Role      | Code       |
| --------- | ---------- |
| Member    | `MEMB2026` |
| Librarian | `LIBR2026` |

## Features

- Responsive public page with library info, gallery and Leaflet map
- Registration with JavaScript and PHP validation; passwords stored hashed
- Login with email and password; PHP sessions (user_id, username, role_id)
- Logout destroys the session
- Dashboard with a different menu per role; other roles' pages show "Forbidden Action"

## Folder structure

- `classes/`: PHP classes (User)
- `config/`: database connection and access-control helpers
- `css/`, `js/`, `images/`: front-end files
- `database/`: SQL export of the database (all tables for Part A and B)

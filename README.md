# PHP CRUD App

A production-style CRUD web application built with **PHP Native + MySQL + Bootstrap 5**.

---

## ✨ Features

| Module | Features |
|--------|----------|
| **Authentication** | Login, logout, session guard, password hashing |
| **Dashboard** | Live stats, recent employees overview |
| **User Management** | Full CRUD – list, add, edit, delete, password change |
| **Employee Management** | Full CRUD + JPG photo upload (max 300 KB), preview in table |

---

## 🛠 Tech Stack

- PHP 8.0+ (Native, no framework)
- MySQL 5.7+ / MariaDB 10.3+
- PDO with prepared statements
- Bootstrap 5.3 + Bootstrap Icons
- Google Fonts (Plus Jakarta Sans)
- Session-based authentication

---

## 📁 Project Structure

```
phpapp/
├── assets/
│   ├── css/app.css          ← Custom styles
│   ├── js/app.js            ← Sidebar toggle, alerts, preview
│   └── img/no-photo.png     ← Placeholder image
│
├── auth/
│   ├── login.php            ← Login form
│   ├── login_process.php    ← Login POST handler
│   └── logout.php           ← Session destroy & redirect
│
├── config/
│   └── database.php         ← PDO connection + DB constants
│
├── dashboard/
│   └── index.php            ← Stats + recent employees
│
├── database/
│   └── database.sql         ← Full schema + seed data
│
├── employees/
│   ├── index.php            ← List employees
│   ├── create.php           ← Add employee form
│   ├── store.php            ← Create POST handler
│   ├── edit.php             ← Edit form
│   ├── update.php           ← Update POST handler
│   └── delete.php           ← Delete handler
│
├── helpers/
│   ├── auth.php             ← isLoggedIn(), flash helpers
│   ├── functions.php        ← e(), redirect(), flashAlert()
│   └── upload.php           ← uploadPhoto(), deletePhoto()
│
├── layouts/
│   ├── header.php           ← <head> + opening <body>
│   ├── sidebar.php          ← Left navigation
│   ├── navbar.php           ← Top bar
│   └── footer.php           ← Scripts + closing tags
│
├── middleware/
│   └── auth_middleware.php  ← requireLogin() guard
│
├── uploads/
│   └── employees/           ← Uploaded employee photos
│
├── users/
│   ├── index.php            ← List users
│   ├── create.php           ← Add user form
│   ├── store.php            ← Create POST handler
│   ├── edit.php             ← Edit form
│   ├── update.php           ← Update POST handler
│   └── delete.php           ← Delete handler
│
├── bootstrap.php            ← Constants + helper loader
├── index.php                ← Entry point (redirect)
└── README.md
```

---

## 🚀 Setup Guide

### Requirements

- XAMPP 8.x **or** Laragon (latest)
- PHP 8.0+
- MySQL / MariaDB

---

### Step 1 – Copy project files

**XAMPP:** place the `phpapp` folder in `C:\xampp\htdocs\`  
**Laragon:** place it in `C:\laragon\www\`

```
htdocs/
└── phpapp/
    ├── index.php
    └── ...
```

---

### Step 2 – Import the database

1. Open **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Click **Import** → choose `database/php_crud_app.sql`
3. Click **Go**

The database `php_crud_app` will be created with tables and sample data.

---

### Step 3 – Configure the database connection

Open `config/database.php` and update if needed:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'php_crud_app');
define('DB_USER', 'root');
define('DB_PASS', '');        // ← your MySQL password (empty by default on XAMPP)
```

---

### Step 4 – Set folder permissions

Make sure the uploads folder is writable:

```bash
# Linux / macOS
chmod -R 755 uploads/
```

On XAMPP / Laragon for Windows this is usually automatic.

---

### Step 5 – Open in browser

```
http://localhost/phpapp/
```

You will be redirected to the login page automatically.

---

## 🔑 Default Login Credentials

| Field    | Value           |
|----------|-----------------|
| Email    | admin@mail.com  |
| Password | admin123        |

> **Important:** Change the default password immediately after first login.

---

## 🔒 Security Features

| Feature | Implementation |
|---------|---------------|
| Password hashing | `password_hash()` with `PASSWORD_BCRYPT`, cost 12 |
| Password verification | `password_verify()` |
| SQL injection prevention | PDO prepared statements throughout |
| Session fixation prevention | `session_regenerate_id(true)` on login |
| Route protection | `auth_middleware.php` included at top of every protected page |
| File upload validation | Extension check + MIME type check via `finfo` |
| XSS prevention | `htmlspecialchars()` wrapper `e()` on all output |

---

## 📸 Photo Upload Rules

- **Allowed types:** `.jpg` / `.jpeg` only
- **Max size:** 300 KB
- **Validation:** file extension **and** real MIME type (via `finfo`)
- **Storage:** `uploads/employees/`
- **Naming:** `uniqid('emp_', true) . '.jpg'` (no collisions)


---

## 🛡 Troubleshooting

| Problem | Solution |
|---------|----------|
| Blank page | Enable PHP error display: `ini_set('display_errors', 1);` in `bootstrap.php` |
| DB connection error | Check credentials in `config/database.php` |
| Upload not working | Check `uploads/employees/` exists and is writable |
| Login loop | Clear browser cookies / session |
| BASE_URL wrong | Usually auto-detected; if broken, hardcode it in `bootstrap.php` |

---

## 📄 License

MIT – free to use and modify for personal or commercial projects.

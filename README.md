# Real Estate Valuation Management System

A full-stack web application for managing real estate valuations built with PHP 8, MySQL, HTML/CSS, and JavaScript.

---

## Features

| Feature | Details |
|---|---|
| Authentication | Register, login, logout with bcrypt passwords |
| Valuations CRUD | Add, edit, delete, view detail |
| Duplicate | One-click valuation duplication via AJAX |
| AJAX delete | Row removed without page reload, confirmation modal |
| Search & filter | Filter by client name, purpose, value basis; sort by date or name |
| Pagination | 10 records per page, page-number controls preserving filters |
| CSV export | Download current filtered view as CSV (UTF-8 BOM for Excel) |
| Print | Print single valuation or all valuations (auto-triggers print dialog) |
| Profile page | Edit name/email, change password |
| Activity log | Last 8 actions (added/updated/deleted/duplicated) on the dashboard |
| Upcoming widget | Next 5 viewings with Today/Tomorrow/N-days tags |
| Donut chart | Visual breakdown of valuations by purpose |
| Light / dark mode | Persisted in localStorage, zero flash on load |
| Bilingual UI | Slovenian (default) and English, toggled per session |
| i18n | All strings in `lang/sl.php` and `lang/en.php` via `__('key')` |
| 404 page | Custom error page, context-aware (nav shown if logged in) |
| Security headers | X-Content-Type-Options, X-Frame-Options, Referrer-Policy via .htaccess |

---

## Requirements

| Tool | Minimum version |
|---|---|
| PHP | 8.1 |
| MySQL | 8.0 |
| Web server | Apache 2.4+ / Nginx (or PHP built-in server for local dev) |

---

## Setup & Quick Start (Windows)

The easiest way to start is by **double-clicking** the `.bat` files directly in File Explorer. They automatically detect your XAMPP installation, start the MySQL server, and seed the database if needed.

### 1. Start and Initialize the Database

**Option A — Double-click (recommended):** Double-click `start_db.bat` in File Explorer.

**Option B — Command Prompt (`cmd`):**
```cmd
start_db.bat
```

**Option C — PowerShell:** PowerShell requires a `.\` prefix for local scripts:
```powershell
.\start_db.bat
```

> What it does: starts the MySQL/MariaDB server via XAMPP (stays running after the script exits), then creates and seeds the `real_estate_valuations` database if it doesn't exist.

---

### 2. Start the Development Web Server

**Option A — Double-click (recommended):** Double-click `start_server.bat` in File Explorer.

**Option B — Command Prompt (`cmd`):**
```cmd
start_server.bat
```

**Option C — PowerShell:**
```powershell
.\start_server.bat
```

> Opens the PHP built-in server at **http://127.0.0.1:8000** — visit that URL in your browser to use the app.

---

### ⚠️ PowerShell Note
PowerShell does **not** run scripts in the current directory without a `.\` prefix (this is a Windows security policy, not a bug). Always use `.\start_db.bat` instead of `start_db.bat` in PowerShell terminals.

---

## Manual Setup (Other OS)

If you are not on Windows or want to configure the services manually, follow these steps:

### 1. Clone & Position
```bash
git clone <repo-url>
cd real-estate-valuations
```

### 2. Import the Database
Ensure your MySQL server is running and import the database script:
```bash
mysql -u root -p < database.sql
```
*Or paste `database.sql` into phpMyAdmin → SQL tab.*

### 3. Configure DB Connection
Edit `includes/db.php` if you are using custom credentials:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'real_estate_valuations');
define('DB_USER', 'your_user');
define('DB_PASS', 'your_password');
```

### 4. Serve the Project
**Using PHP built-in server:**
```bash
php serve.php
```
Or with custom parameters:
```bash
php serve.php --host=0.0.0.0 --port=8080
```
Or raw PHP CLI command:
```bash
php -S localhost:8000 -t . router.php
```

---

## Demo credentials

| Field | Value |
|---|---|
| Email | `demo@example.com` |
| Password | `Demo1234!` |

---

## Project structure

```
/
├── api/
│   ├── delete_valuation.php     AJAX delete (JSON)
│   └── duplicate_valuation.php  AJAX duplicate (JSON)
├── assets/
│   ├── css/style.css            Design system — light/dark, pagination, widgets
│   └── js/app.js                Theme, AJAX modal, duplicate, toasts, validation
├── includes/
│   ├── auth.php                 Session helpers — requireLogin, loginUser, logout
│   ├── db.php                   PDO singleton
│   ├── functions.php            e(), __(), flash, ENUM maps, logActivity, paginate
│   └── partials/
│       ├── head.php             <head>, anti-FOUC script, fonts
│       ├── nav.php              Sticky nav, lang, theme, profile link
│       ├── footer.php           Footer + app.js
│       ├── delete_modal.php     AJAX delete confirmation dialog
│       └── valuation_form.php   Shared form (add + edit)
├── lang/
│   ├── sl.php                   Slovenian strings (default)
│   └── en.php                   English strings
├── 404.php                      Custom error page
├── dashboard.php                Table + filter + pagination + widgets + activity log
├── valuation_add.php            Add new valuation
├── valuation_edit.php           Edit existing valuation
├── valuation_detail.php         Single-record detail + print button
├── valuation_print.php          Print-all page (auto-prints on load)
├── profile.php                  Edit name/email + change password
├── register.php                 User registration
├── login.php                    User login
├── logout.php                   Session teardown
├── lang_switch.php              Sets session lang, redirects back
├── index.php                    Smart redirect
├── .htaccess                    404 routing, directory protection, security headers
└── database.sql                 Full schema: users, valuations, activity_log + seed
```

---

## Database schema

```
users          — id, first_name, last_name, email (unique), password, timestamps
valuations     — id, user_id (FK), client_name, client_address, purpose (ENUM),
                 value_basis (ENUM), value_premise (ENUM), first_viewing, timestamps
activity_log   — id, user_id (FK), action (ENUM), client_name, valuation_id, created_at
```

---

## Security

| Risk | Mitigation |
|---|---|
| SQL injection | PDO prepared statements everywhere |
| XSS | `e()` (htmlspecialchars) on all output |
| Password storage | bcrypt via `password_hash` / `password_verify` (cost 12) |
| Unauthorized access | `requireLogin()` guard + ownership check in every query |
| Session fixation | `session_regenerate_id(true)` on login |
| Open redirect | `lang_switch.php` rejects URLs with host/scheme |
| MIME sniffing | JSON API always sets `Content-Type: application/json` |
| Directory listing | `Options -Indexes` in .htaccess |
| Direct include access | RewriteRule blocks `/includes/` and `/lang/` URLs |
| Clickjacking | `X-Frame-Options: SAMEORIGIN` header |

---

## Suggested Git commit history

```bash
git init
git add .
git commit -m "Phase 1: project structure, DB schema, PDO, auth helpers"
git commit -m "Phase 2: design system, dark/light theme, i18n, register, login, logout"
git commit -m "Phase 3: dashboard, add/edit/delete valuations, AJAX delete endpoint"
git commit -m "Phase 4: search/filter/sort, CSV export, print, profile page"
git commit -m "Phase 5: pagination, activity log, upcoming widget, donut chart, duplicate, 404, .htaccess"
```

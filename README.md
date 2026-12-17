# Purok Events & Budget Tracker

A PHP and MySQL CRUD web application for managing community (Purok) events and tracking their allocated budgets and actual expenses. Built as a Final Project.

- **Subject / Course:** Web System And Technologies IT110  / BSIT 2
- **Section:** IPLS2
- **Instructor:** Mario B. Caday
- **Members:**
  - John Steven M. Almonte
  - Jude Ezekiel A. Oyan

---

## Features

- **Admin login and logout** with hashed passwords (`password_hash` / `password_verify`) and session protection on every page.
- **Create** a Purok event with its budget allocation.
- **Read**: dashboard list, event detail page, search (code, title, venue, coordinator), and status filter.
- **Update** event details, status, and actual expenses.
- **Delete** with a confirmation modal (JavaScript) and a POST-only server handler.
- **Budget dashboard**: total events, allocated budget, actual expenses, remaining funds, and a utilization bar.
- **Live budget preview** on the create and edit forms (JavaScript).
- **PHP server-side validation** with clear error and success messages.
- **SQL injection protection** using PDO prepared statements, and **XSS protection** using `htmlspecialchars`.

---

## Requirements

| Requirement | Details |
|---|---|
| PHP | 8.0 or higher with the `pdo_mysql` extension (enabled by default in XAMPP) |
| MySQL / MariaDB | MySQL 5.7+ or MariaDB 10.3+ |
| Web server | Apache (XAMPP) or the PHP built-in server |
| Browser | Latest Chrome, Edge, or Firefox |
| Database tool | phpMyAdmin (included in XAMPP) or MySQL CLI |

---

## Installation and Setup

### Option A: XAMPP (Apache)

1. Copy the project folder to `C:\xampp\htdocs\purok-events-tracker`.
2. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
3. Open `http://localhost/phpmyadmin`.
4. Click **Import**, choose `sql/purok_events_db.sql`, then click **Go**.
   This automatically creates the `purok_events_db` database, the `purok_events` and `users` tables, and sample data.
5. Check the database settings in `config/db.php`:

   ```php
   $host     = '127.0.0.1';
   $dbname   = 'purok_events_db';
   $username = 'root';
   $password = '';
   ```

   Change these if your MySQL setup is different.
6. Open `http://localhost/purok-events-tracker/login.php` in your browser.

### Option B: PHP built-in server

1. Make sure MySQL is running and `sql/purok_events_db.sql` has been imported.
2. Open a terminal in the project folder and run:

   ```
   php -S localhost:8000
   ```
3. Open `http://localhost:8000/login.php`.

### Demo Account

| Username | Password |
|---|---|
| `admin` | `admin123` |

---

## Database Structure

**Database:** `purok_events_db`

### Table: `purok_events`

| Field | Type | Notes |
|---|---|---|
| `event_id` | INT, AUTO_INCREMENT | **Primary key** |
| `event_code` | VARCHAR(30) | NOT NULL, **UNIQUE** (e.g., `EVT-2026-001`) |
| `event_title` | VARCHAR(150) | NOT NULL |
| `category` | VARCHAR(60) | NOT NULL |
| `event_date` | DATE | NOT NULL |
| `venue` | VARCHAR(120) | NOT NULL |
| `coordinator` | VARCHAR(100) | NOT NULL |
| `contact_no` | VARCHAR(20) | NOT NULL |
| `allocated_budget` | DECIMAL(12,2) | NOT NULL, default 0.00 |
| `actual_expense` | DECIMAL(12,2) | NOT NULL, default 0.00 |
| `status` | ENUM | `Planned`, `Ongoing`, `Completed`, `Cancelled` |
| `remarks` | TEXT | Optional budget breakdown and notes |
| `created_at` | TIMESTAMP | Defaults to the current time |

### Table: `users`

| Field | Type | Notes |
|---|---|---|
| `user_id` | INT, AUTO_INCREMENT | **Primary key** |
| `username` | VARCHAR(50) | NOT NULL, **UNIQUE** |
| `full_name` | VARCHAR(100) | NOT NULL |
| `password_hash` | VARCHAR(255) | bcrypt hash |
| `role` | VARCHAR(30) | Default `admin` |
| `created_at` | TIMESTAMP | Defaults to the current time |

---

## Project Structure

```
purok-events-tracker/
├── assets/
│   ├── css/style.css        # Styling and layout
│   └── js/app.js            # Delete modal and live budget preview
├── config/
│   └── db.php               # PDO database connection
├── includes/
│   ├── auth_check.php       # Session guard (redirects to login)
│   ├── header.php           # Shared navigation bar
│   └── footer.php           # Shared footer and delete modal
├── sql/
│   └── purok_events_db.sql  # Database export (schema and sample data)
├── screenshots/             # CRUD flow screenshots
├── index.php                # Dashboard, list, search, and filter (Read)
├── create.php               # Add new event (Create)
├── view.php                 # Event details (Read)
├── edit.php                 # Update event (Update)
├── delete.php               # Delete handler, POST only (Delete)
├── login.php                # Admin login
├── logout.php               # Ends the session
└── README.md
```

---

## How It Works (PHP and MySQL Flow)

1. The browser sends a request to a PHP page (for example, `create.php`).
2. `includes/auth_check.php` checks the session. If the user is not logged in, they are redirected to `login.php`.
3. `config/db.php` opens a PDO connection to MySQL.
4. On form submission, PHP trims and validates every field on the server (required fields, lengths, date format, contact number format, non-negative budgets, allowed category and status values, and a unique event code).
5. If validation passes, a **prepared statement** inserts or updates the record. Otherwise the form is shown again with the error messages and the previously entered values.
6. After a successful action, a success message is stored in the session and the user is redirected to `index.php`, where the message is displayed once.
7. Delete is only accepted through POST. JavaScript shows a confirmation modal first, then submits the form to `delete.php`.

---

## Validation Rules

| Field | Rule |
|---|---|
| Event Code | Required, max 30 characters, must be unique |
| Event Title | Required, max 150 characters |
| Category / Status | Must be one of the allowed values |
| Event Date | Required, valid `YYYY-MM-DD` date |
| Venue | Required, max 120 characters |
| Coordinator | Required, max 100 characters |
| Contact No. | Required, 7 to 20 characters (digits, `+`, `-`, spaces) |
| Allocated Budget / Actual Expense | Numeric, not negative, max 99,999,999.99 |

---

## Screenshots

| | |
|---|---|
| **Login** ![Login](screenshots/01-login.png) | **Dashboard** ![Dashboard](screenshots/02-dashboard.png) |
| **Create form** ![Create](screenshots/03-create-form.png) | **Validation errors** ![Errors](screenshots/04-create-validation-error.png) |
| **Create success** ![Created](screenshots/05-create-success.png) | **View details** ![View](screenshots/06-view-details.png) |
| **Edit form** ![Edit](screenshots/07-edit-form.png) | **Edit success** ![Updated](screenshots/08-edit-success.png) |
| **Delete confirmation** ![Delete modal](screenshots/09-delete-confirm-modal.png) | **Delete success** ![Deleted](screenshots/10-delete-success.png) |
| **Search and filter** ![Search](screenshots/11-search-filter.png) | |

---

## Troubleshooting

| Problem | Fix |
|---|---|
| "Database Connection Failed" | Start MySQL and check the credentials in `config/db.php`. |
| Unknown database `purok_events_db` | Import `sql/purok_events_db.sql` in phpMyAdmin. |
| Page is unstyled | Make sure `assets/css/style.css` exists and you opened the site through the server URL, not by double-clicking a file. |
| Cannot log in | Re-import the SQL file, then use `admin` / `admin123`. |

---

## Credits

Developed by John Steven M. Almonte/Jude Ezekiel A. Oyan for  Web System And Technologies IT110, CSUCC, 2026.

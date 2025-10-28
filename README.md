# Employee Information System

Simple PHP/MySQL employee management app intended for use with XAMPP (Apache + MySQL).

---

## Quick overview

This project provides a minimal admin interface to add, edit, list and delete employees. Authentication is session-based and the admin login stores a session variable named `$_SESSION['admin']`.

Files of interest
- `index.php` — Dashboard (shows totals and recent hires)
- `dashboard.php` — Alternate dashboard view
- `employees.php` — Manage employees (list, delete)
- `employee_list.php` — Employee list (alternate layout)
- `add_employee.php` / `save_employee.php` — Add employee flow
- `edit_employee.php` — Edit employee
- `delete_employee.php` — (if present) deletion helper
- `login.php`, `logout.php` — Auth
- `db_connect.php` — Database connection (used by pages)

---

## Prerequisites
- Windows with XAMPP installed and running (Apache + MySQL)
- A MySQL database named `employee_db` (or update `db_connect.php` with your DB name)
- PHP 7.x/8.x compatible

---

## Database schema (example)

The code expects an `employees` table with at least the following columns. Adjust if your schema differs.

```sql
CREATE TABLE employees (
  id INT AUTO_INCREMENT PRIMARY KEY,
  first_name VARCHAR(100),
  last_name VARCHAR(100),
  email VARCHAR(255),
  position VARCHAR(150),
  department VARCHAR(100),
  date_hired DATE
);

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
);
```

Note: This project previously referenced other column names such as `name`, `fullname`, or `created_at`. The working code has been updated to use `first_name`, `last_name`, and `date_hired`.

---

## How to run locally
1. Start XAMPP control panel and start Apache + MySQL.
2. Import the database schema (use phpMyAdmin at http://localhost/phpmyadmin or mysql CLI).
3. Place the project folder inside the XAMPP `htdocs` directory (already done if you're working in `c:\xampp\htdocs\employee_system`).
4. Open browser and visit:
   - Login: `http://localhost/employee_system/login.php`
   - Dashboard: `http://localhost/employee_system/index.php`
   - Manage Employees: `http://localhost/employee_system/employees.php`

Default login: create a row in `admin` table (password hashed with MD5) or use the CLI to insert one.

---

## Changes I made (recent)
- Replaced multiple disparate session checks and nonexistent includes (`config.php`) by using a consistent `$_SESSION['admin']` check and `db_connect.php` include on pages.
- Standardized queries to use `first_name` and `last_name` where appropriate.
- Fixed SQL errors caused by referencing nonexistent columns (`name`, `fullname`, `created_at`).
- Updated `edit_employee.php` to update `first_name` and `last_name` instead of writing a `name` column.
- Dashboard now computes the "Active Department" by selecting the most common `department` value.
- Centered the "Manage Employees" page heading and the Add button per UI request.

---

## Security & recommended improvements
- Use prepared statements (mysqli prepared statements or PDO) for all SQL operations to avoid SQL injection. Currently some queries are constructed by concatenation.
- Move DB credentials to a single `config.php` (or keep `db_connect.php`) and ensure it's not accessible publicly.
- Convert destructive actions (delete) from GET to POST and add basic CSRF protection.
- Do not use MD5 for password storage in production. Use `password_hash()` and `password_verify()`.
- Centralize header/navigation and session checks into a shared include (e.g., `header.php`) to avoid duplicated logic.

---

## Testing checklist
- [ ] Start XAMPP services
- [ ] Log in through `login.php` and confirm `$_SESSION['admin']` is set
- [ ] Visit `employees.php` and verify employee rows are visible
- [ ] Edit an employee via `edit_employee.php?id=<id>` and ensure updates persist
- [ ] Delete an employee and verify the list is updated
- [ ] Confirm Dashboard shows correct totals and active department

---

If you want, I can:
- Add a `header.php` include to centralize session & nav.
- Convert delete links to POST with CSRF tokens.
- Convert all SQL to prepared statements (safe-by-default).

If anything in this README is out-of-date with your current schema or you prefer different column names, tell me and I'll adapt the code and docs.

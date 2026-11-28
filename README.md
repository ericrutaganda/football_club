# Online Football Club Management System

**Student:** Rutaganda Eric
**Registration number:** 224005830

A PHP/MySQL application for managing a single football club. Managers maintain club data and staff accounts; staff can view players, fixtures and training schedules and record training attendance.

## Architecture

The application uses a small MVC-inspired structure. `index.php` routes requests to controllers, controllers validate requests and enforce access rules, models run prepared PDO queries, and views render the interface. Shared session, CSRF, escaping and authorization helpers live in `helpers/functions.php`.

The `users` table stores manager/staff accounts and active status. Players, matches and training sessions are independent club records. Training sessions store focus areas and attendance counts. `activity_logs` keeps records of manager/staff actions. There are no account-to-player or match-to-training relationships.

## Requirements

- PHP 8.0+ with PDO MySQL
- MySQL or MariaDB
- Apache (XAMPP supported)

## Installation

1. Place the project at `C:\xampp\htdocs\football_club`.
2. Start Apache and MySQL from the XAMPP control panel.
3. Configure `DB_HOST`, `DB_NAME`, `DB_USER`, and `DB_PASS` in `config/config.php`. The database account needs permission to create the database if it does not exist.
4. Open `http://localhost/football_club/install.php`. The installer creates the configured database when missing, creates or upgrades the tables, migrates existing `admin` roles to `manager`, and creates the initial manager if none exists. Alternatively, create the database manually first if your MySQL account lacks `CREATE DATABASE` permission.
5. Save the generated initial password displayed by the installer. It is not stored in plain text and is only displayed once. Sign in at `http://localhost/football_club/` and change it.
6. Optionally import `schema.sql` and `seed.sql` into the database for the schema and sample football records. The seed contains demo players, a match and training session, but no account or password.
7. Delete or rename `install.php` after setup.

For an existing installation, run the installer once to migrate the role, account status, training focus/attendance, and activity-log fields. The first upgrade from the earlier schema rotates the initial manager password and displays a generated one-time replacement; later installer runs preserve credentials.

## Features

- Sign-in by username or email, secure `password_hash()`/`password_verify()` handling, session ID regeneration and CSRF-protected sign-out.
- Manager-only staff account creation, editing, temporary password reset, and activation/deactivation. Positions are chosen from a dropdown; temporary passwords require at least 8 characters with uppercase, lowercase, a number, and a symbol. Delete deactivates the account while preserving its record. Deactivated users are denied login and their active sessions are expired on the next request.
- Manager-only create, update and delete for players, matches and training sessions. Staff have read-only access to these directories and can record attendance.
- Player search and position filters for goalkeeper, right back, centre back, left back, defensive and central midfield, left winger, centre forward and right winger. Existing broader position values remain supported for older player records.
- Match scores/results and scheduled/completed/cancelled status.
- Role-specific dashboards: managers see club totals and management shortcuts; staff see squad and fixture totals, read-only shortcuts and upcoming training sessions.
- Prepared PDO statements, server-side validation, escaped output and role checks in controllers (not only hidden UI controls).
- Responsive football-themed interface using the project's local CSS and JavaScript.

## Routes

| Route | Access | Purpose |
| --- | --- | --- |
| `index.php?route=login` | Public | Sign in |
| `index.php?route=logout` | Signed in, POST | Sign out |
| `index.php?route=dashboard` | Signed in | Role-aware dashboard |
| `index.php?route=account/password` | Signed in | Change own password |
| `index.php?route=users` | Manager | Search and list staff accounts |
| `index.php?route=users/form` | Manager | Create/edit staff details and set/reset password |
| `index.php?route=users/save` | Manager, POST | Save staff account |
| `index.php?route=users/delete` | Manager, POST | Deactivate staff account without deleting its record |
| `index.php?route=players` | Signed in | View, search and filter squad |
| `index.php?route=players/form` | Manager | Add/edit a player |
| `index.php?route=players/save` | Manager, POST | Save a player |
| `index.php?route=players/delete` | Manager, POST | Delete a player |
| `index.php?route=matches` | Signed in | View, search and filter matches |
| `index.php?route=matches/form` | Manager | Schedule/edit a match/result |
| `index.php?route=matches/save` | Manager, POST | Save a match |
| `index.php?route=matches/delete` | Manager, POST | Delete a match |
| `index.php?route=trainings` | Signed in | View/search training sessions |
| `index.php?route=trainings/form` | Manager | Schedule/edit a training session |
| `index.php?route=trainings/save` | Manager, POST | Save a training session |
| `index.php?route=trainings/delete` | Manager, POST | Delete a training session |
| `index.php?route=trainings/attendance` | Signed in, POST | Record training attendance |
| `index.php?route=api/summary` | Signed in | Read-only JSON record counts |

All state-changing forms require a valid CSRF token. Staff-only restrictions are also checked by the server for every management route.

## Validation and testing

Run PHP syntax checks on Windows with XAMPP PHP:

```powershell
Get-ChildItem -Path . -Recurse -Filter *.php | ForEach-Object { & C:\xampp\php\php.exe -l $_.FullName }
```

See [TEST_PLAN.md](TEST_PLAN.md) for a manual acceptance plan with expected results. CRUD and database migration tests should be run against a disposable database before production use.

Set `APP_DEBUG` to `true` only for local troubleshooting; leave it `false` for normal use.

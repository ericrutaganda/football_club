# Manual Test Plan

Run against a disposable `football_club` database after installation. Create one manager and at least one active and one inactive staff account. Confirm each result before marking a case **Pass**.

| # | Test | Expected result |
| --- | --- | --- |
| 1 | Sign in as manager with username, then sign out and sign in with email. | Both sign-ins succeed; POST sign-out ends the session. |
| 2 | Submit an incorrect password or sign in as an inactive staff account. | Sign-in is rejected without disclosing whether the username exists. |
| 3 | As manager, create a staff account with a valid username, email, dropdown position and strong 8+ character temporary password. | Position is saved and displayed; account can sign in with the temporary password. |
| 4 | Create staff with a duplicate username/email, invalid title, or password lacking uppercase, lowercase, number, symbol, or 8 characters. | Form is rejected with a visible validation message; no account is created. |
| 5 | Edit a staff username/email, reset its password, then sign in using the new password. | Updated details are saved and the old password no longer works. |
| 6 | Deactivate a staff account, attempt login, and deactivate an account with an active session. | Login is rejected; the existing session is redirected to login on its next request. |
| 7 | As staff, open `users`, `players/form`, `matches/form`, and `trainings/form` routes directly. | Manager-only routes return HTTP 403; directory pages remain readable. |
| 8 | As staff, submit a player/match/training create, edit or delete request with a valid CSRF token. | Server rejects the operation with HTTP 403 and data remains unchanged. |
| 9 | As manager, create, search, position-filter, edit and delete a player. | The position selector offers the nine distinct squad roles; older position values remain editable and filterable. Search/filter return expected players; changes persist; delete requires confirmation. |
| 10 | Schedule a match, add both scores and mark it completed; search and filter it. | Fixture and result display correctly and status filters work. |
| 11 | Create/edit a training session with a focus area and record attendance as staff. | Focus, schedule and attendance count persist and display in the training list. |
| 12 | Submit a negative or non-integer attendance count, partial match scores, or invalid date. | Server rejects invalid input and leaves stored data unchanged. |
| 13 | Submit any management form without a valid CSRF token. | Request is rejected with HTTP 419 and no database change. |
| 14 | Add/update/delete a player, match, training session or staff account. | The corresponding action is recorded in `activity_logs`. |
| 15 | Sign in as manager and staff at desktop, tablet and mobile viewport widths; follow each dashboard shortcut. | Manager sees management shortcuts, club totals and activity; staff sees read-only shortcuts and upcoming training. Navigation and cards remain usable without page overflow; tables scroll horizontally when needed. |
| 16 | Run the installer against an existing database with legacy `admin` roles and no account status column. | Role is migrated to `manager`; status/focus/attendance/activity columns are available; a one-time replacement manager password is generated. |
| 17 | Run the installer with `DB_NAME` set to a database that does not exist. | Installer creates the database, all application tables and the initial manager with a generated one-time password. |
| 18 | Use Delete on a staff row and inspect the row in MySQL. | The table shows the account as inactive, login is denied, and the database row remains present. |

## Automated checks completed in this change

- PHP syntax validation for all application `.php` files.
- Static checks for route registrations, role guards, schema/migration fields and linked views.

Database-backed acceptance cases above still require a configured MySQL/XAMPP instance to execute.

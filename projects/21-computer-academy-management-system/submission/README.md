# Computer Academy Management System — Project 21

## Project summary
A responsive PHP/MySQL academy MVP for courses, batches, students, admissions, fees, attendance, assessments, reports and role-based dashboards. All records are fictional.

## Requirements
- PHP 8.1+ with PDO MySQL
- MySQL/MariaDB
- XAMPP or equivalent
- Modern browser

## Installation
1. Copy `source-code/` to XAMPP `htdocs/computer-academy`.
2. Start Apache and MySQL.
3. Import `database/database.sql` via phpMyAdmin or `mysql -u root -p < database/database.sql`.
4. Edit `source-code/config.php` if MySQL host/user/password differ.
5. Open `http://localhost/computer-academy/index.php?page=login`.

## Demo credentials
- Admin: `admin@academy.test` / `Admin123!`
- Receptionist: `reception@academy.test` / `Staff123!`
- Instructor: `instructor@academy.test` / `Staff123!`

Change demo passwords before public deployment.

## Roles
- Admin: full system and reports.
- Receptionist: courses, batches, students, admissions and fees.
- Instructor: assigned-batch attendance and assessments.

## Acceptance checks
- Capacity 2 batch rejects a third admission.
- Duplicate attendance/date is rejected.
- Marks above assessment maximum are rejected.
- 5,000 agreed fee less 3,000 paid leaves 2,000.
- Unauthorized role access is denied.

## Security
PDO prepared statements, password_hash/password_verify, secure session cookies, CSRF checks, server-side validation and output escaping are used. Enable HTTPS and restrict database privileges for production.

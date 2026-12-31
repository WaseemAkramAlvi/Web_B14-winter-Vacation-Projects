# Software Requirements Specification

## 1. Purpose
Computer Academy Management System (Project 21) manages academy courses, batches, admissions, attendance, fee payments, assessments and reports.

## 2. Users and access
- Admin: full system, reporting and authorization.
- Receptionist: courses, batches, students, admissions and fees.
- Instructor: assigned-batch attendance and assessments.

## 3. Functional requirements
FR-01 Users authenticate with secure password verification and role authorization.
FR-02 Admin manages courses, batches, instructors, students and reporting.
FR-03 Courses contain name, duration, fee and active status.
FR-04 Batches contain code, course, instructor, dates and capacity.
FR-05 Admissions preserve agreed course fee and reject duplicate enrollment/full batches.
FR-06 Assigned instructors mark one attendance status per enrollment/date.
FR-07 Receptionists record partial payments and show balances.
FR-08 Assessments have maximum marks; authorized results cannot exceed maximum.
FR-09 Search and filter student/batch/status/fee records.
FR-10 Dashboard alerts show outstanding fees and operational status.
FR-11 Admin reports show admissions, attendance and assessment results and print.

## 4. Data rules
- Primary keys are auto-increment integers.
- Unique: user email, student number, course name, batch code, receipt number.
- Enrollment duplicate key: student + batch.
- Attendance unique key: enrollment + date.
- Result unique key: assessment + enrollment.
- Fee payments cannot exceed agreed fee.
- Linked transaction history is preserved.

## 5. Non-functional requirements
- Responsive Bootstrap UI.
- PDO prepared statements, output escaping, CSRF checks and server-side validation.
- Password hash/verify and secure session cookies.
- Normalized MySQL schema and modular PHP components.
- Pagination/search for long lists where practical.
- Error handling without exposing database details.
- Installation and backup documentation.

## 6. Acceptance tests
AT-01 Capacity 2 batch rejects third enrollment.
AT-02 Duplicate attendance/date is rejected.
AT-03 45/50 accepted; 51/50 rejected.
AT-04 5,000 fee less 3,000 payment leaves 2,000.
AT-05 Unauthorized role access is denied.

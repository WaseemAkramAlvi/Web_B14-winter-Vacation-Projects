# User Manual

## Sign in
Open `index.php?page=login`. Use one of the demo credentials in the submission README.

## Admin
Use Dashboard for statistics and outstanding fee alerts. Courses, Batches, Students, Admissions, Fees, Attendance, Assessments and Reports are available.

## Receptionist
1. Create/select a course and batch.
2. Register a student.
3. Enroll the student in a batch.
4. Record fee payments.
5. Review balance and status.

## Instructor
1. Sign in with the instructor account.
2. Open Attendance and select an assigned batch/date.
3. Mark Present, Absent or Late.
4. Open Assessments and create/select an assessment.
5. Enter marks within maximum marks.

## Reports
Admin opens Reports and selects Print report for a print-friendly view.

## Validation behavior
- Full batches reject new enrollment.
- Duplicate student/batch enrollment is rejected.
- Duplicate attendance/date is rejected.
- Marks above maximum are rejected.
- Payments above outstanding balance are rejected.
- Unauthorized roles receive access denied.

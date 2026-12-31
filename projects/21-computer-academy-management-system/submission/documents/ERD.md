# Entity Relationship Diagram

```text
users 1 ──0..1 instructors
users (admin/receptionist/instructor)

courses 1 ──* batches
instructors 1 ──* batches
courses 1 ──* batches

students 1 ──* enrollments * ──1 batches
batches 1 ──* assessments
enrollments 1 ──* attendance
enrollments 1 ──* payments
assessments 1 ──* results * ──1 enrollments
```

## Key relationships
- `instructors.user_id` → `users.id` (nullable, unique).
- `batches.course_id` → `courses.id`.
- `batches.instructor_id` → `instructors.id`.
- `enrollments.student_id` → `students.id`.
- `enrollments.batch_id` → `batches.id`.
- `attendance.enrollment_id` → `enrollments.id`.
- `payments.enrollment_id` → `enrollments.id`.
- `assessments.batch_id` → `batches.id`.
- `results.assessment_id` → `assessments.id`.
- `results.enrollment_id` → `enrollments.id`.

## Composite business keys
- `enrollments(student_id,batch_id)` unique.
- `attendance(enrollment_id,date)` unique.
- `results(assessment_id,enrollment_id)` unique.

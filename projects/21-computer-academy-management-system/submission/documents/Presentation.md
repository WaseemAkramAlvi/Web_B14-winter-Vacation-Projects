# Computer Academy Management System
## Project 21

## Problem
Vocational academies need one system for admissions, batch allocation, attendance, fee collection, assessments and reports.

## Solution
Role-based responsive PHP/MySQL MVP with fictional demo data.

## Roles
- Admin: full system and reports.
- Receptionist: courses, batches, students, admissions and fees.
- Instructor: assigned-batch attendance and assessments.

## Workflow
Course → Batch → Student → Admission → Fee → Attendance → Assessment → Report

## Business rules
- Capacity enforced.
- Duplicate enrollment rejected.
- Duplicate attendance/date rejected.
- Marks cannot exceed maximum.
- Payments cannot exceed balance.
- Assigned instructor authorization enforced.

## Security
PDO prepared statements, password_hash/password_verify, CSRF, secure session cookies, output escaping and server-side validation.

## Demonstration
Login → dashboard → admission → fee → attendance → assessment → report.

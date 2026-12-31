CREATE DATABASE IF NOT EXISTS computer_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE computer_academy;

CREATE TABLE users (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('admin','receptionist','instructor') NOT NULL,
 active BOOLEAN NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE students (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_no VARCHAR(30) NOT NULL UNIQUE,
 name VARCHAR(100) NOT NULL,
 phone VARCHAR(30) NOT NULL DEFAULT '',
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_students_name(name)
) ENGINE=InnoDB;

CREATE TABLE instructors (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id INT UNSIGNED NULL UNIQUE,
 name VARCHAR(100) NOT NULL,
 active BOOLEAN NOT NULL DEFAULT 1,
 CONSTRAINT fk_instructor_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE courses (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL UNIQUE,
 duration VARCHAR(50) NOT NULL,
 fee DECIMAL(10,2) NOT NULL CHECK(fee>=0),
 active BOOLEAN NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE batches (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 course_id INT UNSIGNED NOT NULL,
 instructor_id INT UNSIGNED NOT NULL,
 batch_code VARCHAR(30) NOT NULL UNIQUE,
 start_date DATE NOT NULL,
 end_date DATE NOT NULL,
 capacity INT UNSIGNED NOT NULL CHECK(capacity>0),
 active BOOLEAN NOT NULL DEFAULT 1,
 CONSTRAINT fk_batch_course FOREIGN KEY(course_id) REFERENCES courses(id),
 CONSTRAINT fk_batch_instructor FOREIGN KEY(instructor_id) REFERENCES instructors(id),
 INDEX idx_batch_dates(start_date,end_date)
) ENGINE=InnoDB;

CREATE TABLE enrollments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id INT UNSIGNED NOT NULL,
 batch_id INT UNSIGNED NOT NULL,
 enrolled_on DATE NOT NULL,
 agreed_fee DECIMAL(10,2) NOT NULL CHECK(agreed_fee>=0),
 status ENUM('active','completed','cancelled') NOT NULL DEFAULT 'active',
 UNIQUE KEY uq_student_batch(student_id,batch_id),
 CONSTRAINT fk_enrollment_student FOREIGN KEY(student_id) REFERENCES students(id),
 CONSTRAINT fk_enrollment_batch FOREIGN KEY(batch_id) REFERENCES batches(id),
 INDEX idx_enrollment_status(status)
) ENGINE=InnoDB;

CREATE TABLE attendance (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 enrollment_id INT UNSIGNED NOT NULL,
 date DATE NOT NULL,
 status ENUM('present','absent','late') NOT NULL,
 UNIQUE KEY uq_attendance(enrollment_id,date),
 CONSTRAINT fk_attendance_enrollment FOREIGN KEY(enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE payments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 enrollment_id INT UNSIGNED NOT NULL,
 amount DECIMAL(10,2) NOT NULL CHECK(amount>0),
 paid_on DATE NOT NULL,
 receipt_no VARCHAR(40) NOT NULL UNIQUE,
 CONSTRAINT fk_payment_enrollment FOREIGN KEY(enrollment_id) REFERENCES enrollments(id)
) ENGINE=InnoDB;

CREATE TABLE assessments (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 batch_id INT UNSIGNED NOT NULL,
 title VARCHAR(100) NOT NULL,
 max_marks DECIMAL(7,2) NOT NULL CHECK(max_marks>0),
 CONSTRAINT fk_assessment_batch FOREIGN KEY(batch_id) REFERENCES batches(id)
) ENGINE=InnoDB;

CREATE TABLE results (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 assessment_id INT UNSIGNED NOT NULL,
 enrollment_id INT UNSIGNED NOT NULL,
 marks DECIMAL(7,2) NOT NULL CHECK(marks>=0),
 UNIQUE KEY uq_result(assessment_id,enrollment_id),
 CONSTRAINT fk_result_assessment FOREIGN KEY(assessment_id) REFERENCES assessments(id) ON DELETE CASCADE,
 CONSTRAINT fk_result_enrollment FOREIGN KEY(enrollment_id) REFERENCES enrollments(id)
) ENGINE=InnoDB;

INSERT INTO users(name,email,password_hash,role) VALUES
('System Admin','admin@academy.test','$2y$10$AKQYD2G7USnf77DAmrlfOubmoD23C.nhGxhQ8XNleN73OUyumq4BS','admin'),
('Demo Receptionist','reception@academy.test','$2y$10$cfhRt92V..5b3nHO3FF.7elIC9vtH8jmEKZX7QTvNYz2Kz0ITNOz2','receptionist'),
('Demo Instructor','instructor@academy.test','$2y$10$cfhRt92V..5b3nHO3FF.7elIC9vtH8jmEKZX7QTvNYz2Kz0ITNOz2','instructor');

INSERT INTO instructors(user_id,name) VALUES
(NULL,'Fictional Instructor A'),(3,'Fictional Instructor B'),(NULL,'Fictional Instructor C');
INSERT INTO courses(name,duration,fee) VALUES
('Web Design','3 months',5000),('Office Applications','2 months',3000),('Graphic Design','4 months',7000),('Programming Basics','3 months',6000),('Networking Essentials','3 months',6500);
INSERT INTO batches(course_id,instructor_id,batch_code,start_date,end_date,capacity) VALUES
(1,1,'WD-2026-A','2026-01-10','2026-04-10',2),(2,2,'OA-2026-A','2026-02-01','2026-04-01',15),(3,3,'GD-2026-A','2026-03-01','2026-07-01',12),(4,1,'PB-2026-A','2026-04-01','2026-07-01',15),(5,2,'NE-2026-A','2026-05-01','2026-08-01',15);
INSERT INTO students(student_no,name,phone) VALUES
('STU-001','Fictional Student One','0300-0000001'),('STU-002','Fictional Student Two','0300-0000002'),('STU-003','Fictional Student Three','0300-0000003'),('STU-004','Fictional Student Four','0300-0000004'),('STU-005','Fictional Student Five','0300-0000005');
INSERT INTO enrollments(student_id,batch_id,enrolled_on,agreed_fee,status) VALUES
(1,1,'2026-01-05',5000,'active'),(2,1,'2026-01-05',5000,'active'),(3,2,'2026-01-20',3000,'completed'),(4,3,'2026-02-20',7000,'active'),(5,4,'2026-03-20',6000,'cancelled');
INSERT INTO payments(enrollment_id,amount,paid_on,receipt_no) VALUES
(1,3000,'2026-01-05','RCT-DEMO-001'),(2,5000,'2026-01-06','RCT-DEMO-002'),(3,3000,'2026-01-20','RCT-DEMO-003'),(4,2000,'2026-02-20','RCT-DEMO-004');
INSERT INTO attendance(enrollment_id,date,status) VALUES
(1,'2026-01-12','present'),(1,'2026-01-13','absent'),(2,'2026-01-12','present'),(3,'2026-02-02','late');
INSERT INTO assessments(batch_id,title,max_marks) VALUES
(1,'HTML & CSS Quiz',50),(1,'Final Project',100),(2,'Office Skills Test',50);
INSERT INTO results(assessment_id,enrollment_id,marks) VALUES
(1,1,45),(1,2,38),(2,1,88),(3,3,42);

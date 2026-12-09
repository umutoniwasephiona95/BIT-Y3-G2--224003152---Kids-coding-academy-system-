-- Online Kids Coding Academy System - schema (MySQL 8 / MariaDB 10.4+, InnoDB, 3NF)
CREATE DATABASE IF NOT EXISTS kids_academy CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kids_academy;

DROP TABLE IF EXISTS enrolments;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
  user_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username      VARCHAR(50)  NOT NULL UNIQUE,
  email         VARCHAR(120) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role          ENUM('admin','instructor') NOT NULL DEFAULT 'instructor',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE courses (
  course_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title         VARCHAR(120) NOT NULL,
  age_group     ENUM('5-7','8-10','11-13','14-17') NOT NULL,
  description   TEXT NOT NULL,
  instructor_id INT UNSIGNED NOT NULL,
  CONSTRAINT fk_courses_instructor FOREIGN KEY (instructor_id)
    REFERENCES users(user_id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE students (
  student_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  full_name    VARCHAR(100) NOT NULL,
  dob          DATE NOT NULL,
  parent_phone VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE enrolments (
  enrolment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  course_id    INT UNSIGNED NOT NULL,
  student_id   INT UNSIGNED NOT NULL,
  enrolled_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  progress_pct TINYINT UNSIGNED NOT NULL DEFAULT 0,
  CONSTRAINT uq_enrolment UNIQUE (course_id, student_id),
  CONSTRAINT chk_progress CHECK (progress_pct BETWEEN 0 AND 100),
  CONSTRAINT fk_enrol_course  FOREIGN KEY (course_id)  REFERENCES courses(course_id)  ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_enrol_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE ON UPDATE CASCADE ) ENGINE=InnoDB;

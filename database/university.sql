-- =====================================================
-- University Teacher-Student Management System
-- Database Schema
-- =====================================================

CREATE DATABASE IF NOT EXISTS university
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE university;

-- =====================================================
-- Table: teachers
-- =====================================================
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;

CREATE TABLE teachers (
    teacher_id   VARCHAR(20)  NOT NULL,
    full_name    VARCHAR(100) NOT NULL,
    email        VARCHAR(100) NOT NULL,
    department   VARCHAR(100) NOT NULL,
    designation  VARCHAR(100) NOT NULL,
    password     VARCHAR(255) NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (teacher_id),
    UNIQUE KEY uq_teacher_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Table: students
-- =====================================================
CREATE TABLE students (
    student_id   VARCHAR(20)  NOT NULL,
    full_name    VARCHAR(100) NOT NULL,
    email        VARCHAR(100) NOT NULL,
    phone        VARCHAR(20)  NOT NULL,
    department   VARCHAR(100) NOT NULL,
    semester     VARCHAR(20)  NOT NULL,
    teacher_id   VARCHAR(20)  NOT NULL,
    password     VARCHAR(255) NOT NULL,
    created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (student_id),
    UNIQUE KEY uq_student_email (email),
    CONSTRAINT fk_student_teacher
        FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- Optional: sample teacher for quick testing
-- Password for the sample teacher below is: Teacher@123
-- (hash generated with PHP password_hash, bcrypt)
-- =====================================================
-- INSERT INTO teachers (teacher_id, full_name, email, department, designation, password)
-- VALUES ('T001', 'Dr. Sample Teacher', 'sample.teacher@university.edu', 'Computer Science',
-- 'Associate Professor', '$2y$10$examplehashexamplehashexamplehashexamplehashexample');

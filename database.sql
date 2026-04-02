-- ============================================================
--  EduFeedback Platform  –  MySQL Schema
--  Assignment #58 · Student: WAMBA KAMOLACK EDDY JEFFERSON
-- ============================================================

CREATE DATABASE IF NOT EXISTS edufeedback
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE edufeedback;

-- -----------------------------------------------------------
-- Admins
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS admins (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100)  NOT NULL,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  password   VARCHAR(255)  NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- Students
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS students (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  name       VARCHAR(100)  NOT NULL,
  email      VARCHAR(150)  NOT NULL UNIQUE,
  student_id VARCHAR(50)   UNIQUE,
  department VARCHAR(100),
  password   VARCHAR(255)  NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- Courses
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS courses (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  name        VARCHAR(200) NOT NULL,
  code        VARCHAR(50)  NOT NULL UNIQUE,
  instructor  VARCHAR(100),
  description TEXT,
  created_at  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------------------
-- Feedback
-- -----------------------------------------------------------
CREATE TABLE IF NOT EXISTS feedback (
  id           INT AUTO_INCREMENT PRIMARY KEY,
  student_id   INT        NOT NULL,
  course_id    INT        NOT NULL,
  rating       TINYINT    NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment      TEXT,
  submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
  FOREIGN KEY (course_id)  REFERENCES courses(id)  ON DELETE CASCADE,
  UNIQUE KEY once_per_course (student_id, course_id)
);

-- -----------------------------------------------------------
-- Sample Data
-- -----------------------------------------------------------
INSERT INTO admins (name, email, password) VALUES
('Super Admin', 'wkejeddy@edufeedback.com',
 '$2y$10$t/xgrTO0gHsx./CRzCRyf.aPf.MZoeBmRIGwMNpz54UoL0wmTFjAu');
-- Default admin password: Jesus

INSERT INTO courses (name, code, instructor, description) VALUES
('Introduction to Programming',   'CS101', 'Dr. Smith',    'Fundamentals of programming logic and algorithms.'),
('Database Systems',              'CS201', 'Prof. Johnson','Relational databases, SQL, and data modelling.'),
('Web Development',               'CS301', 'Dr. Williams', 'HTML, CSS, PHP, JavaScript and MySQL.'),
('Computer Networks',             'CS401', 'Prof. Davis',  'OSI model, TCP/IP, routing and security.'),
('Software Engineering',          'CS501', 'Dr. Moore',    'SDLC, agile methods, testing and documentation.');

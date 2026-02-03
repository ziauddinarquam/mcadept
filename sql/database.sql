-- Database schema for Education Management System (simplified version)
CREATE DATABASE IF NOT EXISTS mca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE mca;

-- ==============================
-- Admins Table
-- ==============================
CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Teachers Table
-- ==============================
CREATE TABLE IF NOT EXISTS teachers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(150) NOT NULL,
  subject VARCHAR(100),
  email VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Students Table
-- ==============================
CREATE TABLE IF NOT EXISTS students (
  id INT AUTO_INCREMENT PRIMARY KEY,
  roll_no VARCHAR(50) UNIQUE,
  username VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(150) NOT NULL,
  class VARCHAR(50),
  email VARCHAR(150),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Attendance Table
-- ==============================
CREATE TABLE IF NOT EXISTS attendance (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  teacher_id INT,
  date DATE NOT NULL,
  status ENUM('present','absent','leave') NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  UNIQUE(student_id, date)
);

-- ==============================
-- Timetable Table
-- ==============================
CREATE TABLE IF NOT EXISTS timetable (
  id INT AUTO_INCREMENT PRIMARY KEY,
  class VARCHAR(50) NOT NULL,
  day ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
  time_slot VARCHAR(50),
  subject VARCHAR(150) NOT NULL,
  teacher_id INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Exams Table
-- ==============================
CREATE TABLE IF NOT EXISTS exams (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  class VARCHAR(50),
  subject VARCHAR(150),
  exam_date DATE,
  time VARCHAR(50),
  created_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Results Table
-- ==============================
CREATE TABLE IF NOT EXISTS results (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  exam_id INT NOT NULL,
  marks FLOAT,
  grade VARCHAR(10),
  published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Messages Table
-- ==============================
CREATE TABLE IF NOT EXISTS messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sender_id INT NOT NULL,
  receiver_id INT NOT NULL,
  role_from ENUM('admin','teacher','student') NOT NULL,
  role_to ENUM('admin','teacher','student') NOT NULL,
  subject VARCHAR(150),
  body TEXT,
  sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ==============================
-- Sample Data
-- ==============================
INSERT IGNORE INTO admins (username, password, name, email)
VALUES ('admin', 'admin123', 'Site Admin', 'admin@example.com');

INSERT IGNORE INTO teachers (username, password, name, subject, email)
VALUES 
('t_john', 'teacher123', 'John Doe', 'Mathematics', 'john.doe@ems.com'),
('t_susan', 'teacher123', 'Susan Lee', 'Science', 'susan.lee@ems.com');

INSERT IGNORE INTO students (roll_no, username, password, name, class, email)
VALUES
('STU001', 'alice', 'student123', 'Alice Johnson', '10A', 'alice.johnson@ems.com'),
('STU002', 'bob', 'student123', 'Bob Smith', '10A', 'bob.smith@ems.com'),
('STU003', 'clara', 'student123', 'Clara Green', '10B', 'clara.green@ems.com');

INSERT IGNORE INTO timetable (class, day, time_slot, subject, teacher_id)
VALUES
('10A', 'Monday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10A', 'Monday', '10:00 AM - 11:00 AM', 'Science', 2),
('10A', 'Tuesday', '9:00 AM - 10:00 AM', 'English', 1),
('10A', 'Tuesday', '10:00 AM - 11:00 AM', 'History', 2),
('10A', 'Wednesday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10A', 'Wednesday', '10:00 AM - 11:00 AM', 'Science', 2),
('10A', 'Thursday', '9:00 AM - 10:00 AM', 'English', 1),
('10A', 'Thursday', '10:00 AM - 11:00 AM', 'Geography', 2),
('10A', 'Friday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10A', 'Friday', '10:00 AM - 11:00 AM', 'Science', 2),
('10B', 'Monday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10B', 'Monday', '10:00 AM - 11:00 AM', 'English', 2),
('10B', 'Tuesday', '9:00 AM - 10:00 AM', 'Science', 1),
('10B', 'Tuesday', '10:00 AM - 11:00 AM', 'History', 2),
('10B', 'Wednesday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10B', 'Wednesday', '10:00 AM - 11:00 AM', 'English', 2),
('10B', 'Thursday', '9:00 AM - 10:00 AM', 'Science', 1),
('10B', 'Thursday', '10:00 AM - 11:00 AM', 'Geography', 2),
('10B', 'Friday', '9:00 AM - 10:00 AM', 'Mathematics', 1),
('10B', 'Friday', '10:00 AM - 11:00 AM', 'English', 2);

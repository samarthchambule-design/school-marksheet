-- SQL Queries to Setup Student Marksheet System Database
-- Run these queries in phpMyAdmin or MySQL command line

-- Create database
CREATE DATABASE IF NOT EXISTS marksheet_system;

-- Select the database
USE marksheet_system;

-- Create students table
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    roll_no VARCHAR(20) NOT NULL,
    student_name VARCHAR(100) NOT NULL,
    class VARCHAR(50) NOT NULL,
    subject1 INT NOT NULL,
    subject2 INT NOT NULL,
    subject3 INT NOT NULL,
    subject4 INT NOT NULL,
    subject5 INT NOT NULL,
    total_marks INT NOT NULL,
    percentage FLOAT NOT NULL,
    grade VARCHAR(5) NOT NULL
);

-- Sample data (optional - for testing purposes)
-- Uncomment the following lines to insert sample data

/*
INSERT INTO students (roll_no, student_name, class, subject1, subject2, subject3, subject4, subject5, total_marks, percentage, grade) 
VALUES 
('101', 'John Smith', '10th Grade', 85, 78, 92, 88, 76, 419, 83.8, 'A'),
('102', 'Sarah Johnson', '10th Grade', 72, 68, 75, 80, 65, 360, 72, 'B'),
('103', 'Michael Brown', '10th Grade', 55, 60, 58, 62, 52, 287, 57.4, 'C'),
('104', 'Emily Davis', '10th Grade', 45, 38, 42, 35, 40, 200, 40, 'Fail');
*/

-- JobConnect - MySQL schema
-- Handles structured data: user accounts and job applications.
-- Job postings themselves live in MongoDB (see mongo_setup.md) because
-- each posting can have a different shape (internship vs job vs research role).

CREATE DATABASE IF NOT EXISTS jobconnect;
USE jobconnect;

-- Both students and recruiters are stored here, distinguished by `role`.
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,           -- stored as a bcrypt hash, never plain text
    role ENUM('student', 'recruiter') NOT NULL,
    branch VARCHAR(100) DEFAULT NULL,         -- used for students only
    cgpa DECIMAL(3,2) DEFAULT NULL,           -- used for students only
    company_name VARCHAR(150) DEFAULT NULL,   -- used for recruiters only
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Each row links a student to a job posting (job_id references a MongoDB
-- ObjectId, stored here as a string since MySQL has no native ObjectId type).
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    job_id VARCHAR(24) NOT NULL,              -- MongoDB ObjectId as a hex string
    job_title VARCHAR(150) NOT NULL,          -- denormalized copy so listings are fast without a Mongo lookup
    company_name VARCHAR(150) NOT NULL,
    status ENUM('applied', 'shortlisted', 'rejected', 'selected') DEFAULT 'applied',
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application (student_id, job_id)  -- a student can't apply to the same job twice
);

-- Sample recruiter for quick testing. Login: hr@technova.test / password123
-- (This hash was generated with PHP's password_hash(); it is a real, working bcrypt hash.)
INSERT INTO users (name, email, password, role, company_name) VALUES
('TechNova HR', 'hr@technova.test', '$2y$10$ifRnNiVUwwCKS.Rbi7I0guVTYSI.cKHC33w5xtnV5u/CgrFOl/w3u', 'recruiter', 'TechNova Pvt Ltd');

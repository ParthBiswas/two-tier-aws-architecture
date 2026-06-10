-- ===========================================
-- Feedback Website - Database Setup Script
-- Run this on the DB Server (MySQL)
-- ===========================================

-- Create the database
CREATE DATABASE IF NOT EXISTS feedback_db;
USE feedback_db;

-- Create the table for storing feedback
CREATE TABLE IF NOT EXISTS user_feedback (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    submission_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create a user specifically for your web instance
-- Replace '10.0.%' with your web instance private IP

CREATE USER IF NOT EXISTS 'web_user'@'10.0.0.34' IDENTIFIED BY 'StrongPassword123!';
GRANT ALL PRIVILEGES ON feedback_db.* TO 'web_user'@'10.0.0.34';
FLUSH PRIVILEGES;

-- Verify setup
SELECT 'Database and user created successfully!' AS status;
SHOW TABLES;

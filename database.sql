-- Create Database
CREATE DATABASE IF NOT EXISTS notice_board;
USE notice_board;

-- Table: departments
CREATE TABLE IF NOT EXISTS departments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL
);

-- Seed Data: departments
INSERT INTO departments (name) VALUES 
('CSE'), 
('ECE'), 
('ME'), 
('CE'), 
('MBA'),
('BBA'),
('MCA');

-- Table: users
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin',
    department_id INT,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE SET NULL
);

-- Seed Data: users (Default Admin)
-- Password is 'Admin@123'
-- The hash below is generated using password_hash('Admin@123', PASSWORD_DEFAULT)
INSERT INTO users (name, email, password_hash, role, department_id) VALUES 
('System Admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1);

-- Table: notices
CREATE TABLE IF NOT EXISTS notices (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    body TEXT NOT NULL,
    department_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    created_at DATETIME NOT NULL,
    expiry_date DATE NULL,
    created_by INT,
    FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Seed Data: notices (Optional, for testing)
INSERT INTO notices (title, body, department_id, category, created_at, expiry_date, created_by) VALUES 
('Mid-Sem Exams Schedule', 'The mid-semester examinations will commence from 15th October. Please check the notice board for detailed schedule.', 1, 'Exam', NOW(), '2025-12-31', 1),
('Annual Tech Fest', 'Our annual tech fest "TechNova" is scheduled for next month. Call for papers is now open.', 2, 'Event', NOW(), '2025-11-30', 1),
('Placement Drive: Google', 'Google is visiting our campus for recruitment on 20th November. Eligible students from CSE and ECE please register.', 1, 'Placement', NOW(), '2025-11-20', 1);

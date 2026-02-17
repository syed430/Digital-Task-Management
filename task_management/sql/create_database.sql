-- Create Database
CREATE DATABASE digital_smart_task_management;

-- Use the Database
USE digital_smart_task_management;

-- Create Manager Table
CREATE TABLE managers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Create Employee Table
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    employee_id VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Create Tasks Table
CREATE TABLE tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    assigned_employee INT,
    due_date DATE NOT NULL,
    status ENUM('Pending', 'In Progress', 'Completed', 'Canceled') DEFAULT 'Pending',
    completion_date DATE,
    cancel_date DATE,
    FOREIGN KEY (assigned_employee) REFERENCES employees(id) ON DELETE SET NULL
);

-- Insert Fake Data into Managers Table
INSERT INTO managers (username, password) VALUES ('admin', MD5('password123'));

-- Insert Fake Data into Employees Table
INSERT INTO employees (name, employee_id, password) VALUES 
('Alice', 'EMP001', MD5('alice123')),
('Bob', 'EMP002', MD5('bob123'));

-- Insert Fake Data into Tasks Table
INSERT INTO tasks (title, description, assigned_employee, due_date, status) VALUES 
('Task 1', 'Description for Task 1', 1, '2025-02-15', 'Pending'),
('Task 2', 'Description for Task 2', 2, '2025-02-20', 'In Progress');
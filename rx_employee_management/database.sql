-- RX Employee Management System - database
CREATE DATABASE IF NOT EXISTS rx_employee_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE rx_employee_management;

CREATE TABLE IF NOT EXISTS admin (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS departments (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  department_name VARCHAR(100) NOT NULL UNIQUE,
  description TEXT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS employees (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  phone VARCHAR(20) NOT NULL,
  salary DECIMAL(12,2) NOT NULL DEFAULT 0,
  position VARCHAR(100) NOT NULL,
  department_id INT UNSIGNED NULL,
  joining_date DATE NOT NULL,
  status ENUM('Active','Inactive') NOT NULL DEFAULT 'Active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_emp_dept FOREIGN KEY (department_id) REFERENCES departments(id)
    ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

INSERT INTO departments (department_name, description) VALUES
('Human Resources', 'Recruitment, payroll and employee relations'),
('Engineering', 'Software development and infrastructure'),
('Sales', 'Customer acquisition and account management'),
('Marketing', 'Brand, content and campaigns'),
('Finance', 'Accounting, budgeting and reporting');

INSERT INTO employees (name, email, phone, salary, position, department_id, joining_date, status) VALUES
('Ayesha Khan', 'ayesha.khan@rx.com', '+92 300 1234567', 65000.00, 'HR Manager', 1, '2021-03-15', 'Active'),
('Ahmed Raza', 'ahmed.raza@rx.com', '+92 301 2345678', 90000.00, 'Senior Developer', 2, '2020-07-01', 'Active'),
('Sara Malik', 'sara.malik@rx.com', '+92 302 3456789', 75000.00, 'Frontend Developer', 2, '2022-01-10', 'Active'),
('Bilal Hussain', 'bilal.hussain@rx.com', '+92 303 4567890', 55000.00, 'Sales Executive', 3, '2022-05-23', 'Active'),
('Fatima Noor', 'fatima.noor@rx.com', '+92 304 5678901', 60000.00, 'Marketing Specialist', 4, '2021-11-08', 'Active'),
('Usman Ali', 'usman.ali@rx.com', '+92 305 6789012', 80000.00, 'Accountant', 5, '2019-09-30', 'Active'),
('Hina Aslam', 'hina.aslam@rx.com', '+92 306 7890123', 48000.00, 'HR Assistant', 1, '2023-02-14', 'Inactive'),
('Zain Abbas', 'zain.abbas@rx.com', '+92 307 8901234', 95000.00, 'DevOps Engineer', 2, '2020-12-01', 'Active'),
('Maryam Sheikh', 'maryam.sheikh@rx.com', '+92 308 9012345', 70000.00, 'Sales Manager', 3, '2018-06-18', 'Active'),
('Hamza Tariq', 'hamza.tariq@rx.com', '+92 309 0123456', 52000.00, 'Content Writer', 4, '2023-08-05', 'Inactive'),
('Noor Fatima', 'noor.fatima@rx.com', '+92 310 1112223', 85000.00, 'Financial Analyst', 5, '2021-04-12', 'Active'),
('Ali Hassan', 'ali.hassan@rx.com', '+92 311 2223334', 68000.00, 'Backend Developer', 2, '2022-10-03', 'Active');
-- The default admin (admin / admin123) is created automatically on first page load.

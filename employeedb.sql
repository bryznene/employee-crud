-- ============================================
-- PHP CRUD - Database Schema with 3 FK Tables
-- ============================================

CREATE DATABASE IF NOT EXISTS company_db;
USE company_db;

-- Table 1: departments (parent)
CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    location VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 2: positions (parent)
CREATE TABLE positions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    salary_range VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 3: projects (parent)
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    status ENUM('active','completed','on_hold') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table 4: employees (child - 3 foreign keys)
CREATE TABLE employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name  VARCHAR(50) NOT NULL,
    email      VARCHAR(100) UNIQUE NOT NULL,
    phone      VARCHAR(20),
    department_id INT NOT NULL,
    position_id   INT NOT NULL,
    project_id    INT NOT NULL,
    hire_date DATE DEFAULT (CURRENT_DATE),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_department FOREIGN KEY (department_id) REFERENCES departments(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_position   FOREIGN KEY (position_id)   REFERENCES positions(id)   ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_project    FOREIGN KEY (project_id)    REFERENCES projects(id)    ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ============================================
-- Sample Data
-- ============================================

INSERT INTO departments (name, location) VALUES
('Engineering',  'Floor 3'),
('Marketing',    'Floor 2'),
('Human Resources', 'Floor 1'),
('Finance',      'Floor 4'),
('Operations',   'Floor 2');

INSERT INTO positions (title, salary_range) VALUES
('Junior Developer',  '$40k-$60k'),
('Senior Developer',  '$70k-$100k'),
('Project Manager',   '$65k-$90k'),
('Marketing Lead',    '$55k-$80k'),
('HR Specialist',     '$45k-$65k');

INSERT INTO projects (name, status) VALUES
('Website Redesign',  'active'),
('Mobile App v2',     'active'),
('ERP Migration',     'on_hold'),
('Brand Campaign',    'active'),
('Payroll System',    'completed');

INSERT INTO employees (first_name, last_name, email, phone, department_id, position_id, project_id, hire_date) VALUES
('Alice',  'Johnson', 'alice@company.com',  '555-0101', 1, 2, 1, '2022-03-15'),
('Bob',    'Smith',   'bob@company.com',    '555-0102', 1, 1, 2, '2023-01-20'),
('Carol',  'Davis',   'carol@company.com',  '555-0103', 2, 4, 4, '2021-07-10'),
('David',  'Wilson',  'david@company.com',  '555-0104', 3, 5, 3, '2022-11-05'),
('Eva',    'Martinez','eva@company.com',    '555-0105', 4, 3, 5, '2020-06-01');
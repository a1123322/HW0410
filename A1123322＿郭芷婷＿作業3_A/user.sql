CREATE DATABASE school_system;
USE school_system;

CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('student', 'teacher', 'admin') NOT NULL
);

INSERT INTO users (username, password, role) VALUES 
('std_01', '12345', 'student'),
('tea_01', '12345', 'teacher'),
('admin_01', '12345', 'admin');
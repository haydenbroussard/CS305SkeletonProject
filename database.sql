-- Run this in phpMyAdmin (SQL tab) or import the file.
CREATE DATABASE IF NOT EXISTS user_auth;
USE user_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL
);

-- Test user: username = student, password = Student@123
INSERT INTO users (username, password_hash)
VALUES ('student', '$2y$10$3uufY11sHaif/K4f4aiDgOrwYDYOG.kp8uqimoUdR6lb6PY6A8Nb2');

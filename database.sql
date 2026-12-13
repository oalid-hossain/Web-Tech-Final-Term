

CREATE DATABASE IF NOT EXISTS simple_db;

USE simple_db;



CREATE TABLE IF NOT EXISTS kitchen_staff (

    staff_id INT AUTO_INCREMENT PRIMARY KEY,

    full_name VARCHAR(100) NOT NULL,

    email VARCHAR(150) NOT NULL UNIQUE,

    phone VARCHAR(20) NOT NULL,

    gender ENUM('Male', 'Female', 'Other') NOT NULL,

    employee_id VARCHAR(50) NOT NULL UNIQUE,

    password_hash VARCHAR(255) NOT NULL,

    work_shift ENUM('morning', 'evening') NOT NULL,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);


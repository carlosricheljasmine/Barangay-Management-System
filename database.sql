CREATE DATABASE IF NOT EXISTS barangay_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE barangay_management;

CREATE TABLE users (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(120) NOT NULL,
 username VARCHAR(60) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('Administrator','Staff') NOT NULL DEFAULT 'Administrator',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE residents (
 id INT AUTO_INCREMENT PRIMARY KEY,
 first_name VARCHAR(80) NOT NULL,
 last_name VARCHAR(80) NOT NULL,
 full_name VARCHAR(170) GENERATED ALWAYS AS (CONCAT(first_name,' ',last_name)) STORED,
 birth_date DATE NULL,
 sex ENUM('Female','Male','Prefer not to say') NULL,
 address VARCHAR(255) NOT NULL,
 contact_number VARCHAR(30) NULL,
 civil_status ENUM('Single','Married','Widowed','Separated') NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX idx_resident_name (last_name, first_name)
);

CREATE TABLE officials (
 id INT AUTO_INCREMENT PRIMARY KEY,
 full_name VARCHAR(150) NOT NULL,
 position VARCHAR(100) NOT NULL,
 contact_number VARCHAR(30) NULL,
 term_start DATE NULL,
 term_end DATE NULL,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE blotter_records (
 id INT AUTO_INCREMENT PRIMARY KEY,
 complainant VARCHAR(150) NOT NULL,
 respondent VARCHAR(150) NULL,
 incident_date DATE NOT NULL,
 incident_type VARCHAR(120) NOT NULL,
 details TEXT NOT NULL,
 status ENUM('Pending','Under Investigation','Settled','Closed') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE certificate_requests (
 id INT AUTO_INCREMENT PRIMARY KEY,
 resident_name VARCHAR(150) NOT NULL,
 certificate_type ENUM('Barangay Clearance','Certificate of Residency','Certificate of Indigency','Good Moral Character') NOT NULL,
 purpose VARCHAR(255) NOT NULL,
 request_date DATE NOT NULL,
 status ENUM('Pending','Processing','Ready','Released','Rejected') NOT NULL DEFAULT 'Pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE announcements (
 id INT AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 body TEXT NOT NULL,
 publish_date DATE NOT NULL,
 status ENUM('Draft','Published','Archived') NOT NULL DEFAULT 'Draft',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Demo account: username admin, password password
-- Replace this hash if you change the demo password.
INSERT INTO users(full_name,username,password_hash,role)
VALUES ('System Administrator','admin','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.','Administrator');

INSERT INTO residents(first_name,last_name,birth_date,sex,address,contact_number,civil_status)
VALUES ('Juan','Dela Cruz','2001-04-12','Male','Purok 1, Barangay Sample','09171234567','Single'),
       ('Maria','Santos','1998-09-20','Female','Purok 2, Barangay Sample','09181234567','Married');
INSERT INTO officials(full_name,position,contact_number,term_start,term_end)
VALUES ('Pedro Reyes','Barangay Captain','09190000001','2025-01-01','2028-12-31');

CREATE DATABASE IF NOT EXISTS registrar_system;
USE registrar_system;

CREATE TABLE IF NOT EXISTS personal_info (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_number VARCHAR(50),
  first_name VARCHAR(50),
  last_name VARCHAR(50),
  email VARCHAR(100),
  course VARCHAR(50)
);

CREATE TABLE IF NOT EXISTS document_requests (
  id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT,
  request_type VARCHAR(100),
  purpose TEXT,
  status VARCHAR(20) DEFAULT 'Pending',
  FOREIGN KEY (student_id) REFERENCES personal_info(id)
);
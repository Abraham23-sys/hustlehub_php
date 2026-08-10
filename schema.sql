-- HustleHub database schema
-- Run this in phpMyAdmin (or via `mysql -u root -p < schema.sql`) to recreate
-- the database and table used by process_registration.php and view_listings.php.

CREATE DATABASE IF NOT EXISTS hustlehub_db;
USE hustlehub_db;

CREATE TABLE IF NOT EXISTS listings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  reg_number VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  hustle_title VARCHAR(150) NOT NULL,
  category VARCHAR(50) NOT NULL,
  description TEXT NOT NULL,
  rate INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

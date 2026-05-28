-- Create Database
CREATE DATABASE IF NOT EXISTS bdg_ultra;
USE bdg_ultra;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    phone VARCHAR(20),
    auth_provider ENUM('google', 'bdg_explorer', 'email') NOT NULL,
    auth_id VARCHAR(255),
    password VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Race Categories Table
CREATE TABLE IF NOT EXISTS race_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    distance VARCHAR(10) NOT NULL,
    start_time VARCHAR(10) NOT NULL,
    duration VARCHAR(50) NOT NULL,
    elevation_gain VARCHAR(50) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2),
    quota INT,
    registered_count INT DEFAULT 0,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 13K Registrants
CREATE TABLE IF NOT EXISTS race_13k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_13k (user_id)
);

-- 27K Registrants
CREATE TABLE IF NOT EXISTS race_27k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_27k (user_id)
);

-- 42K Registrants
CREATE TABLE IF NOT EXISTS race_42k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_42k (user_id)
);

-- 70K Registrants
CREATE TABLE IF NOT EXISTS race_70k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_70k (user_id)
);

-- 100K Registrants
CREATE TABLE IF NOT EXISTS race_100k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_100k (user_id)
);

-- 161K Registrants
CREATE TABLE IF NOT EXISTS race_161k (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    bib_number VARCHAR(20),
    status ENUM('registered', 'confirmed', 'cancelled') DEFAULT 'registered',
    registration_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_161k (user_id)
);

-- Insert Race Categories
INSERT INTO race_categories (name, distance, start_time, duration, elevation_gain, description, price, quota, image_url) VALUES
('13K - Sukawana Trail Run', '13 KM', '06:00', '4 Hours', '+720 M', 'Short and scenic, perfect for new trail runners or seasoned racers chasing speed.', 250000, 500, 'https://bdg100.id/assets/image/category/1.jpg'),
('27K - Jayagiri Trail Run', '27 KM', '05:30', '8 Hours', '+1,390 M', 'A dynamic introduction to mountain racing with real elevation and real challenge.', 350000, 400, 'https://bdg100.id/assets/image/category/2.jpg'),
('42K - Dayang Sumbi Marathon', '42 KM', '01:00', '14 Hours', '+2,640 M', 'A balanced test of endurance, elevation, and race strategy.', 450000, 300, 'https://bdg100.id/assets/image/category/3.jpg'),
('70K - Sri Ajnyana Ultra Trail', '70 KM', '05:15', '19 Hours', '+3,490 M', 'Designed for runners building toward the highest demands of ultra trail racing.', 550000, 200, 'https://bdg100.id/assets/image/category/4.jpg'),
('100K - Bujangga Manik Ultra Trail', '100 KM', '05:00', '33 Hours', '+6,610 M', 'A full mountain journey with relentless climbs and strategic pacing.', 650000, 150, 'https://bdg100.id/assets/image/category/5.jpg'),
('161K - Sangkuriang Ultra Trail', '161 KM', '19:00', '45 Hours', '+9,637 M', 'Our most demanding distance, and a true ultra mountain expedition.', 750000, 100, 'https://bdg100.id/assets/image/category/6.jpg');

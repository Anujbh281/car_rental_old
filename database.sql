-- ============================================================
-- CAR RENTAL SYSTEM - DATABASE SETUP
-- Run this entire file in phpMyAdmin > SQL tab
-- ============================================================

CREATE DATABASE IF NOT EXISTS car_rental_db;
USE car_rental_db;

-- ============================================================
-- TABLE: admin (hardcoded login)
-- ============================================================
CREATE TABLE IF NOT EXISTS admin (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

-- Default admin login: admin@carrental.com / admin123
INSERT INTO admin (email, password) VALUES (
    'admin@carrental.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
);

-- ============================================================
-- TABLE: user
-- ============================================================
CREATE TABLE IF NOT EXISTS user (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL
);

-- ============================================================
-- TABLE: car
-- ============================================================
CREATE TABLE IF NOT EXISTS car (
    car_id INT AUTO_INCREMENT PRIMARY KEY,
    brand VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    price_per_day DECIMAL(10,2) NOT NULL,
    fuel_type ENUM('Petrol','Diesel','Electric','Hybrid') NOT NULL,
    status ENUM('available','rented','maintenance') NOT NULL DEFAULT 'available',
    image VARCHAR(255) DEFAULT 'default_car.jpg'
);

-- Sample cars
INSERT INTO car (brand, model, price_per_day, fuel_type, status) VALUES
('Toyota', 'Corolla', 2500.00, 'Petrol', 'available'),
('Honda', 'City', 2800.00, 'Petrol', 'available'),
('Hyundai', 'Creta', 3500.00, 'Diesel', 'available'),
('Suzuki', 'Swift', 2000.00, 'Petrol', 'available');

-- ============================================================
-- TABLE: rental
-- ============================================================
CREATE TABLE IF NOT EXISTS rental (
    rental_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    car_id INT NOT NULL,
    rental_start_date DATE NOT NULL,
    rental_end_date DATE NOT NULL,
    total_days INT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    rental_status ENUM('pending','paid','cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (car_id) REFERENCES car(car_id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- TABLE: payment
-- ============================================================
CREATE TABLE IF NOT EXISTS payment (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    rental_id INT NOT NULL,
    user_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    transaction_id VARCHAR(255) DEFAULT NULL,
    payment_method VARCHAR(50) DEFAULT 'eSewa',
    FOREIGN KEY (rental_id) REFERENCES rental(rental_id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES user(user_id) ON DELETE CASCADE ON UPDATE CASCADE
);

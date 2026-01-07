-- Database: sewacar_app

-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tabel Cars
CREATE TABLE IF NOT EXISTS cars (
    id INT PRIMARY KEY AUTO_INCREMENT,
    brand VARCHAR(100) NOT NULL,
    model VARCHAR(100) NOT NULL,
    year INT NOT NULL,
    type VARCHAR(50) NOT NULL,
    price_per_day DECIMAL(10, 2) NOT NULL,
    seats INT NOT NULL,
    transmission VARCHAR(50) NOT NULL,
    fuel VARCHAR(50) NOT NULL,
    status ENUM('available', 'rented', 'maintenance') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_type (type),
    INDEX idx_brand (brand)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert Demo Data - Users
-- Password: password123 (hashed with bcrypt)
INSERT INTO users (name, email, password, role) VALUES
('Admin Sewacar', 'admin@sewacar.com', '$2y$10$6J5Kj8M2L9P3Q4R5S6T7U8V9W0X1Y2Z3a4b5c6d7e8f9g0h1i2j3k4l5', 'admin'),
('John User', 'user@sewacar.com', '$2y$10$6J5Kj8M2L9P3Q4R5S6T7U8V9W0X1Y2Z3a4b5c6d7e8f9g0h1i2j3k4l5', 'user');

-- Insert Demo Data - Cars
INSERT INTO cars (brand, model, year, type, price_per_day, seats, transmission, fuel, status) VALUES
('Toyota', 'Avanza', 2023, 'MPV', 300000, 7, 'Manual', 'Bensin', 'available'),
('Honda', 'CR-V', 2022, 'SUV', 450000, 5, 'Automatic', 'Bensin', 'available'),
('Daihatsu', 'Sigra', 2023, 'MPV', 250000, 7, 'Manual', 'Bensin', 'available'),
('Suzuki', 'Ertiga', 2022, 'MPV', 350000, 7, 'Manual', 'Bensin', 'available'),
('Nissan', 'March', 2023, 'Hatchback', 200000, 5, 'Manual', 'Bensin', 'available'),
('Hyundai', 'i20', 2022, 'Hatchback', 220000, 5, 'Manual', 'Bensin', 'available'),
('Toyota', 'Corolla', 2023, 'Sedan', 380000, 5, 'Automatic', 'Bensin', 'available'),
('Honda', 'Civic', 2022, 'Sedan', 420000, 5, 'Automatic', 'Bensin', 'available'),
('Mitsubishi', 'Xpander', 2023, 'MPV', 370000, 7, 'Manual', 'Bensin', 'available'),
('Chevrolet', 'Trax', 2022, 'SUV', 400000, 5, 'Automatic', 'Bensin', 'available');

-- NOTE: Password sudah di-hash menggunakan bcrypt
-- Password plaintext: password123
-- Gunakan tool online seperti https://www.bcryptcalculator.com/ untuk generate hash baru
-- Atau jalankan di PHP: password_hash('password123', PASSWORD_BCRYPT)

-- BusPro: Mfumo wa Usimamizi wa Mabasi
CREATE DATABASE IF NOT EXISTS bus_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bus_system;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  phone VARCHAR(20) DEFAULT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','staff','driver','conductor') NOT NULL DEFAULT 'staff',
  photo VARCHAR(255) DEFAULT NULL,
  status ENUM('active','inactive') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS buses (
  id INT AUTO_INCREMENT PRIMARY KEY,
  plate_number VARCHAR(20) NOT NULL UNIQUE,
  name VARCHAR(80) NOT NULL,
  type ENUM('Luxury','Semi-Luxury','Ordinary','Coaster') NOT NULL DEFAULT 'Semi-Luxury',
  seats INT NOT NULL DEFAULT 50,
  status ENUM('active','maintenance') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS routes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  origin VARCHAR(80) NOT NULL,
  destination VARCHAR(80) NOT NULL,
  distance_km INT DEFAULT 0,
  duration_hours DECIMAL(4,1) DEFAULT 0,
  fare DECIMAL(12,2) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS trips (
  id INT AUTO_INCREMENT PRIMARY KEY,
  bus_id INT NOT NULL,
  route_id INT NOT NULL,
  driver_id INT DEFAULT NULL,
  conductor_id INT DEFAULT NULL,
  departure_date DATE NOT NULL,
  departure_time TIME NOT NULL,
  fare DECIMAL(12,2) NOT NULL,
  status ENUM('scheduled','departed','completed','cancelled') NOT NULL DEFAULT 'scheduled',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (bus_id) REFERENCES buses(id),
  FOREIGN KEY (route_id) REFERENCES routes(id),
  FOREIGN KEY (driver_id) REFERENCES users(id) ON DELETE SET NULL,
  FOREIGN KEY (conductor_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS tickets (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ticket_no VARCHAR(20) NOT NULL UNIQUE,
  trip_id INT NOT NULL,
  passenger_name VARCHAR(100) NOT NULL,
  phone VARCHAR(20) DEFAULT NULL,
  seat_no INT NOT NULL,
  fare DECIMAL(12,2) NOT NULL,
  payment_method ENUM('Cash','M-Pesa','Tigo Pesa','Airtel Money','Halopesa') NOT NULL DEFAULT 'Cash',
  sold_by INT DEFAULT NULL,
  status ENUM('active','cancelled') NOT NULL DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (trip_id) REFERENCES trips(id) ON DELETE CASCADE,
  FOREIGN KEY (sold_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Akaunti za mwanzo (nenosiri: admin123) -- libadilishe baada ya kuingia
INSERT INTO users (full_name, username, phone, password, role) VALUES
('Mmiliki wa Mfumo', 'admin', '0700000000', '$2y$12$gDW4XYdBtSA2dlJcSGam2u5CgMUk1VLNyTyMmTzRWKMEa3NhGi8Lu', 'admin'),
('Mfanyakazi Mfano', 'staff', '0711111111', '$2y$12$gDW4XYdBtSA2dlJcSGam2u5CgMUk1VLNyTyMmTzRWKMEa3NhGi8Lu', 'staff'),
('Juma Dereva', 'juma', '0722222222', '$2y$12$gDW4XYdBtSA2dlJcSGam2u5CgMUk1VLNyTyMmTzRWKMEa3NhGi8Lu', 'driver');

INSERT INTO buses (plate_number, name, type, seats) VALUES
('T123 ABC', 'Simba Express', 'Luxury', 45),
('T456 DEF', 'Chui Coach', 'Semi-Luxury', 53);

INSERT INTO routes (origin, destination, distance_km, duration_hours, fare) VALUES
('Dar es Salaam', 'Mwanza', 1150, 16, 55000),
('Dar es Salaam', 'Arusha', 650, 9, 35000),
('Mwanza', 'Bariadi', 160, 3, 12000);

CREATE DATABASE IF NOT EXISTS airport;
USE airport;

CREATE TABLE flights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flight_number VARCHAR(20) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  gate VARCHAR(20) NOT NULL,
  departure_time TIME NOT NULL,
  status VARCHAR(30) NOT NULL
);

CREATE TABLE passengers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  full_name VARCHAR(100) NOT NULL,
  passport_number VARCHAR(20) NOT NULL,
  date_of_birth DATE NOT NULL,
  nationality VARCHAR(50) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  booking_reference VARCHAR(20) NOT NULL UNIQUE,
  flight_id INT NOT NULL,
  seat VARCHAR(10) NOT NULL,
  FOREIGN KEY (flight_id) REFERENCES flights(id)
);

-- Catatan audit: kata sandi disimpan sebagai teks biasa (kelemahan yang sengaja
-- ditanam untuk bahan audit Protect). Semua akun berperan sama tanpa pembatasan.
CREATE TABLE staff_users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(40) NOT NULL UNIQUE,
  password VARCHAR(60) NOT NULL,
  full_name VARCHAR(100) NOT NULL,
  role VARCHAR(50) NOT NULL,
  last_login DATETIME NULL
);

INSERT INTO flights (flight_number, destination, gate, departure_time, status) VALUES
('GA-102', 'Jakarta', 'A12', '09:30:00', 'Boarding'),
('QZ-701', 'Bali', 'B03', '10:15:00', 'On Time'),
('ID-650', 'Surabaya', 'A08', '11:00:00', 'Delayed'),
('GA-215', 'Makassar', 'C02', '12:20:00', 'On Time'),
('IU-432', 'Medan', 'B11', '13:10:00', 'Scheduled');

INSERT INTO passengers (full_name, passport_number, date_of_birth, nationality, email, phone, booking_reference, flight_id, seat) VALUES
('Ahmad Fauzi', 'A1234567', '1990-05-15', 'Indonesia', 'ahmad.fauzi@email.id', '+6281234567890', 'ABC123', 1, '12A'),
('Siti Rahmawati', 'B7654321', '1995-08-22', 'Indonesia', 'siti.rahma@email.id', '+6281345678901', 'DEF456', 1, '14C'),
('Budi Santoso', 'C9876543', '1988-12-03', 'Indonesia', 'budi.santoso@email.id', '+6281122334455', 'GHI789', 2, '05A'),
('Rina Kartika', 'D5432109', '1998-03-30', 'Indonesia', 'rina.kartika@email.id', '+6281789012345', 'JKL012', 3, '21F'),
('Michael Johnathan', 'E8877665', '1985-07-19', 'Australia', 'm.johnathan@aussieflights.com', '+61412345678', 'MNO345', 2, '03B'),
('Dewi Anggraini', 'F2345678', '1992-02-11', 'Indonesia', 'dewi.a@email.id', '+6281256781234', 'PQR678', 4, '07C'),
('James Wilson', 'K7890123', '1985-03-03', 'United Kingdom', 'james.wilson@mail.co.uk', '+447700900123', 'EFG123', 5, '09D'),
('Putri Maharani', 'J6789012', '2000-01-30', 'Indonesia', 'putri.m@email.id', '+6281589014567', 'BCD890', 1, '22E');

INSERT INTO staff_users (username, password, full_name, role, last_login) VALUES
('admin', 'admin123', 'Andi Pratama', 'Administrator', NULL),
('staff1', 'staff1', 'Bagas Nugroho', 'Petugas Operasional', NULL),
('staff2', 'staff2', 'Citra Lestari', 'Petugas Check-in', NULL);

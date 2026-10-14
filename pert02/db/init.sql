CREATE DATABASE IF NOT EXISTS airport;
USE airport;

CREATE TABLE flights (
  id INT AUTO_INCREMENT PRIMARY KEY,
  flight_number VARCHAR(20) NOT NULL,
  destination VARCHAR(100) NOT NULL,
  destination_code VARCHAR(10) NOT NULL,
  gate VARCHAR(20) NOT NULL,
  departure_time TIME NOT NULL,
  boarding_time TIME NOT NULL,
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
  emergency_contact VARCHAR(200) NOT NULL,
  booking_reference VARCHAR(20) NOT NULL UNIQUE,
  flight_id INT NOT NULL,
  seat VARCHAR(10) NOT NULL,
  credit_card_last4 VARCHAR(4) NOT NULL,
  billing_address VARCHAR(200) NOT NULL,
  face_scan_ref VARCHAR(50) NOT NULL,
  fingerprint_ref VARCHAR(50) NOT NULL,
  checked_in TINYINT(1) DEFAULT 0,
  boarded TINYINT(1) DEFAULT 0,
  FOREIGN KEY (flight_id) REFERENCES flights(id)
);

INSERT INTO flights (flight_number, destination, destination_code, gate, departure_time, boarding_time, status) VALUES
('GA-102', 'Jakarta', 'CGK', 'A12', '09:30:00', '09:00:00', 'Boarding'),
('QZ-701', 'Bali', 'DPS', 'B03', '10:15:00', '09:45:00', 'Scheduled'),
('ID-650', 'Surabaya', 'SUB', 'A08', '11:00:00', '10:30:00', 'Delayed'),
('GA-215', 'Makassar', 'UPG', 'C02', '12:20:00', '11:50:00', 'Scheduled');

-- Nomor urut e-tiket = kolom id (1, 2, 3, ...). Dipakai pada Simulasi 2 (ganti nomor di alamat).
INSERT INTO passengers (
  full_name, passport_number, date_of_birth, nationality, email, phone,
  emergency_contact, booking_reference, flight_id, seat,
  credit_card_last4, billing_address, face_scan_ref, fingerprint_ref,
  checked_in, boarded
) VALUES
('Ahmad Fauzi', 'A1234567', '1990-05-15', 'Indonesia', 'ahmad.fauzi@email.id', '+6281234567890',
 'Siti Aminah (Istri) - +6281299887766', 'ABC123', 1, '12A',
 '4832', 'Jl. Sudirman No. 10, Jakarta Pusat', 'FACE-2026-00142', 'FP-8A3F2C91', 1, 0),

('Siti Rahmawati', 'B7654321', '1995-08-22', 'Indonesia', 'siti.rahma@email.id', '+6281345678901',
 'Joko Rahmawan (Kakak) - +6281388776655', 'DEF456', 1, '14C',
 '9120', 'Jl. Gatot Subroto No. 45, Bandung', 'FACE-2026-00143', 'FP-1C90D4AA', 1, 0),

('Budi Santoso', 'C9876543', '1988-12-03', 'Indonesia', 'budi.santoso@email.id', '+6281122334455',
 'Dewi Lestari (Istri) - +6281177665544', 'GHI789', 1, '18B',
 '6011', 'Jl. Pemuda No. 8, Semarang', 'FACE-2026-00144', 'FP-77E2A801', 1, 1),

('Rina Kartika', 'D5432109', '1998-03-30', 'Indonesia', 'rina.kartika@email.id', '+6281789012345',
 'Hendra Kartika (Ayah) - +6281766554433', 'JKL012', 1, '21F',
 '3782', 'Jl. Diponegoro No. 12, Surabaya', 'FACE-2026-00145', 'FP-33FB09E4', 1, 0),

('Michael Johnathan', 'E8877665', '1985-07-19', 'Australia', 'm.johnathan@aussieflights.com', '+61412345678',
 'Sarah J. (Spouse) - +61498765432', 'MNO345', 2, '05A',
 '4111', '24 Harbour St, Sydney NSW 2000', 'FACE-2026-00146', 'FP-42DC987B', 1, 0),

('Dewi Anggraini', 'F2345678', '1992-02-11', 'Indonesia', 'dewi.anggraini@email.id', '+6281256781234',
 'Rudi Anggara (Suami) - +6281255443322', 'PQR678', 2, '07C',
 '5500', 'Jl. Asia Afrika No. 3, Bandung', 'FACE-2026-00147', 'FP-9B21E3D0', 1, 0),

('Kevin Tanuwijaya', 'G3456789', '1987-09-25', 'Indonesia', 'kevin.tan@email.id', '+6281367892345',
 'Linda Tan (Istri) - +6281366554433', 'STU901', 3, '10D',
 '7788', 'Jl. Pahlawan No. 21, Surabaya', 'FACE-2026-00148', 'FP-5F7A1B22', 0, 0),

('Laura Smith', 'H4567890', '1993-11-02', 'Australia', 'laura.smith@mail.au', '+61423456789',
 'Tom Smith (Brother) - +61434567890', 'VWX234', 2, '09A',
 '2345', '11 Bourke St, Melbourne VIC 3000', 'FACE-2026-00149', 'FP-A3C4D5E6', 1, 0),

('Hendra Wijaya', 'I5678901', '1979-06-18', 'Indonesia', 'hendra.wijaya@email.id', '+6281478903456',
 'Maya Wijaya (Istri) - +6281477665544', 'YZA567', 4, '15B',
 '9901', 'Jl. Veteran No. 7, Makassar', 'FACE-2026-00150', 'FP-6D8E9F01', 0, 0),

('Putri Maharani', 'J6789012', '2000-01-30', 'Indonesia', 'putri.maharani@email.id', '+6281589014567',
 'Agus Maharani (Ayah) - +6281588776655', 'BCD890', 1, '22E',
 '3344', 'Jl. Merdeka No. 55, Jakarta Selatan', 'FACE-2026-00151', 'FP-7A9B0C12', 0, 0),

('James Wilson', 'K7890123', '1985-03-03', 'United Kingdom', 'james.wilson@mail.co.uk', '+447700900123',
 'Emma Wilson (Wife) - +447700900456', 'EFG123', 2, '03F',
 '8822', '42 Baker St, London W1U 6TQ', 'FACE-2026-00152', 'FP-2E3F4A5B', 1, 0),

('Siti Nurhaliza', 'L8901234', '1996-07-07', 'Indonesia', 'siti.nurhaliza@email.id', '+6281690125678',
 'Bambang N. (Ayah) - +6281699887766', 'HIJ456', 3, '12A',
 '5566', 'Jl. Kartini No. 9, Surabaya', 'FACE-2026-00153', 'FP-8C0D1E2F', 0, 0),

('Robert Brown', 'M9012345', '1982-12-20', 'Australia', 'robert.brown@mail.au', '+61445678901',
 'Jane Brown (Wife) - +61456789012', 'KLM789', 4, '08C',
 '1199', '77 George St, Brisbane QLD 4000', 'FACE-2026-00154', 'FP-3A4B5C6D', 0, 0);

-- Airport Cybersecurity Lab — Pertemuan 04: Asset Management
-- Seluruh data fiktif. Tanggal dibuat relatif terhadap hari lab dijalankan.

CREATE TABLE IF NOT EXISTS inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    asset_code VARCHAR(12) NOT NULL,
    asset_name VARCHAR(120) NOT NULL,
    asset_type VARCHAR(40) NOT NULL,
    location VARCHAR(80),
    owner VARCHAR(80),
    recorded_on DATE,
    remarks VARCHAR(160)
);

CREATE TABLE IF NOT EXISTS network_devices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hostname VARCHAR(60) NOT NULL,
    ip_address VARCHAR(20) NOT NULL,
    device_type VARCHAR(40) NOT NULL,
    location VARCHAR(80),
    operating_system VARCHAR(60),
    last_seen DATETIME
);

CREATE TABLE IF NOT EXISTS purchases (
    id INT AUTO_INCREMENT PRIMARY KEY,
    po_number VARCHAR(20) NOT NULL,
    po_date DATE,
    item VARCHAR(140) NOT NULL,
    quantity INT,
    vendor VARCHAR(80),
    requested_by VARCHAR(80),
    status VARCHAR(60)
);

CREATE TABLE IF NOT EXISTS licenses (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    kind VARCHAR(40) NOT NULL,
    vendor VARCHAR(80),
    used_for VARCHAR(120),
    ends_on DATE
);

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ticket_no VARCHAR(10) NOT NULL,
    opened_on DATE,
    reporter VARCHAR(80),
    title VARCHAR(140) NOT NULL,
    description TEXT,
    status VARCHAR(20)
);

-- Sumber 1: Inventaris lama (impor spreadsheet, tidak lengkap & usang)
INSERT INTO inventory (asset_code, asset_name, asset_type, location, owner, recorded_on, remarks) VALUES
('INV-001', 'Server Check-in (CHK-SRV-01)', 'Server', 'Data Center Lt.1', 'Divisi IT Infrastruktur', '2023-03-02', ''),
('INV-002', 'Kiosk Check-in K-01', 'Kiosk', 'Terminal 1 Hall A', '', '2023-03-02', ''),
('INV-003', 'Kiosk Check-in K-02', 'Kiosk', 'Terminal 1 Hall A', '', '2023-03-02', ''),
('INV-004', 'Kiosk Check-in K-07', 'Kiosk', 'Terminal 1 Hall B', '', '2023-03-02', ''),
('INV-005', 'PC Pengendali Layar Jadwal (FIDS)', 'PC', 'Terminal 1', '', '2023-03-03', 'Unit lama, belum diganti'),
('INV-006', 'Pengendali Sistem Bagasi (BHS-CTRL-01)', 'Server', 'Ruang Bagasi B1', 'Divisi Teknik Bagasi', '2023-03-03', ''),
('INV-007', 'Router Utama', 'Jaringan', 'Data Center Lt.1', 'Divisi IT Infrastruktur', '2023-03-03', ''),
('INV-008', 'Switch Terminal 1', 'Jaringan', 'Terminal 1', '', '2023-03-03', ''),
('INV-009', 'Perekam CCTV (NVR-01)', 'Perekam', 'Ruang Kendali Keamanan', 'Divisi Keamanan Bandara', '2023-03-06', ''),
('INV-010', 'Kamera CCTV Gate A (2 unit)', 'Kamera', 'Gate A', 'Divisi Keamanan Bandara', '2023-03-06', ''),
('INV-011', 'Laptop LT-014', 'Laptop', 'Kantor Operasional', '', '2023-03-07', 'Dipinjam staf operasional'),
('INV-012', 'Laptop LT-015', 'Laptop', 'Kantor Operasional', '', '2023-03-07', ''),
('INV-013', 'Printer Boarding Pass Gate A1', 'Printer', 'Gate A1', '', '2023-03-07', ''),
('INV-014', 'Pemindai Boarding Pass Gate A1', 'Pemindai', 'Gate A1', '', '2023-03-07', ''),
('INV-015', 'Server Website Bandara (WEB-01)', 'Server', 'Data Center Lt.1', '', '2023-03-08', '');

-- Sumber 2: Perangkat yang benar-benar terhubung ke jaringan saat ini
INSERT INTO network_devices (hostname, ip_address, device_type, location, operating_system, last_seen) VALUES
('core-router',  '10.10.0.1',   'Router',            'Data Center Lt.1',       'RouterOS 7',          NOW() - INTERVAL 1 MINUTE),
('sw-t1-01',     '10.10.0.11',  'Switch',            'Terminal 1',             'Switch OS 15',        NOW() - INTERVAL 1 MINUTE),
('chk-srv-01',   '10.10.1.10',  'Server',            'Data Center Lt.1',       'Ubuntu 22.04',        NOW() - INTERVAL 2 MINUTE),
('db-pax-01',    '10.10.1.20',  'Server',            'Data Center Lt.1',       'Ubuntu 22.04',        NOW() - INTERVAL 2 MINUTE),
('web-01',       '10.10.1.30',  'Server',            'Data Center Lt.1',       'Debian 12',           NOW() - INTERVAL 3 MINUTE),
('kiosk-k01',    '10.10.2.21',  'Kiosk',             'Terminal 1 Hall A',      'Windows 10 IoT',      NOW() - INTERVAL 4 MINUTE),
('kiosk-k02',    '10.10.2.22',  'Kiosk',             'Terminal 1 Hall A',      'Windows 10 IoT',      NOW() - INTERVAL 4 MINUTE),
('fids-pc-01',   '10.10.3.5',   'PC',                'Terminal 1',             'Windows 7',           NOW() - INTERVAL 2 MINUTE),
('bhs-ctrl-01',  '10.10.4.2',   'Server',            'Ruang Bagasi B1',        'Windows Server 2016', NOW() - INTERVAL 5 MINUTE),
('nvr-01',       '10.10.5.10',  'Perekam',           'Ruang Kendali Keamanan', 'NVR Firmware 4.2',    NOW() - INTERVAL 1 MINUTE),
('cam-a01',      '10.10.5.21',  'Kamera',            'Gate A',                 'Camera FW 2.1',       NOW() - INTERVAL 1 MINUTE),
('cam-a02',      '10.10.5.22',  'Kamera',            'Gate A',                 'Camera FW 2.1',       NOW() - INTERVAL 1 MINUTE),
('lt-015',       '10.10.6.15',  'Laptop',            'Kantor Operasional',     'Windows 11',          NOW() - INTERVAL 12 MINUTE),
('MyCloud-Andi', '10.10.6.88',  'Penyimpanan (NAS)', 'Kantor Operasional',     'Tidak diketahui',     NOW() - INTERVAL 3 MINUTE),
('prn-a1',       '10.10.7.11',  'Printer',           'Gate A1',                'Printer FW 1.8',      NOW() - INTERVAL 6 MINUTE),
('scn-a1',       '10.10.7.12',  'Pemindai',          'Gate A1',                'Scanner FW 3.0',      NOW() - INTERVAL 6 MINUTE),
('TP-LINK_B3F2', '10.10.9.77',  'Tidak diketahui',   'Gate B3',                'Tidak diketahui',     NOW() - INTERVAL 2 MINUTE);

-- Sumber 3: Catatan pembelian 12 bulan terakhir
INSERT INTO purchases (po_number, po_date, item, quantity, vendor, requested_by, status) VALUES
('PO-0218', CURDATE() - INTERVAL 330 DAY, 'Server Database Penumpang (DB-PAX-01)',          1, 'PT Data Nusantara',  'Divisi IT Infrastruktur', 'Terpasang'),
('PO-0231', CURDATE() - INTERVAL 270 DAY, 'Lisensi Antivirus Endpoint (50 pengguna)',       1, 'PT Aman Digital',    'Divisi IT Infrastruktur', 'Aktif'),
('PO-0244', CURDATE() - INTERVAL 190 DAY, 'Laptop pengganti LT-020 & LT-021',                2, 'PT Komputindo',      'Divisi Check-in',         'Diserahkan ke staf check-in'),
('PO-0252', CURDATE() - INTERVAL 120 DAY, 'Perpanjangan langganan software layar jadwal',  1, 'FlightBoard Ltd.',   'Divisi Operasional',      'Aktif'),
('PO-0267', CURDATE() - INTERVAL 40 DAY,  'Kamera CCTV IP Terminal 2',                      6, 'PT Visi Aman',       'Divisi Keamanan Bandara', 'Diterima di gudang'),
('PO-0270', CURDATE() - INTERVAL 25 DAY,  'Toner printer boarding pass',                    12, 'CV Sumber Cetak',   'Divisi Operasional',      'Diterima');

-- Sumber 4: Lisensi software & kontrak layanan
INSERT INTO licenses (name, kind, vendor, used_for, ends_on) VALUES
('CheckPro — Sistem Check-in',             'Lisensi software',  'CheckPro Systems',   'Server check-in & kiosk',        CURDATE() + INTERVAL 210 DAY),
('Kontrak Dukungan Sistem Bagasi',         'Kontrak dukungan',  'PT Conveya',         'Pengendali sistem bagasi',       CURDATE() - INTERVAL 45 DAY),
('Antivirus Endpoint (50 pengguna)',       'Lisensi software',  'PT Aman Digital',    'Laptop & PC staf',               CURDATE() + INTERVAL 20 DAY),
('FlightBoard — Software Layar Jadwal',    'Lisensi software',  'FlightBoard Ltd.',   'Layar jadwal penerbangan (FIDS)', CURDATE() + INTERVAL 245 DAY),
('Windows 7 — Dukungan Microsoft',          'Dukungan sistem operasi', 'Microsoft',   'PC pengendali layar jadwal',     '2020-01-14'),
('Cadangan Cloud Database Penumpang',      'Layanan cloud',     'PT Data Nusantara',  'Database penumpang (data pribadi)', CURDATE() + INTERVAL 95 DAY),
('Domain & Hosting xyzairport.example',    'Layanan internet',  'PT Webhost Indo',    'Website bandara',                CURDATE() + INTERVAL 150 DAY);

-- Sumber 5: Tiket helpdesk
INSERT INTO tickets (ticket_no, opened_on, reporter, title, description, status) VALUES
('T-1041', CURDATE() - INTERVAL 160 DAY, 'Rina (Operasional)',  'Laptop LT-014 hilang',                           'Laptop LT-014 tertinggal di ruang tunggu Gate A dan tidak ditemukan. Sudah dilaporkan ke keamanan.', 'Ditutup'),
('T-1045', CURDATE() - INTERVAL 120 DAY, 'Budi (Teknik)',       'Kiosk K-07 dibongkar',                           'Kiosk K-07 di Hall B dibongkar saat renovasi. Unit disimpan di gudang, tidak dipasang lagi.',        'Ditutup'),
('T-1050', CURDATE() - INTERVAL 14 DAY,  'Sari (Gate B)',       'Ada Wi-Fi "Gate-B3-Free", siapa yang pasang?',   'Penumpang bertanya soal Wi-Fi gratis di Gate B3. Kami tidak tahu siapa yang memasangnya.',            'Terbuka'),
('T-1052', CURDATE() - INTERVAL 10 DAY,  'Dodi (Operasional)',  'Layar jadwal sering macet',                      'Layar jadwal penerbangan Terminal 1 sering macet. PC pengendalinya masih Windows 7.',                  'Terbuka'),
('T-1055', CURDATE() - INTERVAL 6 DAY,   'Budi (Teknik)',       'Conveyor bagasi error, vendor tidak bisa bantu', 'Vendor menolak memperbaiki karena kontrak dukungan sudah berakhir.',                                  'Terbuka'),
('T-1058', CURDATE() - INTERVAL 4 DAY,   'Andi (Operasional)',  'Butuh ruang simpan file',                        'Penyimpanan kantor penuh, sementara saya pakai NAS pribadi di meja saya untuk file jadwal & daftar penumpang.', 'Terbuka'),
('T-1060', CURDATE() - INTERVAL 2 DAY,   'Lina (Check-in)',     'Database penumpang lambat',                      'Pencarian data penumpang lambat saat jam sibuk pagi.',                                                 'Terbuka');

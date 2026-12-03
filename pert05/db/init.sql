-- Airport Cybersecurity Lab — Pertemuan 05: Identifikasi Aset Kritis
-- Ketergantungan antar-komponen TIDAK disimpan di database: setiap server tiruan
-- (folder hosts/) memantau koneksinya sendiri dan bisa ditelusuri dengan show-connections.
-- Seluruh data fiktif. Tanggal dibuat relatif terhadap hari lab dijalankan.

CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(8) NOT NULL UNIQUE,
    name VARCHAR(80) NOT NULL,
    description VARCHAR(240),
    owner VARCHAR(80),
    hours VARCHAR(40),
    pax_per_hour INT,
    tolerance VARCHAR(80),
    sort_order INT
);

CREATE TABLE IF NOT EXISTS components (
    id INT AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(8) NOT NULL UNIQUE,
    host VARCHAR(40) NOT NULL,
    name VARCHAR(100) NOT NULL,
    layer VARCHAR(20) NOT NULL,
    location VARCHAR(80),
    has_backup TINYINT(1) NOT NULL DEFAULT 0,
    backup_note VARCHAR(160),
    remarks VARCHAR(200),
    sort_order INT
);

-- Komponen yang dipakai LANGSUNG oleh layanan
CREATE TABLE IF NOT EXISTS service_components (
    service_code VARCHAR(8) NOT NULL,
    component_code VARCHAR(8) NOT NULL
);

CREATE TABLE IF NOT EXISTS incidents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    occurred_on DATE,
    title VARCHAR(140) NOT NULL,
    cause VARCHAR(100),
    services_hit VARCHAR(120),
    duration VARCHAR(40),
    flights_delayed INT,
    pax_affected INT,
    notes VARCHAR(240)
);

INSERT INTO services (code, name, description, owner, hours, pax_per_hour, tolerance, sort_order) VALUES
('CHK',  'Check-in',            'Pendaftaran penumpang dan pencetakan boarding pass di konter dan kiosk.',                  'Divisi Layanan Penumpang', '04.00–23.00', 1200, '15 menit',                       1),
('BRD',  'Boarding',            'Pemeriksaan boarding pass di gate sebelum penumpang naik pesawat.',                         'Divisi Operasional Terminal', '05.00–23.30', 1000, '10 menit',                    2),
('BAG',  'Penanganan Bagasi',   'Penyortiran otomatis bagasi tercatat ke pesawat yang benar.',                               'Divisi Teknik Bagasi',     '04.00–24.00',  900, '30 menit',                       3),
('FIDS', 'Layar Jadwal (FIDS)', 'Layar informasi jadwal, gate, dan status penerbangan di seluruh terminal.',                  'Divisi Operasional',       '24 jam',      3000, '60 menit (diumumkan manual lewat pengeras suara)', 4),
('SEC',  'Keamanan (CCTV)',     'Pemantauan dan perekaman kamera area terminal dan gate. Wajib menurut regulasi keamanan bandara.', 'Divisi Keamanan Bandara', '24 jam', 0, 'Tidak boleh terputus (0 menit)', 5),
('WEB',  'Website Bandara',     'Informasi umum bandara dan jadwal penerbangan untuk publik. Pemesanan tiket dilakukan di situs maskapai.', 'Divisi Humas', '24 jam', 150, '24 jam', 6);

INSERT INTO components (code, host, name, layer, location, has_backup, backup_note, remarks, sort_order) VALUES
('KIOSK', 'kiosk', 'Kiosk Check-in (K-01 & K-02)',           'Sistem',        'Terminal 1 Hall A',      1, 'Ada — 2 unit kiosk + konter check-in manual', '', 1),
('CHKSRV', 'srv-checkin', 'Server Check-in (CHK-SRV-01)',           'Sistem',        'Data Center Lt.1',       0, 'Tidak ada', 'Menjalankan aplikasi CheckPro', 2),
('GATE', 'pemindai-gate', 'Pemindai Boarding Pass Gate',            'Sistem',        'Gate A1–A6',             0, 'Tidak ada', '1 pemindai per gate', 3),
('BHS', 'pengendali-bagasi', 'Pengendali Sistem Bagasi (BHS-CTRL-01)', 'Sistem',        'Ruang Bagasi B1',        0, 'Tidak ada', 'Kontrak dukungan vendor sudah berakhir', 4),
('FIDSPC', 'pc-fids', 'PC Pengendali Layar Jadwal',             'Sistem',        'Terminal 1',             0, 'Tidak ada', 'Windows 7', 5),
('NVR', 'perekam-cctv', 'Perekam CCTV (NVR-01) & Kamera',         'Sistem',        'Ruang Kendali Keamanan', 0, 'Tidak ada', '', 6),
('WEBSRV', 'srv-website', 'Server Website (WEB-01)',                'Sistem',        'Data Center Lt.1',       0, 'Tidak ada', '', 7),
('DBPAX', 'db-penumpang', 'Database Penumpang (DB-PAX-01)',         'Sistem',        'Data Center Lt.1',       0, 'Tidak ada server pengganti (data dicadangkan ke cloud tiap malam)', 'Berisi data pribadi penumpang', 8),
('DBOPS', 'db-jadwal', 'Database Jadwal Penerbangan (DB-OPS-01)', 'Sistem',       'Data Center Lt.1',       0, 'Tidak ada', '', 9),
('SWT1', 'switch-t1', 'Switch Jaringan Terminal 1',             'Infrastruktur', 'Terminal 1',             0, 'Tidak ada', '', 10),
('ROUTER', 'router-utama', 'Router Utama',                           'Infrastruktur', 'Data Center Lt.1',       0, 'Tidak ada', 'Semua lalu lintas jaringan bandara melewati router ini', 11),
('POWER', 'ups-dc', 'Listrik & UPS Data Center',              'Infrastruktur', 'Data Center Lt.1',       0, 'Tidak ada genset — UPS hanya bertahan ±25 menit', '', 12),
('ISP', 'internet', 'Koneksi Internet (1 jalur)',             'Pihak Luar',    'PT NetLink (penyedia)',  0, 'Tidak ada jalur kedua', '', 13),
('DCS', 'maskapai-cloud', 'Sistem Reservasi Maskapai (cloud)',      'Pihak Luar',    'Dikelola vendor maskapai', 0, 'Di luar kendali bandara', 'Dipakai untuk mencocokkan data pemesanan', 14);

INSERT INTO service_components (service_code, component_code) VALUES
('CHK', 'KIOSK'), ('CHK', 'CHKSRV'),
('BRD', 'GATE'),
('BAG', 'BHS'),
('FIDS', 'FIDSPC'),
('SEC', 'NVR'),
('WEB', 'WEBSRV');

INSERT INTO incidents (occurred_on, title, cause, services_hit, duration, flights_delayed, pax_affected, notes) VALUES
(CURDATE() - INTERVAL 18 DAY,  'Gangguan sistem reservasi maskapai',      'Sistem Reservasi Maskapai (vendor)', 'Check-in',                      '50 menit',  9, 2100, 'Check-in dialihkan ke proses manual; antrean panjang.'),
(CURDATE() - INTERVAL 31 DAY,  'Kiosk K-02 rusak',                        'Kiosk Check-in',                    'Check-in (sebagian)',           '1 hari',    0,  0,   'Penumpang dialihkan ke K-01 dan konter; antrean bertambah ±10 menit.'),
(CURDATE() - INTERVAL 62 DAY,  'Conveyor bagasi berhenti',                'Pengendali Sistem Bagasi',          'Penanganan Bagasi',             '95 menit', 12, 1400, '1.400 bagasi tertinggal; vendor tidak bisa membantu.'),
(CURDATE() - INTERVAL 94 DAY,  'Rekaman CCTV Gate A terhenti',            'Perekam CCTV',                      'Keamanan (CCTV)',               '20 menit',  0,  0,   'Menjadi temuan audit regulator; bandara menerima teguran tertulis.'),
(CURDATE() - INTERVAL 151 DAY, 'Website bandara tidak bisa diakses',      'Server Website',                    'Website Bandara',               '6 jam',     0,  0,   'Sekitar 300 keluhan di media sosial; operasional tidak terganggu.'),
(CURDATE() - INTERVAL 203 DAY, 'Router utama restart setelah pembaruan gagal', 'Router Utama',                 'Semua layanan',                 '40 menit', 18, 4500, 'Seluruh layanan berhenti bersamaan.'),
(CURDATE() - INTERVAL 322 DAY, 'Pemadaman listrik PLN',                   'Listrik & UPS Data Center',         'Semua layanan',                 '70 menit', 26, 6800, 'UPS habis setelah ±25 menit; tidak ada genset.');

-- Airport Cybersecurity Lab — Pertemuan 06 (gabungan 06 + 07): Kerawanan, Sumber Ancaman & Proteksi
-- Seluruh data fiktif. Temuan pemindaian TIDAK disimpan di sini sebagai "sudah ada": temuan muncul
-- hanya bila pemindai (container scanner) benar-benar mendeteksinya di server tiruan.

CREATE TABLE IF NOT EXISTS findings (
    code VARCHAR(8) PRIMARY KEY,
    plugin VARCHAR(10),                 -- NULL = temuan non-pemindaian
    title VARCHAR(160) NOT NULL,
    source VARCHAR(40) NOT NULL,
    host VARCHAR(60) NOT NULL,
    asset_name VARCHAR(80) NOT NULL,
    severity VARCHAR(10) NOT NULL,
    cvss DECIMAL(3,1),
    cve VARCHAR(20),
    exploited VARCHAR(80),
    description VARCHAR(600),
    solution VARCHAR(300),
    admin_note VARCHAR(300),
    sort_order INT
);

CREATE TABLE IF NOT EXISTS assets (
    name VARCHAR(80) PRIMARY KEY,
    host VARCHAR(40),
    criticality VARCHAR(40) NOT NULL,
    note VARCHAR(200),
    sort_order INT
);

CREATE TABLE IF NOT EXISTS bulletins (
    code VARCHAR(20) PRIMARY KEY,
    published_on DATE,
    publisher VARCHAR(80),
    title VARCHAR(160),
    affected VARCHAR(160),
    summary VARCHAR(600),
    action_text VARCHAR(300)
);

CREATE TABLE IF NOT EXISTS threat_sources (
    name VARCHAR(60) PRIMARY KEY,
    category VARCHAR(20) NOT NULL,
    motive VARCHAR(200),
    method VARCHAR(300),
    favorite_gaps VARCHAR(300),
    sort_order INT
);

CREATE TABLE IF NOT EXISTS controls (
    code VARCHAR(6) PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    kind VARCHAR(20) NOT NULL,          -- Teknis / Administratif / Fisik
    func VARCHAR(12) NOT NULL,          -- Cegah / Deteksi / Pulihkan
    how VARCHAR(300) NOT NULL,          -- perintah atau tindakan
    verify VARCHAR(12),                 -- kunci pemeriksaan otomatis di API/aplikasi
    description VARCHAR(300),
    sort_order INT
);

CREATE TABLE IF NOT EXISTS scenarios (
    code VARCHAR(4) PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    threat VARCHAR(60) NOT NULL,
    story VARCHAR(300)
);

INSERT INTO findings (code, plugin, title, source, host, asset_name, severity, cvss, cve, exploited, description, solution, admin_note, sort_order) VALUES
('F-01', 'PLG-1001', 'Unsupported Operating System (Windows 7)', 'Pemindaian otomatis', 'fids-pc-01 (10.60.2.13)', 'PC Pengendali Layar Jadwal', 'Kritis', 10.0, '—', 'Ya — banyak worm menyasar Windows 7',
 'The host is running Microsoft Windows 7, which is no longer supported by the vendor. No security updates are available, so newly found vulnerabilities will never be fixed.',
 'Upgrade to a supported operating system. If that is not possible, isolate the host from the rest of the network.',
 'Tim IT: aplikasi pengendali layar jadwal hanya berjalan di Windows 7; penggantian PC dijadwalkan tahun depan.', 1),
('F-02', 'PLG-1002', 'Default Administrator Credentials on Network Device', 'Pemindaian otomatis', 'core-router (10.60.2.10)', 'Router Utama', 'Tinggi', 8.8, '—', 'Ya — daftar sandi pabrik tersebar di internet',
 'The web administration interface of the device accepts the vendor default credentials (admin/admin). Anyone on the network can take full control of the device.',
 'Change the administrator password to a strong, unique value and restrict access to the administration interface.',
 NULL, 2),
('F-03', 'PLG-1003', 'PortalCMS < 3.4 Remote Code Execution', 'Pemindaian otomatis', 'web-01 (10.60.1.10)', 'Server Website', 'Kritis', 9.8, 'CVE-2026-31042', 'Lihat buletin keamanan',
 'The installed PortalCMS version is older than 3.4. A remote attacker can run arbitrary commands on the server without logging in.',
 'Upgrade PortalCMS to version 3.4 or later.',
 NULL, 3),
('F-04', 'PLG-1004', 'Wireless Access Point with Default Configuration', 'Pemindaian otomatis', 'TP-LINK_B3F2 (10.60.2.14)', 'Access point tak dikenal (Gate B3)', 'Tinggi', 8.1, '—', 'Tidak diketahui',
 'A wireless access point that is not in the asset inventory was found on the internal network. It uses the factory configuration with WPS enabled, so guests on the Gate B3 Wi-Fi can reach the internal network.',
 'Identify the owner. Disconnect the device if it is not authorised.',
 'Tim jaringan: kami tidak pernah memasang access point di Gate B3.', 4),
('F-05', 'PLG-1005', 'Apache HTTP Server 2.4.49 Path Traversal', 'Pemindaian otomatis', 'chk-srv-01 (10.60.2.11)', 'Server Check-in', 'Kritis', 9.8, 'CVE-2026-41773', 'Ya',
 'A crafted request for a path outside the web root returned HTTP 200. This behaviour matches Apache HTTP Server 2.4.49, which allows reading files outside the web root.',
 'Upgrade Apache HTTP Server to version 2.4.51 or later.',
 'Tim server: setahu kami server check-in tidak memakai Apache. Mohon diverifikasi sebelum dimasukkan ke register.', 5),
('F-06', 'PLG-1008', 'Outdated TLS Protocol Supported (TLS 1.0)', 'Pemindaian otomatis', 'db-pax-01 (10.60.2.12)', 'Database Penumpang', 'Sedang', 5.9, '—', 'Tidak',
 'The database service accepts connections encrypted with TLS 1.0. This old protocol has known weaknesses that allow traffic to be read by someone on the same network.',
 'Accept only TLS 1.2 or later.',
 NULL, 6),
('F-07', NULL, 'Uji Phishing Staf: 30% Mengklik Tautan, 12% Memasukkan Kata Sandi', 'Uji phishing', 'Seluruh akun email staf (120 akun)', 'Akun email & login staf', 'Tinggi', NULL, '—', 'Ya — cara masuk favorit kelompok ransomware',
 'Dalam uji phishing bulan lalu, 36 dari 120 staf mengklik tautan email palsu "pembaruan kata sandi" dan 14 staf memasukkan kata sandinya. Salah satu sandi yang terkumpul masih berlaku untuk login ke server check-in.',
 'Pelatihan kesadaran phishing secara berkala, ditambah verifikasi dua langkah (MFA) agar sandi curian tidak cukup untuk login.',
 'Keparahan dinilai oleh tim pemeriksa (temuan ini bukan hasil pemindaian, jadi tidak memiliki skor CVSS).', 7),
('F-08', NULL, 'Akun Admin Dipakai Bersama Tanpa Verifikasi Dua Langkah (MFA)', 'Pemeriksaan lapangan', 'chk-srv-01 (10.60.2.11)', 'Server Check-in', 'Tinggi', NULL, '—', 'Tidak diketahui',
 'Akun "itadmin" di server check-in dipakai bersama oleh lima petugas IT dan dua mantan petugas yang masih mengingat kata sandinya. Login hanya memerlukan kata sandi.',
 'Wajibkan verifikasi dua langkah (MFA) untuk setiap login dan ganti akun bersama dengan akun pribadi.',
 'Keparahan dinilai oleh tim pemeriksa (temuan ini bukan hasil pemindaian, jadi tidak memiliki skor CVSS).', 8);

-- Tingkat kritis aset diambil dari Critical Asset List (pertemuan 05).
INSERT INTO assets (name, host, criticality, note, sort_order) VALUES
('Router Utama', 'core-router', 'Kritis', 'Semua lalu lintas jaringan bandara melewati router ini', 1),
('Server Check-in', 'chk-srv-01', 'Kritis', 'Menjalankan aplikasi check-in penumpang', 2),
('Database Penumpang', 'db-pax-01', 'Kritis', 'Menyimpan data pribadi penumpang', 3),
('Akun email & login staf', '—', 'Kritis', 'Dipakai untuk masuk ke hampir semua sistem', 4),
('Server Website', 'web-01', 'Pendukung', 'Informasi publik; toleransi gangguan 24 jam', 5),
('PC Pengendali Layar Jadwal', 'fids-pc-01', 'Pendukung', 'Informasi bisa diumumkan manual lewat pengeras suara', 6),
('Access point tak dikenal (Gate B3)', 'TP-LINK_B3F2', 'Belum tercatat', 'Tidak ada di daftar aset; sementara perlakukan sebagai Penting', 7);

INSERT INTO bulletins (code, published_on, publisher, title, affected, summary, action_text) VALUES
('PCMS-2026-02', CURDATE() - INTERVAL 9 DAY, 'PortalCMS Security Team', 'Celah kritis PortalCMS dimanfaatkan untuk mengganti halaman website',
 'PortalCMS versi 3.0 sampai 3.3.x',
 'Celah CVE-2026-31042 kini aktif dimanfaatkan kelompok hacktivist untuk mengganti halaman depan website instansi publik, termasuk beberapa bandara. Serangan berlangsung otomatis dan menyasar setiap server yang terlihat dari internet.',
 'Segera perbarui ke PortalCMS 3.4 atau lebih baru.'),
('MW-2026-003', CURDATE() - INTERVAL 6 DAY, 'MailWave (vendor server email)', 'Kerawanan kritis pada MailWave Server 8',
 'MailWave Server versi 8.0 sampai 8.3',
 'Kerawanan kritis memungkinkan penyerang membaca seluruh kotak surat pada server MailWave yang belum diperbarui. Sedang dieksploitasi aktif.',
 'Perbarui ke MailWave Server 8.4.');

INSERT INTO threat_sources (name, category, motive, method, favorite_gaps, sort_order) VALUES
('Kelompok Ransomware', 'Adversarial', 'Uang: meminta tebusan agar sistem dibuka kembali', 'Masuk lewat email phishing atau perangkat yang lemah, lalu mengunci sistem dan data.', 'Kata sandi bawaan, sistem yang tidak diperbarui, staf yang mudah tertipu phishing', 1),
('Hacktivist', 'Adversarial', 'Pesan politik atau protes; ingin dilihat publik', 'Memanfaatkan celah website yang terlihat dari internet untuk mengganti halaman depan.', 'Software website yang belum diperbarui', 2),
('Orang Dalam Berniat Jahat', 'Adversarial', 'Dendam atau keuntungan pribadi', 'Memakai akses yang masih dimiliki, termasuk akun bersama yang sandinya tidak pernah diganti.', 'Akun bersama, tidak ada MFA, akses mantan pegawai tidak dicabut', 3),
('Kesalahan Manusia', 'Accidental', 'Tidak ada niat jahat', 'Salah klik, salah konfigurasi, atau memasang perangkat tanpa izin.', 'Staf yang belum dilatih, perangkat tidak tercatat', 4),
('Kegagalan Teknis', 'Structural', 'Tidak ada pelaku', 'Perangkat atau software gagal, atau tidak lagi menerima pembaruan dari vendor.', 'Sistem operasi tanpa dukungan, perangkat tunggal tanpa cadangan', 5),
('Bencana & Gangguan Lingkungan', 'Environmental', 'Tidak ada pelaku: alam atau lingkungan', 'Banjir, kebakaran, atau pemadaman listrik yang menghentikan perangkat.', 'Ruang server tanpa proteksi lingkungan, tidak ada cadangan di lokasi lain', 6);

INSERT INTO controls (code, name, kind, func, how, verify, description, sort_order) VALUES
('K-01', 'Ganti sandi bawaan router', 'Teknis', 'Cegah', 'docker exec airport-p6b-router set-admin-password <sandi-baru>', 'router', 'Panel admin router utama memakai sandi kuat dan unik, bukan sandi pabrik.', 1),
('K-02', 'Perbarui PortalCMS', 'Teknis', 'Cegah', 'docker exec airport-p6b-web portalcms-update', 'web', 'Memasang PortalCMS 3.4 yang menutup celah eksekusi perintah jarak jauh.', 2),
('K-03', 'Verifikasi dua langkah (MFA) server check-in', 'Teknis', 'Cegah', 'docker exec airport-p6b-chk-srv mfa-enable', 'mfa', 'Login memerlukan kata sandi dan kode dari aplikasi di HP.', 3),
('K-04', 'Enkripsi koneksi database (TLS 1.2)', 'Teknis', 'Cegah', 'docker exec airport-p6b-db-pax tls-min 1.2', 'tls', 'Database hanya menerima koneksi dengan enkripsi versi aman.', 4),
('K-05', 'Isolasi PC Windows 7 ke zona terisolasi', 'Teknis', 'Cegah', 'docker network disconnect airport-p6b-internal airport-p6b-fids-pc  lalu  docker network connect airport-p6b-terisolasi airport-p6b-fids-pc', 'isolate', 'Kontrol pengganti: PC yang tidak bisa diperbarui dipisahkan dari jaringan internal.', 5),
('K-06', 'Cabut access point tak dikenal', 'Fisik', 'Cegah', 'docker stop airport-p6b-ap-b3   (setara mencabut perangkat dari stopkontak dan kabel jaringan)', 'ap', 'Perangkat liar di Gate B3 dilepas dari jaringan.', 6),
('K-07', 'Pelatihan kesadaran phishing', 'Administratif', 'Cegah', 'Tombol "Catat pelatihan" di halaman ini (kegiatan administratif, tidak ada perintah teknis)', 'training', 'Staf dilatih mengenali email palsu dan melaporkannya.', 7);

INSERT INTO scenarios (code, name, threat, story) VALUES
('S-1', 'Sandi staf dicuri lewat email phishing', 'Kelompok Ransomware', 'Staf menerima email palsu "pembaruan kata sandi", menyerahkan sandinya, lalu penyerang memakai sandi itu untuk login ke server check-in.'),
('S-2', 'Panel router dengan sandi pabrik', 'Kelompok Ransomware', 'Penyerang mencoba sandi pabrik admin/admin pada panel admin router utama.'),
('S-3', 'Mantan petugas memakai akun bersama', 'Orang Dalam Berniat Jahat', 'Mantan petugas IT yang masih ingat sandi akun "itadmin" mencoba login ke server check-in.'),
('S-4', 'Halaman website diganti', 'Hacktivist', 'Penyerang memanfaatkan celah PortalCMS versi lama untuk mengganti halaman depan website bandara.'),
('S-5', 'Penyadapan koneksi database', 'Orang Dalam Berniat Jahat', 'Seseorang di jaringan internal mencoba tersambung ke Database Penumpang dengan enkripsi lama yang mudah disadap.'),
('S-6', 'Penyusup lewat Wi-Fi Gate B3', 'Kesalahan Manusia', 'Penumpang di ruang tunggu Gate B3 masuk ke access point tak dikenal, lalu mencoba menjangkau jaringan internal.'),
('S-7', 'Worm menyerang PC Windows 7', 'Kegagalan Teknis', 'Program jahat yang menyebar sendiri mencoba menginfeksi PC Windows 7 lalu menular ke server internal lain.');

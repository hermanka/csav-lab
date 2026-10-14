# Airport Cybersecurity Lab — Pertemuan 02C
## Topik: Data Pribadi, Ancaman & Defense in Depth (gabungan)

Varian gabungan: Simulasi 1 (Kiosk) dan Simulasi 2 (Cek Booking) diambil dari pert02b, Simulasi 3 (Boarding Gate) dari pert02. Semua panduan pengerjaan tidak lagi tampil di halaman, melainkan tersembunyi di balik tombol **❓ Panduan** (panel geser / drawer) di tiap subsistem, agar tampilan menyerupai sistem bandara sungguhan.

> **Port 8080–8083, sama seperti pert02.** Karena itu pert02c dan pert02 tidak bisa berjalan bersamaan. Hentikan salah satunya lebih dulu (`docker compose down`). Nama container `airport-p2c-*`, berbeda dari lab lain.

---

## 🛠️ Teknologi Lab

- **Docker Compose** (orkestrasi 6 container)
- **PHP 8.3 + Apache**, **MariaDB 11**, **PHP cURL / PDO MySQL**
- **Vanilla HTML / CSS / JavaScript**

---

## 🚀 Menjalankan Lab

Dari direktori `pert02c`:

```bash
docker compose up -d --build
docker compose ps
```

Akses subsistem:

- **http://localhost:8080** — Operations Hub (Portal)
- **http://localhost:8081** — Self Check-in Kiosk (Simulasi 1)
- **http://localhost:8082** — Cek Status Booking (Simulasi 2)
- **http://localhost:8083** — Boarding Gate Terminal (Simulasi 3)

Pada tiap halaman, klik **❓ Panduan** (pojok kanan bawah) untuk melihat langkah kerja dan tugas.

---

## 🔬 Tiga Simulasi

| # | Subsistem | Gerakan | Kelemahan | Lapisan DiD |
|---|---|---|---|---|
| 1 | Self Check-in Kiosk (:8081) | Mengamati boarding pass yang mencetak data berlebih | Minimisasi data | Data |
| 2 | Cek Status Booking (:8082) | Mengubah nomor e-tiket di alamat (`?no=`) | IDOR / Broken Object Level Authorization (OWASP API1) | Application |
| 3 | Boarding Gate (:8083) | Memeriksa respons API di DevTools Network | Excessive Data Exposure pada endpoint agregat (OWASP API3) | Data |

Catatan: Simulasi 3 memerlukan Developer Tools (F12) > tab Network untuk memeriksa bahwa `stats_handler.php` mengembalikan manifes lengkap meski monitor hanya menampilkan angka.

---

## 📋 Data Latihan

Semua data fiktif. Nomor e-tiket = kolom `id` penumpang (1, 2, 3, …).

| No E-Tiket | Nama | Kode booking | Penerbangan | Tujuan |
|:--:|---|---|---|---|
| 1 | Ahmad Fauzi | `ABC123` | GA-102 | Jakarta |
| 2 | Siti Rahmawati | `DEF456` | GA-102 | Jakarta |
| 3 | Budi Santoso | `GHI789` | GA-102 | Jakarta |
| 4 | Rina Kartika | `JKL012` | GA-102 | Jakarta |
| 5 | Michael Johnathan | `MNO345` | QZ-701 | Bali |

Tersedia pula penumpang bernomor 6–13.

---

## 🧭 Elemen Panduan (drawer)

- Tombol **❓ Panduan** mengambang di pojok kanan bawah tiap halaman.
- Diklik → panel panduan menggeser masuk dari kanan, berisi langkah kerja + tugas khusus halaman itu.
- Ditutup dengan tombol ×, klik area gelap, atau tekan `Esc`.
- Default tertutup; tampilan utama tetap bersih seperti sistem nyata.
- Data dummy (kode booking, nomor e-tiket) tetap tampil di halaman karena memang perlu diketik.

---

## 🔄 Reset & Pemecahan Masalah

```bash
docker compose logs -f
docker exec -it airport-p2c-db mariadb -u airport -pairport airport
docker compose down -v && docker compose up -d --build
```

Jika port 8080–8083 terpakai, pastikan pert02 (atau lab lain di port sama) sudah `docker compose down`.

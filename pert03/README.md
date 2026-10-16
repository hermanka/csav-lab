# Airport Cybersecurity Lab — Pertemuan 03
## Topik: NIST Cybersecurity Framework — Audit "Airport Security"

Lab simulasi untuk mengenal **NIST Cybersecurity Framework (CSF 2.0)** melalui praktik **mengaudit sebuah aplikasi bandara yang realistis**. Praktikan berperan sebagai auditor keamanan: menelusuri sistem **SkyPort — Airport Operations System**, menilai kesiapannya terhadap enam fungsi NIST CSF, dan mencatat temuan pada **Lembar Kerja NIST CSF Checklist** (dokumen terpisah). Dirancang mudah diikuti tanpa pengalaman cybersecurity maupun IT.

## 🛠️ Teknologi Lab

- **Docker Compose** (4 container)
- **PHP 8.3 + Apache**, **MariaDB 11**
- **PHP cURL** (komunikasi antar-service) & **PDO MySQL** (akses database)
- **Vanilla HTML / CSS / JavaScript** (desain flat, sama seperti pert01 & pert02)

## 🚀 Menjalankan Lab

Dari direktori `pert03`:

```bash
docker compose up -d --build
docker compose ps
```

Akses:

- **http://localhost:8080** — Operations Hub (Portal, pembingkai lab)
- **http://localhost:8081** — SkyPort Operations System (aplikasi yang diaudit)

> Port 8080–8081 sama seperti pert01/pert02 — jalankan satu lab pada satu waktu (`docker compose down` untuk menghentikan). Nama container `airport-p3-*`.

### Kredensial latihan (SkyPort)

| Pengguna | Sandi | Peran |
|---|---|---|
| `admin` | `admin123` | Administrator |
| `staff1` | `staff1` | Petugas Operasional |
| `staff2` | `staff2` | Petugas Check-in |

## 🧭 NIST CSF — enam fungsi

| Kode | Fungsi | Analogi bandara |
|---|---|---|
| **GV** | Govern | Aturan main & penanggung jawab keamanan |
| **ID** | Identify | Mengenali aset & data yang dijaga |
| **PR** | Protect | Login, sandi, hak akses, penyamaran data |
| **DE** | Detect | Log aktivitas & peringatan |
| **RS** | Respond | Lapor & tangani insiden |
| **RC** | Recover | Cadangan & pemulihan layanan |

## 🔬 Alur Praktikum

1. Buka http://localhost:8080, lalu masuk ke SkyPort (8081) dengan kredensial latihan.
2. Klik tombol **❓ Panduan** di pojok kanan bawah untuk melihat peran auditor dan daftar hal yang perlu diperiksa.
3. Telusuri setiap halaman: Dashboard, Data Penumpang, Akun Staf, Riwayat Aktivitas, Kebijakan Keamanan.
4. Untuk tiap fungsi NIST CSF, nilai apakah kontrolnya **Ada / Belum ada / Perlu perbaikan**, catat buktinya (halaman/fitur), dan tulis rekomendasi.
5. Tuangkan semuanya ke **Lembar Kerja NIST CSF Checklist** (dibagikan dosen).

### Contoh hal yang akan ditemukan
- Tidak ada tombol **Logout** maupun batas sesi (Protect).
- Nomor paspor & data pribadi tampil penuh tanpa penyamaran (Protect).
- Semua akun melihat semua data tanpa pembatasan peran (Protect).
- Halaman **Kebijakan Keamanan** kosong, tanpa penanggung jawab (Govern).
- Catatan aktivitas sangat minim, tanpa peringatan (Detect).
- Tidak ada fitur lapor insiden (Respond) maupun tanda cadangan data (Recover).

## 🔄 Reset & Eksplorasi Docker

```bash
docker compose ps
docker compose logs -f
docker exec -it airport-p3-db mariadb -u airport -pairport airport
docker compose down -v && docker compose up -d --build
```

## 📌 Catatan Pembelajaran

- Fokus: mengenali kerangka NIST CSF dan menerapkannya sebagai lensa audit, bukan eksploitasi.
- Kelemahan pada SkyPort **sengaja** ditanam sebagai bahan audit (data fiktif, hanya untuk lab lokal).
- SkyPort berbicara ke Airport API yang menyimpan data di MariaDB — contoh aplikasi nyata dengan backend dan database.

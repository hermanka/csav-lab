# Airport Cybersecurity Lab — Pertemuan 05
## Topik: Identifikasi Aset Kritis — "Critical Asset List + Dependency Map"

Lab simulasi untuk mengenal **identifikasi aset kritis** dan **pemetaan ketergantungan**. Praktikan berperan sebagai analis Pusat Kendali Operasi (AOCC): menelusuri **OpsView — Airport Operations Control Center**, menelusuri koneksi antar-server tiruan dari terminal untuk memetakan rantai Layanan → Sistem → Infrastruktur, mengujinya dengan menghentikan server sungguhan (`docker stop`), lalu menyusun **Critical Asset List** dan **Dependency Map** pada lembar kerja terpisah. Lanjutan dari pert04 (Asset Register); dirancang mudah diikuti tanpa pengalaman IT.

## 🛠️ Teknologi Lab

- **Docker Compose** (18 container: 4 inti + 14 server tiruan)
- **PHP 8.3 + Apache**, **MariaDB 11**, **PHP cURL** & **PDO MySQL**
- **Alpine Linux + BusyBox** untuk server tiruan (±1 MB RAM per server)
- **Vanilla HTML / CSS / JavaScript**

## 🚀 Menjalankan Lab

Dari direktori `pert05`:

```bash
docker compose up -d --build
docker compose ps
```

Akses:

- **http://localhost:8080** — Operations Hub (Portal)
- **http://localhost:8081** — OpsView Airport Operations Control Center

> Port 8080–8081 sama seperti lab lain — jalankan satu lab pada satu waktu (`docker compose down` untuk menghentikan). Nama container `airport-p5-*`. OpsView tidak memakai login.

## 🗂️ Menu OpsView

| Menu | Isi |
|---|---|
| **Status Layanan** | Status langsung 6 layanan dan 14 server, diperbarui otomatis tiap 3 detik |
| **Katalog Layanan** | Pemilik, jam operasi, penumpang per jam, batas toleransi gangguan, komponen langsung |
| **Komponen Sistem** | 14 komponen: nama host, lapisan, lokasi, cadangan, status |
| **Riwayat Gangguan** | 7 gangguan masa lalu dengan durasi, penerbangan tertunda, penumpang terdampak |

## 🖥️ Server tiruan

Setiap komponen OpsView dijalankan sebagai server kecil (`airport-p5-<host>`). Setiap server terus memeriksa server lain yang ia butuhkan. Ketergantungan **tidak** ditampilkan di OpsView; praktikan menelusurinya sendiri:

```bash
docker exec airport-p5-srv-checkin show-connections   # koneksi yang dibutuhkan server ini
docker stop  airport-p5-<host>                          # uji: hentikan satu server
docker start airport-p5-<host>                          # nyalakan kembali
```

Status Layanan berubah dalam beberapa detik setelah server dihentikan atau dinyalakan.

## 🔒 Keamanan untuk komputer host

Server tiruan berjalan hanya-baca, tanpa hak istimewa (`cap_drop: ALL`, `no-new-privileges`, user non-root), tanpa port ke luar, dan hanya di jaringan internal Docker. Satu-satunya tempat menulis adalah tmpfs `/state` di memori container. Tidak ada docker socket yang dipasang.

## 🔄 Reset

```bash
docker compose up -d                                  # nyalakan lagi semua server yang dihentikan
docker compose down -v && docker compose up -d --build  # mulai dari awal
```

## 📌 Catatan Pembelajaran

- Fokus: tingkat kritis ditentukan oleh dampak, ketergantungan, dan ada-tidaknya cadangan — bukan oleh harga atau ukuran aset.
- Kaitan: pert04 menghasilkan Asset Register (aset apa saja); pert05 memilah mana yang kritis dan bagaimana keterkaitannya (NIST CSF *Identify* — ID.AM & ID.RA).
- Seluruh data fiktif, hanya untuk lab lokal.

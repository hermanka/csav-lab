# Airport Cybersecurity Lab — Pertemuan 06 (gabungan 06 + 07)
## Topik: Kerawanan, Sumber Ancaman & Proteksi — "Temukan, Tutup, Buktikan"

Lab simulasi gabungan materi pertemuan 06 (kerawanan dan sumber ancaman) dan 07 (proteksi). Praktikan berperan sebagai analis keamanan XYZ Airport: **memindai** server bandara sungguhan dengan pemindai kerawanan, **menyaring** temuan yang keliru, **menilai** prioritasnya, **memasang kontrol** dengan perintah nyata, lalu **membuktikan** hasilnya dengan pindai ulang dan serangan tiruan. Hasil kerja (Vulnerability Register, Control Matrix, Security Design) ditulis di lembar kerja terpisah. Dirancang untuk praktikan non-IT.

## 🛠️ Teknologi Lab

- **Docker Compose** (12 container: 4 inti + 6 server dan perangkat tiruan + pemindai + penyerang tiruan)
- **PHP 8.3 + Apache**, **MariaDB 11**, **PHP cURL** & **PDO MySQL**
- **Alpine Linux + BusyBox** untuk server tiruan
- **Empat jaringan Docker** sebagai zona: Publik, Internal, Terisolasi, dan Wi-Fi Gate B3

## 🚀 Menjalankan Lab

Dari direktori `pert06b`:

```bash
docker compose up -d --build
docker compose ps
```

Akses:

- **http://localhost:8080** — Operations Hub (Portal)
- **http://localhost:8081** — SentryGuard Vulnerability & Protection Console

> Port 8080–8081 sama seperti lab lain — jalankan satu lab pada satu waktu (`docker compose down` untuk menghentikan). Nama container `airport-p6b-*`. SentryGuard tidak memakai login.

## 🗂️ Menu SentryGuard

| Menu | Isi |
|---|---|
| **Dasbor** | Kondisi langsung server, jumlah temuan, kontrol terpasang, dan hasil uji terakhir |
| **Laporan Pemindaian** | Hasil pemindaian terakhir (hanya muncul setelah pemindai dijalankan) dan temuan di luar pemindaian |
| **Buletin Keamanan** | Peringatan dari vendor dan CSIRT |
| **Aset & Ancaman** | Tingkat kritis aset (pertemuan 05), matriks prioritas, dan profil sumber ancaman |
| **Kontrol** | Daftar kontrol, cara memasangnya, dan statusnya yang dibaca langsung dari server |
| **Uji Ketahanan** | Penyerang tiruan menjalankan tujuh skenario serangan; hasil uji pertama dan terakhir dibandingkan |
| **Zona Jaringan** | Penempatan server di setiap zona, dibaca dari jaringan yang benar-benar tersambung |

## 🖥️ Perintah terminal

```bash
docker exec airport-p6b-scanner scan        # pindai kerawanan server bandara
docker exec airport-p6b-scanner inventory   # daftar software terpasang, untuk dicocokkan dengan buletin
docker exec airport-p6b-<server> status     # kondisi satu server
```

Perintah untuk memasang setiap kontrol tersedia di menu **Kontrol**. Panduan langkah kerja ada di tombol **❓ Panduan** SentryGuard.

## 🔒 Keamanan untuk komputer host

Server tiruan, pemindai, dan penyerang tiruan berjalan hanya-baca, tanpa hak istimewa (`cap_drop: ALL`, `no-new-privileges`, user non-root), tanpa port ke luar, dan hanya di jaringan internal Docker. Satu-satunya tempat menulis adalah tmpfs `/state` di memori container. "Serangan" hanya berupa pesan teks antar-container lab. Tidak ada docker socket yang dipasang.

## 🔄 Reset

Perubahan pada server dan zona hanya tersimpan di memori container dan jaringan lab. Untuk kembali ke kondisi awal:

```bash
docker compose down
docker compose up -d
```

Tombol **Reset catatan** di SentryGuard hanya mengosongkan catatan pelatihan dan hasil uji di browser.

## 📌 Catatan Pembelajaran

- Fokus: kerawanan ditemukan dari bukti, disaring sebelum dicatat, diprioritaskan dengan tingkat kritis aset, lalu ditutup dengan kontrol yang hasilnya dibuktikan.
- Kaitan: pertemuan 04 (Asset Register) dan 05 (Critical Asset List) menjadi dasar prioritas; NIST CSF 2.0 *Identify* (ID.RA) dan *Protect* (PR.AA, PR.AT, PR.DS, PR.PS, PR.IR).
- Lab ini menggantikan pert06 dan pert07 sebagai satu pertemuan. Folder lama tidak diubah.
- Seluruh data fiktif, hanya untuk lab lokal.

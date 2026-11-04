# Airport Cybersecurity Lab — Pertemuan 04
## Topik: Konsep Asset Management — "Airport Asset Register"

Lab simulasi untuk mengenal **manajemen aset** melalui praktik **menyusun Asset Register** sebuah bandara. Praktikan berperan sebagai Tim Inventarisasi Aset: menelusuri portal IT **AeroDesk — IT Service & Asset Portal**, mencocokkan lima sumber informasi yang saling tidak lengkap, lalu menuangkan hasilnya ke **Lembar Kerja Asset Register** (dokumen terpisah). Dirancang mudah diikuti tanpa pengalaman cybersecurity maupun IT.

## 🛠️ Teknologi Lab

- **Docker Compose** (4 container)
- **PHP 8.3 + Apache**, **MariaDB 11**
- **PHP cURL** (komunikasi antar-service) & **PDO MySQL** (akses database)
- **Vanilla HTML / CSS / JavaScript** (desain flat, sama seperti pert01–pert03)

## 🚀 Menjalankan Lab

Dari direktori `pert04`:

```bash
docker compose up -d --build
docker compose ps
```

Akses:

- **http://localhost:8080** — Operations Hub (Portal, pembingkai lab)
- **http://localhost:8081** — AeroDesk IT Service & Asset Portal (sumber informasi aset)

> Port 8080–8081 sama seperti lab lain — jalankan satu lab pada satu waktu (`docker compose down` untuk menghentikan). Nama container `airport-p4-*`. AeroDesk tidak memakai login.

## 🗂️ Lima sumber informasi di AeroDesk

| Menu | Isi | Peran dalam lab |
|---|---|---|
| **Inventaris Aset** | 15 aset dari spreadsheet 2023, banyak pemilik kosong | Daftar resmi yang usang |
| **Perangkat Terhubung** | 17 perangkat yang aktif di jaringan | Kondisi nyata saat ini |
| **Pembelian** | 6 pengadaan 12 bulan terakhir | Aset baru yang belum dicatat |
| **Lisensi & Kontrak** | 7 software/layanan dan masa berlakunya | Aset software & layanan |
| **Tiket Helpdesk** | 7 laporan staf | Petunjuk aset hilang/tidak dikenal |

## 🧩 Empat kategori aset

| Kategori | Contoh |
|---|---|
| **Hardware** | Server, kiosk, laptop, kamera CCTV |
| **Software** | Sistem check-in, software layar jadwal, antivirus |
| **Data** | Database penumpang (data pribadi) |
| **Layanan** | Kontrak dukungan vendor, cadangan cloud, hosting website |

## 🔬 Alur Praktikum

1. Buka http://localhost:8080, lalu masuk ke AeroDesk (8081).
2. Klik tombol **❓ Panduan** di pojok kanan bawah untuk melihat peran dan langkah kerja.
3. Salin aset dari **Inventaris Aset**, lalu cocokkan dengan **Perangkat Terhubung**, **Pembelian**, **Lisensi & Kontrak**, dan **Tiket Helpdesk**.
4. Untuk tiap aset tentukan kategori, lokasi, pemilik, tingkat kepentingan (Tinggi/Sedang/Rendah), dan status.
5. Tuangkan semuanya ke **Lembar Kerja Asset Register** beserta temuan dan rekomendasi.

### Temuan yang sengaja ditanam
1. Access point Wi-Fi tak dikenal `TP-LINK_B3F2` di Gate B3 (shadow IT) — terhubung, tidak tercatat; dikonfirmasi tiket T-1050.
2. NAS pribadi `MyCloud-Andi` berisi file daftar penumpang — terhubung, tidak tercatat; tiket T-1058.
3. Kiosk K-07 masih tercatat padahal sudah dibongkar — tidak terlihat di jaringan; tiket T-1045.
4. Laptop LT-014 masih tercatat padahal hilang — tiket T-1041.
5. PC layar jadwal (`fids-pc-01`) memakai Windows 7, dukungan berakhir 14-01-2020; tiket T-1052.
6. 6 kamera CCTV Terminal 2 sudah dibeli (PO-0267) tetapi belum dicatat; 2 laptop baru LT-020/021 (PO-0244) juga belum.
7. Kontrak dukungan sistem bagasi sudah berakhir; tiket T-1055.
8. Server & database penumpang (`db-pax-01`, PO-0218) tidak ada di inventaris — aset data belum pernah dicatat.

Tambahan: banyak aset tanpa pemilik, inventaris tidak diperbarui sejak 2023, antivirus hampir berakhir, dan toner printer (PO-0270) adalah barang habis pakai — bukan aset yang perlu didaftar.

## 🔄 Reset & Eksplorasi Docker

```bash
docker compose ps
docker compose logs -f
docker exec -it airport-p4-db mariadb -u airport -pairport airport
docker compose down -v && docker compose up -d --build
```

## 📌 Catatan Pembelajaran

- Fokus: memahami bahwa aset mencakup hardware, software, data, dan layanan; setiap aset perlu pemilik dan tingkat kepentingan; aset yang tidak tercatat tidak bisa dilindungi.
- Kaitan dengan pert03: Asset Register adalah dasar fungsi **Identify (ID)** pada NIST CSF.
- Seluruh data fiktif, hanya untuk lab lokal.

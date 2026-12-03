<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>XYZ International Airport — Operations Hub</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header class="topbar">
  <div class="brand">
    <div class="brand-mark">✈</div>
    <div>
      <strong>XYZ AIRPORT</strong>
      <small>Operations Hub & Intranet</small>
    </div>
  </div>
  <span class="badge">LAB PERT 05 · ASET KRITIS</span>
</header>

<main class="container">
  <section class="hero">
    <div>
      <p class="eyebrow">LABORATORY EXPERIMENT</p>
      <h1>Identifikasi Aset Kritis</h1>
      <p>Bandara sedang menyusun rencana keberlangsungan operasi. Sebagai analis Pusat Kendali Operasi (AOCC), tentukan aset mana yang paling kritis dan petakan ketergantungan antar-layanan, sistem, dan infrastruktur menggunakan "OpsView".</p>
    </div>
    <div class="hero-icon">🎯</div>
  </section>

  <section class="section-title">
    <p class="eyebrow">SISTEM SUMBER INFORMASI</p>
    <h2>Mulai Praktikum</h2>
  </section>

  <div class="cards">
    <a class="card" href="http://localhost:8081">
      <div class="icon purple">🖥️</div>
      <h3>OpsView — Airport Operations Control Center</h3>
      <p>Status layanan, katalog layanan, komponen sistem beserta ketergantungannya, riwayat gangguan, dan simulasi gangguan.</p>
      <span class="action">Buka OpsView (:8081) →</span>
    </a>

    <div class="card">
      <div class="icon blue">📋</div>
      <h3>Lembar Kerja: Critical Asset List &amp; Dependency Map</h3>
      <p>Petakan rantai ketergantungan Layanan → Sistem → Infrastruktur, uji dengan simulasi, lalu nilai dan urutkan aset kritis pada lembar kerja terpisah.</p>
      <span class="action">Dibagikan oleh dosen</span>
    </div>
  </div>

  <section class="info">
    <strong>Virtual Airport Laboratory — Pertemuan 05</strong>
    <p>Tidak perlu pengalaman IT. Buka OpsView, klik tombol <b>❓ Panduan</b> di pojok kanan bawah, lalu telusuri setiap menu sambil mengisi lembar kerja. Menghentikan server tiruan dengan docker stop aman dicoba berulang kali; jalankan docker compose up -d untuk menyalakan semuanya kembali. Seluruh data fiktif.</p>
  </section>
</main>

<footer>Airport Cybersecurity Lab · Pertemuan 05 · Identifikasi Aset Kritis</footer>
</body>
</html>

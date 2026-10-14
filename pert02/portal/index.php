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
  <span class="badge">LAB PERT 02C · DATA PRIVACY & DiD</span>
</header>

<main class="container">
  <section class="hero">
    <div>
      <p class="eyebrow">AIRPORT OPERATIONS</p>
      <h1>Sistem Operasional Penumpang</h1>
      <p>Pusat akses ke tiga sistem layanan penumpang XYZ International Airport. Pilih sistem untuk mulai bekerja.</p>
    </div>
    <div class="hero-icon">🛡️</div>
  </section>

  <section class="section-title">
    <p class="eyebrow">AIRPORT SUBSYSTEMS</p>
    <h2>Sistem Tersedia</h2>
  </section>

  <div class="cards">
    <a class="card" href="http://localhost:8081" target="_blank">
      <div class="icon blue">🎫</div>
      <h3>Self Check-in Kiosk</h3>
      <p>Kiosk check-in mandiri di area keberangkatan. Penumpang memasukkan kode booking untuk mencetak boarding pass.</p>
      <span class="action">Buka Kiosk (:8081) →</span>
    </a>

    <a class="card" href="http://localhost:8082" target="_blank">
      <div class="icon orange">🔖</div>
      <h3>Cek Status Booking</h3>
      <p>Layanan mandiri daring bagi penumpang untuk memeriksa status pemesanan dengan nomor e-tiket.</p>
      <span class="action">Buka Cek Booking (:8082) →</span>
    </a>

    <a class="card" href="http://localhost:8083" target="_blank">
      <div class="icon purple">🚪</div>
      <h3>Boarding Gate Terminal</h3>
      <p>Terminal verifikasi boarding pass di Gate A12 dan monitor progres boarding penerbangan.</p>
      <span class="action">Buka Boarding Gate (:8083) →</span>
    </a>
  </div>
</main>

<footer>Airport Cybersecurity Lab · Pertemuan 02C · Data Pribadi, Ancaman & Defense in Depth</footer>

<!-- ===== Panduan Praktikum (drawer) ===== -->
<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan praktikum">❓ Panduan</button>
<div class="panduan-backdrop" id="panduanBackdrop"></div>
<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true">
  <div class="panduan-head">
    <strong>📋 Panduan Praktikum</strong>
    <button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button>
  </div>
  <div class="panduan-body">
    <h4>Peran Anda: Security Analyst</h4>
    <p>Anda mengaudit aliran data pribadi penumpang pada tiga sistem bandara. Tujuannya menemukan di mana data bocor dan lapisan pertahanan mana yang gagal.</p>
    <p><strong>Urutan pengerjaan</strong></p>
    <ol>
      <li><strong>Self Check-in Kiosk</strong> (:8081) — mengamati.</li>
      <li><strong>Cek Status Booking</strong> (:8082) — mengubah satu angka.</li>
      <li><strong>Boarding Gate</strong> (:8083) — memeriksa lalu lintas data.</li>
    </ol>
    <p>Di setiap halaman, klik tombol <strong>❓ Panduan</strong> di pojok kanan bawah untuk langkah kerja dan tugas yang rinci.</p>
    <p><strong>Luaran</strong></p>
    <ul>
      <li>Threat Worksheet — data yang terekspos, dampak, risk level, lapisan yang gagal.</li>
      <li>Defense Layer Mapping — kondisi tiap lapisan dan rekomendasi perbaikan.</li>
    </ul>
    <p>Catatan: pada tiap sistem, tanyakan "apakah data yang dibagikan lebih banyak daripada yang diperlukan?"</p>
  </div>
</aside>

<script>
(function(){
  var b=document.getElementById('panduanBtn'),
      d=document.getElementById('panduanDrawer'),
      bg=document.getElementById('panduanBackdrop'),
      c=document.getElementById('panduanClose');
  function openD(){d.classList.add('open');bg.classList.add('open');d.setAttribute('aria-hidden','false');}
  function closeD(){d.classList.remove('open');bg.classList.remove('open');d.setAttribute('aria-hidden','true');}
  b.addEventListener('click',openD);
  c.addEventListener('click',closeD);
  bg.addEventListener('click',closeD);
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeD();});
})();
</script>
</body>
</html>

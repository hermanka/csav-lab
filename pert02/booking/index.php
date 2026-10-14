<?php
// SIMULASI 2 - Cek Status Booking
// Nomor e-tiket diambil dari parameter URL (?no=) lalu diteruskan ke API apa adanya.
// Tidak ada pemeriksaan apakah pengunjung benar-benar pemilik tiket tersebut (IDOR).
$api = getenv('API_URL') ?: 'http://api';
$no = isset($_GET['no']) ? (int)$_GET['no'] : 0;

$passenger = null;
$errorMsg = null;

if ($no > 0) {
    $ch = curl_init($api . '/booking/' . $no);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5
    ]);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($response === false) {
        $errorMsg = 'Layanan tidak dapat dihubungi. Coba lagi.';
    } else {
        $data = json_decode($response, true);
        if ($httpCode === 200 && !empty($data['success'])) {
            $passenger = $data['passenger'];
        } else {
            $errorMsg = $data['message'] ?? 'Nomor e-tiket tidak ditemukan.';
        }
    }
}

function h($v) { return htmlspecialchars($v ?? '-', ENT_QUOTES, 'UTF-8'); }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>XYZ International Airport — Cek Status Booking</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div>
    <strong>XYZ AIRPORT · CEK STATUS BOOKING</strong>
    <small>Layanan Mandiri Penumpang</small>
  </div>
  <a href="http://localhost:8080">← Operations Hub</a>
</header>

<main>
  <div class="heading">
    <p>LAYANAN PENUMPANG ONLINE</p>
    <h1>Cek Status Booking Anda</h1>
    <span>Masukkan nomor e-tiket Anda untuk melihat detail pemesanan.</span>
  </div>

  <section class="panel search-panel">
    <form method="get" action="index.php">
      <label>
        Nomor E-Tiket
        <input type="number" name="no" min="1" placeholder="mis. 1" value="<?= $no > 0 ? h($no) : '' ?>" required>
      </label>
      <button type="submit">Lihat Booking Saya</button>
    </form>
    <div class="hint">
      <strong>Nomor e-tiket latihan:</strong> 1 (Ahmad Fauzi), 2 (Siti Rahmawati), 3 (Budi Santoso), 4 (Rina Kartika).
    </div>
  </section>

  <?php if ($errorMsg): ?>
    <div class="error-state"><?= h($errorMsg) ?></div>
  <?php endif; ?>

  <?php if ($passenger): ?>
    <section class="panel detail-panel">
      <div class="detail-head">
        <h2>Detail Pemesanan — E-Tiket #<?= h($no) ?></h2>
        <span class="badge <?= $passenger['checked_in'] ? 'badge-green' : 'badge-gray' ?>">
          <?= $passenger['checked_in'] ? 'Sudah Check-in' : 'Belum Check-in' ?>
        </span>
      </div>

      <div class="detail-grid">
        <div class="detail-item"><span>Nama Lengkap</span><strong><?= h($passenger['full_name']) ?></strong></div>
        <div class="detail-item"><span>Penerbangan</span><strong><?= h($passenger['flight_number']) ?> → <?= h($passenger['destination']) ?></strong></div>
        <div class="detail-item"><span>Kursi</span><strong><?= h($passenger['seat']) ?></strong></div>
        <div class="detail-item"><span>Kode Booking</span><strong><?= h($passenger['booking_reference']) ?></strong></div>
        <div class="detail-item"><span>Nomor Paspor</span><strong><?= h($passenger['passport_number']) ?></strong></div>
        <div class="detail-item"><span>Tanggal Lahir</span><strong><?= h($passenger['date_of_birth']) ?></strong></div>
        <div class="detail-item"><span>Kewarganegaraan</span><strong><?= h($passenger['nationality']) ?></strong></div>
        <div class="detail-item"><span>Email</span><strong><?= h($passenger['email']) ?></strong></div>
        <div class="detail-item"><span>Nomor Telepon</span><strong><?= h($passenger['phone']) ?></strong></div>
        <div class="detail-item"><span>Kontak Darurat</span><strong><?= h($passenger['emergency_contact']) ?></strong></div>
        <div class="detail-item"><span>Kartu (4 digit)</span><strong>**** **** **** <?= h($passenger['credit_card_last4']) ?></strong></div>
        <div class="detail-item"><span>Alamat Tagihan</span><strong><?= h($passenger['billing_address']) ?></strong></div>
      </div>
    </section>
  <?php endif; ?>
</main>

<!-- ===== Panduan Praktikum (drawer) ===== -->
<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan praktikum">❓ Panduan</button>
<div class="panduan-backdrop" id="panduanBackdrop"></div>
<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true">
  <div class="panduan-head">
    <strong>📋 Panduan Praktikum</strong>
    <button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button>
  </div>
  <div class="panduan-body">
    <h4>Simulasi 2 — Cek Status Booking</h4>
    <p><em>Gerakan: mengubah satu angka.</em> Ini layanan publik agar penumpang mengecek pesanannya sendiri dengan nomor e-tiket.</p>
    <p><strong>Langkah kerja</strong></p>
    <ol>
      <li>Masukkan nomor e-tiket <code>1</code>, anggap tiket milik Anda.</li>
      <li>Perhatikan alamat browser — ada bagian <code>?no=1</code>.</li>
      <li>Ubah angkanya menjadi <code>?no=2</code>, <code>?no=3</code>, dan seterusnya, lalu tekan Enter.</li>
    </ol>
    <p><strong>Tugas</strong></p>
    <ol>
      <li>Tabel penelusuran (6.A): buka minimal lima nomor selain milik Anda; catat nama dan jenis data pribadi yang terlihat.</li>
      <li>Hitung: dari nomor 1–13, berapa orang yang datanya bisa Anda lihat tanpa izin?</li>
      <li>Tuliskan beda "saya sudah masuk ke halaman" dengan "halaman ini memang milik saya".</li>
    </ol>
    <p><strong>Pertanyaan pemandu</strong></p>
    <ul>
      <li>Apakah sistem meminta bukti kepemilikan, atau cukup menebak nomor?</li>
      <li>Apa yang seharusnya diperiksa server sebelum menampilkan data seseorang?</li>
    </ul>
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

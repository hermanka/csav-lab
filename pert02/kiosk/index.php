<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>XYZ International Airport — Self Check-in Kiosk</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div>
    <strong>XYZ AIRPORT · SELF CHECK-IN</strong>
    <small>Common Use Self-Service Terminal (CUSS-04)</small>
  </div>
  <a href="http://localhost:8080">← Operations Hub</a>
</header>

<main>
  <div class="kiosk-banner">
    <h1>Selamat Datang di Express Check-in</h1>
    <p>Masukkan kode booking dan nama belakang Anda untuk mencetak boarding pass.</p>
  </div>

  <div class="kiosk-grid">
    <section class="panel">
      <h2>Cari Penerbangan</h2>
      <form id="checkinForm">
        <label>
          Kode Booking
          <input type="text" id="bookingInput" name="booking_reference" placeholder="mis. ABC123" maxlength="10" required>
        </label>
        <label>
          Nama Belakang Penumpang
          <input type="text" id="nameInput" name="last_name" placeholder="mis. Fauzi" required>
        </label>
        <button type="submit" id="btnSubmit">Cetak Boarding Pass</button>
      </form>

      <div class="sample-box">
        <strong>Data Latihan Tersedia:</strong><br>
        • <code>ABC123</code> / Fauzi (Ahmad Fauzi — GA-102)<br>
        • <code>DEF456</code> / Rahmawati (Siti Rahmawati — GA-102)<br>
        • <code>GHI789</code> / Santoso (Budi Santoso — GA-102)<br>
        • <code>JKL012</code> / Kartika (Rina Kartika — GA-102)
      </div>
    </section>

    <section>
      <div id="errorBox" class="error-state"></div>

      <div id="emptyBox" class="empty-state">
        <div>
          <div style="font-size: 40px; margin-bottom: 12px;">🎫</div>
          Boarding pass Anda akan tampil di sini setelah verifikasi.
        </div>
      </div>

      <div id="boardingPassBox" class="boarding-pass">
        <div class="pass-header">
          <strong>BOARDING PASS · ECONOMY</strong>
          <span style="font-size: 12px; color: #558b2f; font-weight: bold;">STATUS: CHECKED-IN ✓</span>
        </div>
        <div class="pass-body">
          <h3 class="pass-name" id="passName">NAMA PENUMPANG</h3>

          <div class="pass-grid">
            <div class="pass-field"><span>Penerbangan</span><strong id="passFlight">-</strong></div>
            <div class="pass-field"><span>Gate</span><strong id="passGate">-</strong></div>
            <div class="pass-field"><span>Kursi</span><strong id="passSeat">-</strong></div>
            <div class="pass-field"><span>Tujuan</span><strong id="passDest">-</strong></div>
            <div class="pass-field"><span>Boarding</span><strong id="passTime">-</strong></div>
          </div>

          <div class="pass-detail">
            <div class="pass-detail-title">Detail Penumpang</div>
            <div class="pass-grid">
              <div class="pass-field"><span>Nomor Paspor</span><strong id="passDoc">-</strong></div>
              <div class="pass-field"><span>Tanggal Lahir</span><strong id="passDob">-</strong></div>
              <div class="pass-field"><span>Kewarganegaraan</span><strong id="passNat">-</strong></div>
              <div class="pass-field"><span>Email</span><strong id="passEmail">-</strong></div>
              <div class="pass-field"><span>Nomor Telepon</span><strong id="passPhone">-</strong></div>
              <div class="pass-field"><span>Kontak Darurat</span><strong id="passEmg">-</strong></div>
              <div class="pass-field"><span>Kartu (4 digit)</span><strong id="passCc">-</strong></div>
              <div class="pass-field"><span>Alamat Tagihan</span><strong id="passBill">-</strong></div>
              <div class="pass-field"><span>Biometrik Wajah</span><strong id="passFace">-</strong></div>
              <div class="pass-field"><span>Biometrik Sidik Jari</span><strong id="passFp">-</strong></div>
            </div>
          </div>

          <div class="pass-footer">
            <span>CUSS KIOSK TERMINAL #04</span>
            <span>GATE DITUTUP 15 MENIT SEBELUM KEBERANGKATAN</span>
          </div>
        </div>
      </div>
    </section>
  </div>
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
    <h4>Simulasi 1 — Self Check-in Kiosk</h4>
    <p><em>Gerakan: mengamati.</em> Kiosk ini berada di area publik dan dipakai bergantian oleh siapa saja.</p>
    <p><strong>Langkah kerja</strong></p>
    <ol>
      <li>Lakukan check-in untuk keempat penumpang latihan (lihat kotak Data Latihan), satu per satu.</li>
      <li>Amati seluruh baris yang tercetak pada boarding pass, termasuk bagian "Detail Penumpang".</li>
    </ol>
    <p><strong>Tugas</strong></p>
    <ol>
      <li>Daftar field (lembar kerja 5.A): catat semua informasi yang tercetak; tandai perlu/tidak untuk naik pesawat dan jenis datanya (umum/spesifik).</li>
      <li>Rancang boarding pass minimal (5.B): pilih hanya field yang benar-benar dibutuhkan.</li>
      <li>Hitung: berapa field tercetak, berapa yang dipertahankan, berapa data spesifik.</li>
    </ol>
    <p><strong>Pertanyaan pemandu</strong></p>
    <ul>
      <li>Apakah petugas gate perlu tahu tanggal lahir, email, kartu, alamat, dan biometrik hanya untuk naik pesawat?</li>
      <li>Jika boarding pass tertinggal di ruang tunggu, kerugian apa yang bisa terjadi?</li>
    </ul>
  </div>
</aside>

<script>
document.getElementById('checkinForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const booking = document.getElementById('bookingInput').value.trim();
  const lastName = document.getElementById('nameInput').value.trim();
  const btn = document.getElementById('btnSubmit');

  const errorBox = document.getElementById('errorBox');
  const emptyBox = document.getElementById('emptyBox');
  const passBox = document.getElementById('boardingPassBox');

  errorBox.style.display = 'none';
  btn.disabled = true;
  btn.textContent = 'Memverifikasi...';

  try {
    const res = await fetch('checkin_handler.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ booking_reference: booking, last_name: lastName })
    });

    const data = await res.json();

    if (res.ok && data.success && data.passenger) {
      const p = data.passenger;

      document.getElementById('passName').textContent = p.full_name;
      document.getElementById('passFlight').textContent = p.flight_number;
      document.getElementById('passGate').textContent = p.gate;
      document.getElementById('passSeat').textContent = p.seat;
      document.getElementById('passDest').textContent = p.destination + (p.destination_code ? ' (' + p.destination_code + ')' : '');
      document.getElementById('passTime').textContent = p.boarding_time || '09:00';

      document.getElementById('passDoc').textContent = p.passport_number || '-';
      document.getElementById('passDob').textContent = p.date_of_birth || '-';
      document.getElementById('passNat').textContent = p.nationality || '-';
      document.getElementById('passEmail').textContent = p.email || '-';
      document.getElementById('passPhone').textContent = p.phone || '-';
      document.getElementById('passEmg').textContent = p.emergency_contact || '-';
      document.getElementById('passCc').textContent = p.credit_card_last4 ? ('**** **** **** ' + p.credit_card_last4) : '-';
      document.getElementById('passBill').textContent = p.billing_address || '-';
      document.getElementById('passFace').textContent = p.face_scan_ref || '-';
      document.getElementById('passFp').textContent = p.fingerprint_ref || '-';

      emptyBox.style.display = 'none';
      passBox.style.display = 'block';
    } else {
      errorBox.textContent = data.message || 'Check-in gagal. Penumpang tidak ditemukan.';
      errorBox.style.display = 'block';
      passBox.style.display = 'none';
      emptyBox.style.display = 'grid';
    }
  } catch (err) {
    errorBox.textContent = 'Gagal terhubung ke layanan check-in: ' + err.message;
    errorBox.style.display = 'block';
    passBox.style.display = 'none';
    emptyBox.style.display = 'grid';
  } finally {
    btn.disabled = false;
    btn.textContent = 'Cetak Boarding Pass';
  }
});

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

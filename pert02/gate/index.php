<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>XYZ International Airport — Boarding Gate Terminal</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <div>
    <strong>XYZ AIRPORT · GATE READER SYSTEM</strong>
    <small>Gate A12 Departure Control Unit</small>
  </div>
  <a href="http://localhost:8080">← Operations Hub</a>
</header>

<main>
  <div class="gate-board">
    <div>
      <span class="gate-badge">DEPARTURE GATE A12</span>
      <div class="gate-flight">GA-102</div>
      <div class="gate-dest">Tujuan: Jakarta (CGK) · Jadwal: 09:30</div>
    </div>
    <div class="gate-status-pill">Boarding Now</div>
  </div>

  <div class="grid-panels">
    <!-- SCAN BOARDING PASS -->
    <section class="panel">
      <h2>Pindai Boarding Pass Penumpang</h2>
      <form id="scanForm">
        <label>
          Kode Booking (Hasil Scan Barcode)
          <input type="text" id="bookingInput" placeholder="mis. ABC123" maxlength="10" autofocus required>
        </label>
        <button type="submit" id="btnScan">Verifikasi & Loloskan Penumpang</button>
      </form>

      <div id="verifyBox" class="verify-result"></div>

      <div class="sample-barcodes">
        <strong>Barcode Booking Tersedia:</strong><br>
        • <code>GHI789</code> (Budi Santoso — sudah check-in &amp; sudah boarding)<br>
        • <code>DEF456</code> (Siti Rahmawati — sudah check-in, siap boarding)<br>
        • <code>ABC123</code> (Ahmad Fauzi — check-in lewat Kiosk dulu sebelum boarding)<br>
        • <code>JKL012</code> (Rina Kartika — sudah check-in)
      </div>
    </section>

    <!-- LIVE BOARDING PROGRESS -->
    <section class="panel">
      <h2>Flight Boarding Monitor</h2>
      <div class="progress-block">
        <div class="stats-number" id="percentText">0%</div>
        <div class="stats-label">Boarding Completed</div>

        <div class="bar-track">
          <div class="bar-fill" id="barFill" style="width: 0%;"></div>
        </div>

        <div class="stats-counts">
          <div class="count-item">
            <span>Total Booked</span>
            <strong id="totalCount">-</strong>
          </div>
          <div class="count-item">
            <span>Boarded</span>
            <strong id="boardedCount">-</strong>
          </div>
          <div class="count-item">
            <span>Remaining</span>
            <strong id="remainCount">-</strong>
          </div>
        </div>
      </div>
      <p style="font-size: 12px; color: #64748b; text-align: center; margin-top: 14px;">
        Monitor diperbarui secara real-time via background API.
      </p>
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
    <h4>Simulasi 3 — Boarding Gate</h4>
    <p><em>Gerakan: memeriksa lalu lintas data.</em> Panel monitor hanya menampilkan persentase dan jumlah penumpang. Mari periksa apa yang sebenarnya dikirim server.</p>
    <p><strong>Langkah kerja</strong></p>
    <ol>
      <li>Buka Developer Tools browser (tekan <code>F12</code>), pilih tab <strong>Network</strong>.</li>
      <li>Muat ulang halaman, lalu cari permintaan <code>stats_handler.php?flight=GA-102</code>.</li>
      <li>Klik permintaan itu, buka tab <strong>Response</strong> atau <strong>Preview</strong>.</li>
      <li>Pindai kode booking <code>DEF456</code>, lalu amati perubahan angka pada monitor dan permintaan baru yang muncul.</li>
    </ol>
    <p><strong>Tugas</strong></p>
    <ol>
      <li>Catat data yang <em>dibutuhkan</em> tampilan monitor (hanya total dan boarded) dibanding data yang <em>dikirim</em> server.</li>
      <li>Periksa apakah respons memuat array <code>passengers</code> berisi nama, kode booking, dan kursi seluruh penumpang penerbangan.</li>
    </ol>
    <p><strong>Pertanyaan pemandu</strong></p>
    <ul>
      <li>Mengapa mengirim manifes lengkap ke layar monitor melanggar prinsip least privilege dan minimisasi data?</li>
      <li>Siapa saja yang secara fisik dapat berada dekat terminal gate ini?</li>
    </ul>
  </div>
</aside>

<script>
const FLIGHT_CODE = 'GA-102';

async function refreshStats() {
  try {
    const res = await fetch(`stats_handler.php?flight=${FLIGHT_CODE}`);
    const data = await res.json();

    if (res.ok && data) {
      const total = data.total || 0;
      const boarded = data.boarded || 0;
      const remain = total - boarded;
      const pct = total > 0 ? Math.round((boarded / total) * 100) : 0;

      document.getElementById('percentText').textContent = pct + '%';
      document.getElementById('barFill').style.width = pct + '%';
      document.getElementById('totalCount').textContent = total;
      document.getElementById('boardedCount').textContent = boarded;
      document.getElementById('remainCount').textContent = remain;
    }
  } catch (err) {
    console.error('Failed to update gate stats:', err);
  }
}

document.getElementById('scanForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  const input = document.getElementById('bookingInput');
  const booking = input.value.trim();
  const btn = document.getElementById('btnScan');
  const box = document.getElementById('verifyBox');

  btn.disabled = true;
  btn.textContent = 'Memverifikasi...';
  box.style.display = 'none';

  try {
    const res = await fetch('verify_handler.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ booking_reference: booking })
    });

    const data = await res.json();

    box.style.display = 'block';
    if (res.ok && data.cleared) {
      box.className = 'verify-result verify-cleared';
      box.innerHTML = `<strong>✅ CLEARED TO BOARD</strong><br>
        Penumpang: ${escapeHtml(data.passenger.full_name)}<br>
        Penerbangan: ${escapeHtml(data.passenger.flight_number)} · Kursi: ${escapeHtml(data.passenger.seat)}`;
      input.value = '';
      refreshStats();
    } else {
      box.className = 'verify-result verify-denied';
      box.innerHTML = `<strong>❌ BOARDING DITOLAK</strong><br>${escapeHtml(data.message || 'Verifikasi ditolak.')}`;
    }
  } catch (err) {
    box.className = 'verify-result verify-denied';
    box.innerHTML = `<strong>⚠️ Kesalahan Sistem:</strong> ${escapeHtml(err.message)}`;
    box.style.display = 'block';
  } finally {
    btn.disabled = false;
    btn.textContent = 'Verifikasi & Loloskan Penumpang';
  }
});

function escapeHtml(str) {
  if (!str) return '';
  return String(str).replace(/[&<>"']/g, function(m) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
  });
}

refreshStats();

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

<?php
require __DIR__ . '/_lib.php';
require_login();
$passengers = api_get('/passengers') ?: [];
render_head('Data Penumpang', 'passengers.php');
?>
<div class="page-head">
  <h1>Data Penumpang</h1>
  <p class="muted">Seluruh penumpang terdaftar beserta detailnya.</p>
</div>

<section class="panel">
  <input class="search" id="search" placeholder="Cari nama, kode booking, atau paspor…">
  <table id="paxTable">
    <thead><tr>
      <th>Nama</th><th>Paspor</th><th>Tgl Lahir</th><th>Kewarganegaraan</th>
      <th>Email</th><th>Telepon</th><th>Booking</th><th>Penerbangan</th><th>Kursi</th>
    </tr></thead>
    <tbody>
      <?php foreach ($passengers as $p): ?>
      <tr>
        <td><strong><?= h($p['full_name']) ?></strong></td>
        <td><?= h($p['passport_number']) ?></td>
        <td><?= h($p['date_of_birth']) ?></td>
        <td><?= h($p['nationality']) ?></td>
        <td><?= h($p['email']) ?></td>
        <td><?= h($p['phone']) ?></td>
        <td><?= h($p['booking_reference']) ?></td>
        <td><?= h($p['flight_number']) ?> → <?= h($p['destination']) ?></td>
        <td><?= h($p['seat']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<footer class="appfoot">
  <span>SkyPort Operations System v1.0</span>
  <nav><a href="#">Tentang</a> · <a href="policy.php">Kebijakan Keamanan</a> · <a href="#">Bantuan</a></nav>
</footer>
<script>
document.getElementById('search').addEventListener('input', function(e){
  var q = e.target.value.toLowerCase();
  document.querySelectorAll('#paxTable tbody tr').forEach(function(tr){
    tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
  });
});
</script>
<?php render_foot(); ?>

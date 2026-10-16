<?php
require __DIR__ . '/_lib.php';
require_login();
$user = $_SESSION['user'];
$flights = api_get('/flights') ?: [];
$passengers = api_get('/passengers') ?: [];
render_head('Dashboard', 'dashboard.php');
?>
<div class="page-head">
  <h1>Selamat datang, <?= h($user['full_name']) ?></h1>
  <p class="muted">Ringkasan operasi bandara hari ini.</p>
</div>

<div class="stat-row">
  <div class="stat"><b><?= count($flights) ?></b><span>Penerbangan hari ini</span></div>
  <div class="stat"><b><?= count($passengers) ?></b><span>Penumpang terdaftar</span></div>
  <div class="stat"><b>3</b><span>Akun staf aktif</span></div>
</div>

<section class="panel">
  <h2>Jadwal Penerbangan</h2>
  <table>
    <thead><tr><th>Penerbangan</th><th>Tujuan</th><th>Gate</th><th>Berangkat</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($flights as $f): ?>
      <tr>
        <td><strong><?= h($f['flight_number']) ?></strong></td>
        <td><?= h($f['destination']) ?></td>
        <td><?= h($f['gate']) ?></td>
        <td><?= h(substr($f['departure_time'], 0, 5)) ?></td>
        <td><?= h($f['status']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<section class="quick">
  <a class="qcard" href="passengers.php"><b>Data Penumpang</b><span>Lihat daftar & detail penumpang</span></a>
  <a class="qcard" href="users.php"><b>Akun Staf</b><span>Kelola pengguna sistem</span></a>
  <a class="qcard" href="activity.php"><b>Riwayat Aktivitas</b><span>Catatan login</span></a>
</section>

<footer class="appfoot">
  <span>SkyPort Operations System v1.0</span>
  <nav><a href="#">Tentang</a> · <a href="policy.php">Kebijakan Keamanan</a> · <a href="#">Bantuan</a></nav>
</footer>
<?php render_foot(); ?>

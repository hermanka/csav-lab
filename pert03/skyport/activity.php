<?php
require __DIR__ . '/_lib.php';
require_login();
$user = $_SESSION['user'];
$act = api_get('/activity/' . (int)$user['id']) ?: [];
render_head('Riwayat Aktivitas', 'activity.php');
?>
<div class="page-head">
  <h1>Riwayat Aktivitas</h1>
  <p class="muted">Catatan aktivitas akun Anda.</p>
</div>

<section class="panel">
  <table>
    <thead><tr><th>Pengguna</th><th>Peristiwa</th><th>Waktu</th></tr></thead>
    <tbody>
      <tr>
        <td><strong><?= h($act['full_name'] ?? $user['full_name']) ?></strong></td>
        <td>Login berhasil</td>
        <td><?= h($act['last_login'] ?? '-') ?></td>
      </tr>
    </tbody>
  </table>
  <p class="note">Sistem hanya mencatat waktu login terakhir akun yang sedang masuk. Tidak ada catatan aktivitas lain, akses data, maupun peringatan keamanan.</p>
</section>

<footer class="appfoot">
  <span>SkyPort Operations System v1.0</span>
  <nav><a href="#">Tentang</a> · <a href="policy.php">Kebijakan Keamanan</a> · <a href="#">Bantuan</a></nav>
</footer>
<?php render_foot(); ?>

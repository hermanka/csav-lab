<?php
require __DIR__ . '/_lib.php';
require_login();
$users = api_get('/users') ?: [];
render_head('Akun Staf', 'users.php');
?>
<div class="page-head">
  <h1>Akun Staf</h1>
  <p class="muted">Daftar pengguna yang memiliki akses ke SkyPort.</p>
</div>

<section class="panel">
  <table>
    <thead><tr><th>Nama Pengguna</th><th>Nama Lengkap</th><th>Peran</th><th>Login Terakhir</th></tr></thead>
    <tbody>
      <?php foreach ($users as $u): ?>
      <tr>
        <td><strong><?= h($u['username']) ?></strong></td>
        <td><?= h($u['full_name']) ?></td>
        <td><?= h($u['role']) ?></td>
        <td><?= h($u['last_login'] ?: 'Belum pernah') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">Semua akun dapat mengakses seluruh menu dan data pada sistem ini.</p>
</section>

<footer class="appfoot">
  <span>SkyPort Operations System v1.0</span>
  <nav><a href="#">Tentang</a> · <a href="policy.php">Kebijakan Keamanan</a> · <a href="#">Bantuan</a></nav>
</footer>
<?php render_foot(); ?>

<?php
require __DIR__ . '/_lib.php';
require_login();
render_head('Kebijakan Keamanan', 'policy.php');
?>
<div class="page-head">
  <h1>Kebijakan Keamanan</h1>
  <p class="muted">Dokumen kebijakan keamanan informasi SkyPort.</p>
</div>

<section class="panel empty-policy">
  <div class="empty-ico">🚧</div>
  <h2>Halaman belum tersedia</h2>
  <p>Kebijakan keamanan informasi sedang disusun dan akan diterbitkan kemudian.</p>
  <p class="muted">Belum ada penanggung jawab keamanan yang ditetapkan.</p>
</section>

<footer class="appfoot">
  <span>SkyPort Operations System v1.0</span>
  <nav><a href="#">Tentang</a> · <a href="policy.php">Kebijakan Keamanan</a> · <a href="#">Bantuan</a></nav>
</footer>
<?php render_foot(); ?>

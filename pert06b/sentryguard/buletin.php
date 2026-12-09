<?php
require __DIR__ . '/_lib.php';
handle_post();
render_head('Buletin Keamanan', 'buletin.php');
?>
<div class="page-head">
  <h1>Buletin Keamanan</h1>
  <p class="muted">Peringatan dari vendor dan CSIRT. Buletin hanya penting bila produk yang disebut memang dipakai bandara.</p>
</div>

<?php foreach (bulletins() as $b): ?>
<section class="panel">
  <h2><?= h($b['title']) ?></h2>
  <p class="muted"><?= h($b['code']) ?> · <?= h($b['publisher']) ?> · <?= h(date('d-m-Y', strtotime($b['published_on']))) ?></p>
  <table class="kv">
    <tbody>
      <tr><td>Produk terdampak</td><td><?= h($b['affected']) ?></td></tr>
      <tr><td>Ringkasan</td><td><?= h($b['summary']) ?></td></tr>
      <tr><td>Tindakan</td><td><?= h($b['action_text']) ?></td></tr>
    </tbody>
  </table>
</section>
<?php endforeach; ?>

<section class="panel">
  <h2>Cocokkan dengan software yang terpasang</h2>
  <p>Daftar software diambil langsung dari server yang bisa dijangkau pemindai:</p>
  <code class="cmd">docker exec airport-p6b-scanner inventory</code>
</section>
<?php render_foot(); ?>

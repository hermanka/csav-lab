<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/incidents') ?: [];
render_head('Riwayat Gangguan', 'incidents.php');
?>
<div class="page-head">
  <h1>Riwayat Gangguan</h1>
  <p class="muted">Catatan gangguan operasional 12 bulan terakhir beserta dampaknya.</p>
</div>

<section class="panel">
  <table>
    <thead><tr><th>Tanggal</th><th>Kejadian &amp; Penyebab</th><th>Layanan Terdampak</th><th>Durasi</th><th>Penerbangan Tertunda</th><th>Penumpang Terdampak</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= tgl($r['occurred_on']) ?></td>
        <td><strong><?= h($r['title']) ?></strong><div class="desc">Penyebab: <?= h($r['cause']) ?>. <?= h($r['notes']) ?></div></td>
        <td><?= h($r['services_hit']) ?></td>
        <td><?= h($r['duration']) ?></td>
        <td><?= (int)$r['flights_delayed'] ?></td>
        <td><?= number_format((int)$r['pax_affected'], 0, ',', '.') ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

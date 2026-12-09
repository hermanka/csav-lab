<?php
require __DIR__ . '/_lib.php';
handle_post();
$rep = report();
$fs = findings();
$byPlugin = [];
foreach ($fs as $f) if ($f['plugin']) $byPlugin[$f['plugin']] = $f;
render_head('Laporan Pemindaian', 'laporan.php');
?>
<div class="page-head">
  <h1>Laporan Pemindaian</h1>
  <p class="muted">Hasil pemindaian kerawanan terakhir dari SentryScan, ditambah temuan dari kegiatan di luar pemindaian.</p>
</div>

<section class="panel">
  <?php if (empty($rep['reachable'])): ?>
    <div class="flash bad">Pemindai tidak terjangkau. Pastikan container airport-p6b-scanner berstatus Up.</div>
  <?php elseif (!$rep['time']): ?>
    <h2>Belum ada pemindaian</h2>
    <p>Jalankan pemindai dari terminal, lalu muat ulang halaman ini:</p>
    <code class="cmd">docker exec airport-p6b-scanner scan</code>
  <?php else: ?>
    <h2>Hasil pemindaian <?= h($rep['time']) ?></h2>
    <table>
      <thead><tr><th>Kode</th><th>Temuan (judul asli laporan)</th><th>Host</th><th>Keparahan</th><th>CVSS</th><th></th></tr></thead>
      <tbody>
        <?php if (!$rep['hits']): ?><tr><td colspan="6" class="muted">Tidak ada temuan pada pemindaian ini.</td></tr><?php endif; ?>
        <?php foreach ($rep['hits'] as $hit): $f = $byPlugin[$hit['plugin']] ?? null; if (!$f) continue; ?>
        <tr>
          <td><b><?= h($f['code']) ?></b><div class="desc"><?= h($hit['plugin']) ?></div></td>
          <td><?= h($f['title']) ?><div class="desc">Bukti: <?= h($hit['evidence']) ?></div></td>
          <td class="nowrap"><?= h($hit['host']) ?><div class="desc"><?= h($hit['ip']) ?></div></td>
          <td><span class="lvl <?= sev_class($f['severity']) ?>"><?= h($f['severity']) ?></span></td>
          <td><?= h($f['cvss']) ?></td>
          <td><a href="temuan.php?code=<?= h($f['code']) ?>">Detail →</a></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php if ($rep['unreachable']): ?>
    <p class="note">Tidak terjangkau dari pemindai: <?= h(implode(', ', array_map(fn($u) => $u['host'] . ' (' . $u['ip'] . ')', $rep['unreachable']))) ?>. Server yang tidak terjangkau tidak bisa diperiksa; itu tidak sama dengan "aman".</p>
    <?php endif; ?>
    <p class="note">Laporan hanya mencerminkan kondisi saat pemindaian. Setelah memasang kontrol, pindai ulang untuk melihat perubahannya.</p>
  <?php endif; ?>
</section>

<section class="panel">
  <h2>Temuan di luar pemindaian</h2>
  <table>
    <thead><tr><th>Kode</th><th>Temuan</th><th>Sumber</th><th>Keparahan</th><th></th></tr></thead>
    <tbody>
      <?php foreach ($fs as $f): if ($f['plugin']) continue; ?>
      <tr>
        <td><b><?= h($f['code']) ?></b></td>
        <td><?= h($f['title']) ?></td>
        <td><?= h($f['source']) ?></td>
        <td><span class="lvl <?= sev_class($f['severity']) ?>"><?= h($f['severity']) ?></span></td>
        <td><a href="temuan.php?code=<?= h($f['code']) ?>">Detail →</a></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

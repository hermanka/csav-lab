<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/licenses') ?: [];
render_head('Lisensi & Kontrak', 'licenses.php');
?>
<div class="page-head">
  <h1>Lisensi &amp; Kontrak</h1>
  <p class="muted">Software berlisensi dan layanan dari vendor beserta masa berlakunya.</p>
</div>

<section class="panel">
  <?php render_search('licTable', 'Cari nama, vendor, atau sistem…'); ?>
  <table id="licTable">
    <thead><tr><th>Nama</th><th>Jenis</th><th>Vendor</th><th>Dipakai Untuk</th><th>Berlaku Sampai</th><th>Masa Berlaku</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r):
        $d = (int)$r['days_left'];
        if ($d < 0)       { $cls = 'bad';  $txt = 'Berakhir ' . abs($d) . ' hari lalu'; }
        elseif ($d <= 30) { $cls = 'warn'; $txt = 'Sisa ' . $d . ' hari'; }
        else              { $cls = 'ok';   $txt = 'Sisa ' . $d . ' hari'; }
      ?>
      <tr>
        <td><strong><?= h($r['name']) ?></strong></td>
        <td><?= h($r['kind']) ?></td>
        <td><?= h($r['vendor']) ?></td>
        <td><?= h($r['used_for']) ?></td>
        <td><?= tgl($r['ends_on']) ?></td>
        <td><span class="tag <?= $cls ?>"><?= h($txt) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

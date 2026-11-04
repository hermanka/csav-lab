<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/inventory') ?: [];
render_head('Inventaris Aset', 'inventory.php');
?>
<div class="page-head">
  <h1>Inventaris Aset</h1>
  <p class="muted">Daftar aset resmi Divisi IT.</p>
</div>

<div class="banner">ℹ️ Data diimpor dari spreadsheet <b>inventaris_IT_2023.xlsx</b>. Terakhir diperbarui: Maret 2023.</div>

<section class="panel">
  <?php render_search('invTable', 'Cari kode, nama, atau lokasi…'); ?>
  <table id="invTable">
    <thead><tr><th>Kode</th><th>Nama Aset</th><th>Jenis</th><th>Lokasi</th><th>Pemilik</th><th>Dicatat</th><th>Keterangan</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['asset_code']) ?></td>
        <td><strong><?= h($r['asset_name']) ?></strong></td>
        <td><?= h($r['asset_type']) ?></td>
        <td><?= h($r['location']) ?></td>
        <td><?= $r['owner'] !== '' ? h($r['owner']) : '<span class="blank">—</span>' ?></td>
        <td><?= tgl($r['recorded_on']) ?></td>
        <td><?= h($r['remarks']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">Total <?= count($rows) ?> aset tercatat.</p>
</section>
<?php render_foot(); ?>

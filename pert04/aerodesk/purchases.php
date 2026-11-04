<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/purchases') ?: [];
render_head('Pembelian', 'purchases.php');
?>
<div class="page-head">
  <h1>Pembelian</h1>
  <p class="muted">Catatan pengadaan barang &amp; jasa IT selama 12 bulan terakhir.</p>
</div>

<section class="panel">
  <?php render_search('poTable', 'Cari nomor PO, barang, atau vendor…'); ?>
  <table id="poTable">
    <thead><tr><th>No. PO</th><th>Tanggal</th><th>Barang / Jasa</th><th>Jumlah</th><th>Vendor</th><th>Diminta Oleh</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['po_number']) ?></td>
        <td><?= tgl($r['po_date']) ?></td>
        <td><strong><?= h($r['item']) ?></strong></td>
        <td><?= (int)$r['quantity'] ?></td>
        <td><?= h($r['vendor']) ?></td>
        <td><?= h($r['requested_by']) ?></td>
        <td><?= h($r['status']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

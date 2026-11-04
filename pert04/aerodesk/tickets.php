<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/tickets') ?: [];
render_head('Tiket Helpdesk', 'tickets.php');
?>
<div class="page-head">
  <h1>Tiket Helpdesk</h1>
  <p class="muted">Laporan masalah dan permintaan dari staf bandara.</p>
</div>

<section class="panel">
  <?php render_search('tkTable', 'Cari nomor tiket, pelapor, atau isi…'); ?>
  <table id="tkTable">
    <thead><tr><th>No.</th><th>Tanggal</th><th>Pelapor</th><th>Judul &amp; Uraian</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><?= h($r['ticket_no']) ?></td>
        <td><?= tgl($r['opened_on']) ?></td>
        <td><?= h($r['reporter']) ?></td>
        <td><strong><?= h($r['title']) ?></strong><div class="desc"><?= h($r['description']) ?></div></td>
        <td><span class="tag <?= $r['status'] === 'Terbuka' ? 'warn' : 'ok' ?>"><?= h($r['status']) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

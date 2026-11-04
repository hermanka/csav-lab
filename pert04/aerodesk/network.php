<?php
require __DIR__ . '/_lib.php';
$rows = api_get('/network') ?: [];
render_head('Perangkat Terhubung', 'network.php');
?>
<div class="page-head">
  <h1>Perangkat Terhubung</h1>
  <p class="muted">Perangkat yang terdeteksi aktif di jaringan bandara.</p>
</div>

<section class="panel">
  <div class="live"><span class="pulse"></span> Pemantauan jaringan aktif · <?= count($rows) ?> perangkat terdeteksi</div>
  <?php render_search('netTable', 'Cari nama perangkat, alamat, atau lokasi…'); ?>
  <table id="netTable">
    <thead><tr><th>Nama Perangkat</th><th>Alamat IP</th><th>Jenis</th><th>Lokasi</th><th>Sistem Operasi</th><th>Terakhir Terlihat</th></tr></thead>
    <tbody>
      <?php foreach ($rows as $r): ?>
      <tr>
        <td><strong><?= h($r['hostname']) ?></strong></td>
        <td><code><?= h($r['ip_address']) ?></code></td>
        <td><?= h($r['device_type']) ?></td>
        <td><?= h($r['location']) ?></td>
        <td><?= h($r['operating_system']) ?></td>
        <td><?= h(date('d-m-Y H:i', strtotime($r['last_seen']))) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">Hanya perangkat yang sedang menyala dan terhubung yang tampil di sini.</p>
</section>
<?php render_foot(); ?>

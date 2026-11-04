<?php
require __DIR__ . '/_lib.php';
$s = api_get('/summary') ?: ['inventory' => 0, 'network' => 0, 'open_tickets' => 0, 'contracts_due' => 0];
$tickets = array_slice(api_get('/tickets') ?: [], 0, 4);
render_head('Dashboard', 'index.php');
?>
<div class="page-head">
  <h1>Dashboard</h1>
  <p class="muted">Ringkasan layanan IT dan aset XYZ International Airport.</p>
</div>

<div class="stat-row four">
  <div class="stat"><b><?= (int)$s['inventory'] ?></b><span>Aset di inventaris</span></div>
  <div class="stat"><b><?= (int)$s['network'] ?></b><span>Perangkat terhubung saat ini</span></div>
  <div class="stat"><b><?= (int)$s['open_tickets'] ?></b><span>Tiket helpdesk terbuka</span></div>
  <div class="stat"><b><?= (int)$s['contracts_due'] ?></b><span>Lisensi/kontrak berakhir ≤ 30 hari</span></div>
</div>

<div class="quick">
  <a class="qcard" href="inventory.php"><b>Inventaris Aset</b><span>Daftar aset yang tercatat resmi</span></a>
  <a class="qcard" href="network.php"><b>Perangkat Terhubung</b><span>Perangkat yang aktif di jaringan bandara</span></a>
  <a class="qcard" href="purchases.php"><b>Pembelian</b><span>Catatan pengadaan 12 bulan terakhir</span></a>
  <a class="qcard" href="licenses.php"><b>Lisensi &amp; Kontrak</b><span>Software dan layanan dari vendor</span></a>
  <a class="qcard" href="tickets.php"><b>Tiket Helpdesk</b><span>Laporan masalah dari staf</span></a>
</div>

<section class="panel" style="margin-top:22px">
  <h2>Tiket terbaru</h2>
  <table>
    <thead><tr><th>No.</th><th>Tanggal</th><th>Judul</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($tickets as $t): ?>
      <tr>
        <td><?= h($t['ticket_no']) ?></td>
        <td><?= tgl($t['opened_on']) ?></td>
        <td><?= h($t['title']) ?></td>
        <td><span class="tag <?= $t['status'] === 'Terbuka' ? 'warn' : 'ok' ?>"><?= h($t['status']) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

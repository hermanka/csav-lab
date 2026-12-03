<?php
require __DIR__ . '/_lib.php';
$st = live_status();
$incidents = array_slice(api_get('/incidents') ?: [], 0, 3);
$counts = ['Normal' => 0, 'Terganggu' => 0, 'Mati' => 0];
foreach ($st['services'] as $s) { $counts[$s['status']]++; }
$byLayer = [];
foreach ($st['components'] as $c) { $byLayer[$c['layer']][] = $c; }
render_head('Status Layanan', 'index.php', 3);
?>
<div class="page-head">
  <h1>Status Layanan</h1>
  <p class="muted">Kondisi langsung layanan dan server bandara · diperiksa pukul <?= h($st['checked_at']) ?> · diperbarui otomatis setiap 3 detik</p>
</div>

<div class="stat-row">
  <div class="stat"><b class="ok"><?= $counts['Normal'] ?></b><span>Normal</span></div>
  <div class="stat"><b class="warn"><?= $counts['Terganggu'] ?></b><span>Terganggu</span></div>
  <div class="stat"><b class="bad"><?= $counts['Mati'] ?></b><span>Mati</span></div>
</div>

<?php render_board($st['services']); ?>

<section class="panel">
  <h2>Status server</h2>
  <div class="srv-grid">
    <?php foreach ($byLayer as $layer => $list): ?>
    <div>
      <h3 class="layer-title"><?= h($layer) ?></h3>
      <?php foreach ($list as $c): ?>
      <div class="srv-row"><span class="lamp <?= lamp_class($c['status']) ?>"></span><span class="srv-name"><?= h($c['name']) ?><small><?= h($c['host']) ?></small></span><span class="tag <?= lamp_class($c['status']) ?>"><?= h($c['status']) ?></span></div>
      <?php endforeach; ?>
    </div>
    <?php endforeach; ?>
  </div>
  <div class="legend">
    <span><span class="lamp ok"></span>Normal</span>
    <span><span class="lamp warn"></span>Terdampak — server menyala, tetapi koneksi yang dibutuhkannya bermasalah</span>
    <span><span class="lamp bad"></span>Mati — server tidak menjawab</span>
  </div>
</section>

<section class="panel">
  <h2>Gangguan terakhir</h2>
  <table>
    <thead><tr><th>Tanggal</th><th>Kejadian</th><th>Layanan Terdampak</th><th>Durasi</th></tr></thead>
    <tbody>
      <?php foreach ($incidents as $i): ?>
      <tr><td><?= tgl($i['occurred_on']) ?></td><td><?= h($i['title']) ?></td><td><?= h($i['services_hit']) ?></td><td><?= h($i['duration']) ?></td></tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note"><a href="incidents.php">Lihat seluruh riwayat gangguan →</a></p>
</section>
<?php render_foot(); ?>

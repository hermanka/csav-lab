<?php
require __DIR__ . '/_lib.php';
$services = api_get('/services') ?: [];
$names = [];
foreach (api_get('/components') ?: [] as $c) { $names[$c['code']] = $c['name']; }
render_head('Katalog Layanan', 'services.php');
?>
<div class="page-head">
  <h1>Katalog Layanan</h1>
  <p class="muted">Layanan operasional bandara, penanggung jawabnya, dan komponen yang langsung digunakan.</p>
</div>

<div class="svc-grid">
  <?php foreach ($services as $s): ?>
  <section class="panel svc">
    <h2><?= h($s['name']) ?> <small><?= h($s['code']) ?></small></h2>
    <p><?= h($s['description']) ?></p>
    <dl>
      <dt>Pemilik layanan</dt><dd><?= h($s['owner']) ?></dd>
      <dt>Jam operasi</dt><dd><?= h($s['hours']) ?></dd>
      <dt>Penumpang dilayani</dt><dd><?= (int)$s['pax_per_hour'] > 0 ? '± ' . number_format((int)$s['pax_per_hour'], 0, ',', '.') . ' per jam' : 'Seluruh area terminal' ?></dd>
      <dt>Batas toleransi gangguan</dt><dd><b><?= h($s['tolerance']) ?></b></dd>
      <dt>Komponen langsung</dt>
      <dd><?php foreach ($s['components'] as $cc): ?><span class="chip"><?= h($names[$cc] ?? $cc) ?></span><?php endforeach; ?></dd>
    </dl>
  </section>
  <?php endforeach; ?>
</div>
<p class="note">Komponen langsung adalah sistem yang dipakai layanan secara langsung. Komponen tersebut dapat bergantung pada komponen lain; ketergantungan itu tidak tercatat di katalog dan harus ditelusuri dari server komponennya.</p>
<?php render_foot(); ?>

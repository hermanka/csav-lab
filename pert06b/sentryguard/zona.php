<?php
require __DIR__ . '/_lib.php';
handle_post();
$st = status();
$labels = ['web' => 'Server website', 'router' => 'Router utama', 'chk' => 'Server check-in', 'db' => 'Database penumpang', 'fids' => 'PC layar jadwal', 'ap' => 'Access point tak dikenal'];
$zones = ['Internet' => [], 'Publik' => [], 'Internal' => [], 'Terisolasi' => [], 'Wi-Fi-Gate-B3' => []];
$unreach = [];
foreach ($st['hosts'] ?? [] as $k => $hst) {
    if (!$hst['reachable']) { $unreach[] = $hst['name'] . ' (' . $labels[$k] . ')'; continue; }
    foreach (explode(' ', $hst['facts']['zone'] ?? '') as $z) {
        if (isset($zones[$z])) $zones[$z][] = [$hst['name'], $labels[$k]];
    }
}
$zones['Internet'][] = ['Pengguna internet', 'termasuk penyerang dari luar'];
$meta = [
    'Internet' => ['z-internet', 'Di luar kendali bandara'],
    'Publik' => ['z-publik', 'Layanan yang menghadap luar'],
    'Internal' => ['z-internal', 'Sistem kerja bandara'],
    'Terisolasi' => ['z-terisolasi', 'Perangkat berisiko tinggi, terpisah dari Internal'],
    'Wi-Fi-Gate-B3' => ['z-wifi', 'Wi-Fi tamu di ruang tunggu Gate B3'],
];
render_head('Zona Jaringan', 'zona.php', 5);
?>
<div class="page-head">
  <h1>Zona Jaringan</h1>
  <p class="muted">Penempatan server dibaca langsung dari jaringan yang tersambung ke setiap server · diperbarui otomatis setiap 5 detik</p>
</div>

<div class="zones">
  <?php foreach ($zones as $z => $nodes): ?>
  <div class="zone <?= $meta[$z][0] ?>">
    <h3><?= h(str_replace('-', ' ', $z)) ?></h3>
    <div class="zsub"><?= h($meta[$z][1]) ?></div>
    <?php foreach ($nodes as [$n, $l]): ?><div class="node"><b><?= h($n) ?></b><small><?= h($l) ?></small></div><?php endforeach; ?>
    <?php if (!$nodes): ?><div class="zsub">(kosong)</div><?php endif; ?>
  </div>
  <?php endforeach; ?>
</div>

<section class="panel" style="margin-top:16px">
  <h2>Catatan</h2>
  <p>Server yang tersambung ke lebih dari satu zona muncul di setiap zona tersebut. Perangkat seperti itu bisa menjadi jembatan antarzona.</p>
  <?php if ($unreach): ?><p class="note">Tidak terjangkau dari konsol: <?= h(implode(', ', $unreach)) ?>.</p><?php endif; ?>
</section>
<?php render_foot(); ?>

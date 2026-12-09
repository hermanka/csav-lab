<?php
require __DIR__ . '/_lib.php';
handle_post();
$fs = findings();
$f = $fs[$_GET['code'] ?? ''] ?? null;
$ev = null;
if ($f && $f['plugin']) {
    foreach (report()['hits'] ?? [] as $hit) if ($hit['plugin'] === $f['plugin']) $ev = $hit;
}
render_head('Detail Temuan', 'laporan.php');
?>
<?php if (!$f || ($f['plugin'] && !$ev)): ?>
<section class="panel">
  <h2>Temuan tidak ditemukan</h2>
  <p>Temuan ini tidak ada pada pemindaian terakhir. <a href="laporan.php">Kembali ke Laporan Pemindaian</a>.</p>
</section>
<?php else: ?>
<div class="page-head">
  <h1><?= h($f['code']) ?> · <?= h($f['title']) ?></h1>
  <p class="muted">Sumber: <?= h($f['source']) ?><?= $f['plugin'] ? ' · ' . h($f['plugin']) : '' ?></p>
</div>
<section class="panel">
  <table class="kv">
    <tbody>
      <tr><td>Title</td><td><?= h($f['title']) ?></td></tr>
      <tr><td>Description</td><td><?= h($f['description']) ?></td></tr>
      <tr><td>Host</td><td><?= h($f['host']) ?></td></tr>
      <tr><td>Asset</td><td><?= h($f['asset_name']) ?></td></tr>
      <tr><td>Severity</td><td><span class="lvl <?= sev_class($f['severity']) ?>"><?= h($f['severity']) ?></span><?= $f['cvss'] !== null ? ' · CVSS ' . h($f['cvss']) : '' ?><?= $f['cve'] && $f['cve'] !== '—' ? ' · ' . h($f['cve']) : '' ?></td></tr>
      <tr><td>Exploit available</td><td><?= h($f['exploited']) ?></td></tr>
      <tr><td>Solution</td><td><?= h($f['solution']) ?></td></tr>
      <?php if ($ev): ?><tr><td>Evidence</td><td><code><?= h($ev['evidence']) ?></code></td></tr><?php endif; ?>
      <tr><td>Catatan Admin</td><td><?= $f['admin_note'] ? h($f['admin_note']) : '<span class="muted">—</span>' ?></td></tr>
    </tbody>
  </table>
  <p class="note">Laporan pemindai memakai bahasa Inggris. Cari enam informasi kunci: apa celahnya, aset mana, seberapa parah, sudah dimanfaatkan atau belum, cara memperbaiki, dan apakah benar-benar berlaku.</p>
</section>
<p><a href="laporan.php">← Kembali ke Laporan Pemindaian</a></p>
<?php endif; ?>
<?php render_foot(); ?>

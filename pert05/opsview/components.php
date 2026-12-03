<?php
require __DIR__ . '/_lib.php';
$comps = api_get('/components') ?: [];
$status = [];
foreach (live_status()['components'] as $c) { $status[$c['code']] = $c['status']; }
render_head('Komponen Sistem', 'components.php');
?>
<div class="page-head">
  <h1>Komponen Sistem</h1>
  <p class="muted">Sistem, infrastruktur, dan layanan pihak luar yang menopang operasional bandara. Setiap komponen dipantau lewat server dengan nama host di kolom kedua.</p>
</div>

<section class="panel">
  <input class="search" id="search" placeholder="Cari komponen, host, atau lokasi…">
  <table id="compTable">
    <thead><tr><th>Komponen</th><th>Nama host</th><th>Lapisan</th><th>Lokasi</th><th>Cadangan</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($comps as $c): $s = $status[$c['code']] ?? 'Mati'; ?>
      <tr>
        <td><strong><?= h($c['name']) ?></strong><?php if ($c['remarks']): ?><div class="desc"><?= h($c['remarks']) ?></div><?php endif; ?></td>
        <td><code><?= h($c['host']) ?></code></td>
        <td><span class="layer <?= strtolower(str_replace(' ', '-', $c['layer'])) ?>"><?= h($c['layer']) ?></span></td>
        <td><?= h($c['location']) ?></td>
        <td><?= h($c['backup_note']) ?></td>
        <td><span class="tag <?= lamp_class($s) ?>"><?= h($s) ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<script>
document.getElementById('search').addEventListener('input', function(e){
  var q = e.target.value.toLowerCase();
  document.querySelectorAll('#compTable tbody tr').forEach(function(tr){
    tr.style.display = tr.textContent.toLowerCase().indexOf(q) > -1 ? '' : 'none';
  });
});
</script>
<?php render_foot(); ?>

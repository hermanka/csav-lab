<?php
require __DIR__ . '/_lib.php';
handle_post();
$crit = ['Kritis' => 'ext', 'Penting' => 'high', 'Pendukung' => 'low'];
render_head('Aset & Ancaman', 'aset.php');
?>
<div class="page-head">
  <h1>Aset &amp; Ancaman</h1>
  <p class="muted">Tingkat kritis aset dari Critical Asset List (pertemuan 05) dan profil sumber ancaman yang dipantau tim keamanan.</p>
</div>

<section class="panel">
  <h2>Tingkat kritis aset</h2>
  <table>
    <thead><tr><th>Aset</th><th>Host</th><th>Tingkat kritis</th><th>Keterangan</th></tr></thead>
    <tbody>
      <?php foreach (assets() as $a): ?>
      <tr>
        <td><b><?= h($a['name']) ?></b></td>
        <td><?= h($a['host']) ?></td>
        <td><span class="lvl <?= $crit[$a['criticality']] ?? 'med' ?>"><?= h($a['criticality']) ?></span></td>
        <td><?= h($a['note']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>

<section class="panel">
  <h2>Matriks prioritas</h2>
  <table>
    <thead><tr><th>Keparahan \ Tingkat kritis aset</th><th>Kritis</th><th>Penting</th><th>Pendukung</th></tr></thead>
    <tbody>
      <tr><td><b>Kritis / Tinggi</b></td><td class="ext">P1</td><td class="high">P2</td><td class="med">P3</td></tr>
      <tr><td><b>Sedang</b></td><td class="high">P2</td><td class="med">P3</td><td class="low">P4</td></tr>
      <tr><td><b>Rendah</b></td><td class="med">P3</td><td class="low">P4</td><td class="low">P4</td></tr>
    </tbody>
  </table>
  <p class="note">P1 segera (hitungan hari) · P2 dalam 2 minggu · P3 dalam 1 bulan · P4 jadwal pemeliharaan rutin. Prioritas boleh dinaikkan dengan alasan tertulis, misalnya celah sedang aktif dimanfaatkan.</p>
</section>

<section class="panel">
  <h2>Profil sumber ancaman</h2>
  <table>
    <thead><tr><th>Sumber ancaman</th><th>Kategori</th><th>Motif</th><th>Cara menyerang</th><th>Celah favorit</th></tr></thead>
    <tbody>
      <?php foreach (threats() as $t): ?>
      <tr>
        <td><b><?= h($t['name']) ?></b></td>
        <td><?= h($t['category']) ?></td>
        <td><?= h($t['motive']) ?></td>
        <td><?= h($t['method']) ?></td>
        <td><?= h($t['favorite_gaps']) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</section>
<?php render_foot(); ?>

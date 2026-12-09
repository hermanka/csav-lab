<?php
require __DIR__ . '/_lib.php';
handle_post();
$runs = $_SESSION['attacks'] ?? [];
$first = $runs[0] ?? null;
$last = $runs ? end($runs) : null;
$pick = function ($run, $code) { foreach ($run['results'] ?? [] as $r) if ($r['code'] === $code) return $r; return null; };
render_head('Uji Ketahanan', 'uji.php');
?>
<div class="page-head">
  <h1>Uji Ketahanan</h1>
  <p class="muted">Penyerang tiruan menjalankan tujuh skenario serangan terhadap server lab. Jalankan sebelum dan sesudah memasang kontrol.</p>
</div>

<section class="panel">
  <form method="post"><input type="hidden" name="act" value="attack"><button class="btn-primary">▶ Jalankan uji ketahanan</button>
  <span class="muted">&nbsp;Butuh beberapa detik. Sudah dijalankan <?= count($runs) ?> kali.</span></form>
</section>

<section class="panel">
  <h2>Hasil</h2>
  <table>
    <thead><tr><th>Skenario</th><th>Sumber ancaman</th><th>Uji pertama<?= $first ? ' (' . h($first['ran_at']) . ')' : '' ?></th><th>Uji terakhir<?= $last && count($runs) > 1 ? ' (' . h($last['ran_at']) . ')' : '' ?></th></tr></thead>
    <tbody>
      <?php foreach (scenarios() as $code => $s): $a = $pick($first, $code); $b = count($runs) > 1 ? $pick($last, $code) : null; ?>
      <tr>
        <td><b><?= h($code) ?></b> <?= h($s['name']) ?><div class="desc"><?= h($s['story']) ?></div></td>
        <td><?= h($s['threat']) ?></td>
        <td><?php if ($a): ?><span class="res <?= h($a['result']) ?>"><?= h($a['result']) ?></span><div class="desc"><?= h($a['detail']) ?></div><?php else: ?><span class="muted">—</span><?php endif; ?></td>
        <td><?php if ($b): ?><span class="res <?= h($b['result']) ?>"><?= h($b['result']) ?></span><div class="desc"><?= h($b['detail']) ?></div><?php else: ?><span class="muted">—</span><?php endif; ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">BERHASIL = serangan menembus sistem · DIPERSULIT = lebih jarang berhasil, tetapi belum tertutup · GAGAL = serangan dihentikan kontrol.</p>
</section>
<?php render_foot(); ?>

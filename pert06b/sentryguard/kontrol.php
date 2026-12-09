<?php
require __DIR__ . '/_lib.php';
handle_post();
render_head('Kontrol', 'kontrol.php');
?>
<div class="page-head">
  <h1>Kontrol Keamanan</h1>
  <p class="muted">Pasang kontrol untuk menutup celah. Status dibaca langsung dari server; kontrol administratif dicatat di halaman ini.</p>
</div>

<section class="panel">
  <table>
    <thead><tr><th>Kode</th><th>Kontrol</th><th>Jenis</th><th>Fungsi</th><th>Cara memasang</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach (controls() as $c): $on = control_on($c['verify']); ?>
      <tr>
        <td><b><?= h($c['code']) ?></b></td>
        <td><b><?= h($c['name']) ?></b><div class="desc"><?= h($c['description']) ?></div></td>
        <td><?= h($c['kind']) ?></td>
        <td><?= h($c['func']) ?></td>
        <td>
          <?php if ($c['verify'] === 'training'): ?>
            <?php if (training_done()): ?><span class="desc">Dicatat <?= h($_SESSION['training']) ?></span>
            <?php else: ?><form method="post"><input type="hidden" name="act" value="training"><button class="btn-primary">Catat pelatihan</button></form><?php endif; ?>
          <?php else: ?>
            <?php foreach (explode('  lalu  ', $c['how']) as $cmd): ?><code class="cmd"><?= h($cmd) ?></code><?php endforeach; ?>
          <?php endif; ?>
        </td>
        <td><span class="st <?= $on ? 'on' : 'off' ?>"><?= $on ? '✓ Terpasang' : 'Belum' ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">Tidak setiap celah bisa ditutup dengan pembaruan. Coba <code>docker exec airport-p6b-fids-pc patch</code> untuk melihat contohnya, lalu pikirkan kontrol penggantinya.</p>
</section>
<?php render_foot(); ?>

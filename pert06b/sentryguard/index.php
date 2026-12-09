<?php
require __DIR__ . '/_lib.php';
handle_post();
$st = status();
$rep = report();
$on = count(array_filter(controls(), fn($c) => control_on($c['verify'])));
$runs = $_SESSION['attacks'] ?? [];
$last = $runs ? end($runs) : null;
$hit = $last ? count(array_filter($last['results'], fn($r) => $r['result'] !== 'GAGAL')) : null;
$roles = ['web' => 'Server website', 'router' => 'Router utama', 'chk' => 'Server check-in', 'db' => 'Database penumpang', 'fids' => 'PC pengendali layar jadwal', 'ap' => 'Perangkat tak dikenal di Gate B3'];
render_head('Dasbor', 'index.php', 5);
?>
<div class="page-head">
  <h1>Dasbor Keamanan</h1>
  <p class="muted">Kondisi langsung server bandara · diperiksa pukul <?= h($st['checked_at'] ?? '—') ?> · diperbarui otomatis setiap 5 detik</p>
</div>

<div class="stat-row">
  <div class="stat"><b><?= $rep['time'] ? count($rep['hits']) : '—' ?></b><span>Temuan pada pemindaian terakhir</span></div>
  <div class="stat"><b><?= $on ?> / <?= count(controls()) ?></b><span>Kontrol terpasang</span></div>
  <div class="stat"><b><?= $hit === null ? '—' : $hit . ' / ' . count($last['results']) ?></b><span>Serangan yang masih berhasil (uji terakhir)</span></div>
</div>

<section class="panel">
  <h2>Server bandara</h2>
  <table>
    <thead><tr><th>Server</th><th>Peran</th><th>Software</th><th>Zona jaringan</th><th>Status</th></tr></thead>
    <tbody>
      <?php foreach ($st['hosts'] ?? [] as $k => $hst): $f = $hst['facts']; ?>
      <tr>
        <td><b><?= h($hst['name']) ?></b></td>
        <td><?= h($roles[$k] ?? '') ?></td>
        <td><?= h($f['software'] ?? '—') ?></td>
        <td><?= h(str_replace('-', ' ', $f['zone'] ?? '—')) ?></td>
        <td><span class="st <?= $hst['reachable'] ? 'on' : 'off' ?>"><?= $hst['reachable'] ? 'Terjangkau' : 'Tidak terjangkau' ?></span></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <p class="note">Status dibaca langsung dari setiap server. "Tidak terjangkau" berarti server mati atau tidak bisa dihubungi dari konsol manajemen.</p>
</section>

<section class="panel">
  <h2>Mulai dari sini</h2>
  <p>Jalankan pemindai kerawanan dari terminal di folder lab, lalu buka menu <b>Laporan Pemindaian</b>:</p>
  <code class="cmd">docker exec airport-p6b-scanner scan</code>
</section>
<?php render_foot(); ?>

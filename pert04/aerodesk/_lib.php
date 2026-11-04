<?php
$API = getenv('API_URL') ?: 'http://api';

function api_get($path) {
    global $API;
    $ch = curl_init($API . $path);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 5]);
    $r = curl_exec($ch);
    curl_close($ch);
    return $r === false ? null : json_decode($r, true);
}

function h($s) { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }

function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : ''; }

function render_head($title, $active = '') {
    $nav = [
        'index.php'     => 'Dashboard',
        'inventory.php' => 'Inventaris Aset',
        'network.php'   => 'Perangkat Terhubung',
        'purchases.php' => 'Pembelian',
        'licenses.php'  => 'Lisensi & Kontrak',
        'tickets.php'   => 'Tiket Helpdesk',
    ];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>AeroDesk — ' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="appbar"><div class="brand"><div class="brand-mark">🗂</div><div><strong>AeroDesk</strong><small>IT Service &amp; Asset Portal</small></div></div>';
    echo '<div class="who">Tim Inventarisasi Aset <span>Divisi IT · XYZ Airport</span></div>';
    echo '</header><nav class="topnav">';
    foreach ($nav as $file => $label) {
        $cls = ($file === $active) ? ' class="on"' : '';
        echo '<a href="' . $file . '"' . $cls . '>' . h($label) . '</a>';
    }
    echo '</nav><main>';
}

function render_panduan() {
    $cats = [
        ['Hardware', 'perangkat fisik: server, kiosk, laptop, kamera', '1565C0'],
        ['Software', 'program & lisensi yang dipakai', '2E7D32'],
        ['Data', 'kumpulan informasi, mis. data penumpang', 'C62828'],
        ['Layanan', 'jasa dari pihak luar: kontrak, cloud, hosting', 'E65100'],
    ];
    echo '<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan">❓ Panduan</button>';
    echo '<div class="panduan-backdrop" id="panduanBackdrop"></div>';
    echo '<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true"><div class="panduan-head"><strong>📋 Panduan Inventarisasi</strong><button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button></div><div class="panduan-body">';
    echo '<p>Anda anggota <b>Tim Inventarisasi Aset</b>. Daftar aset bandara sudah lama tidak diperbarui. Kumpulkan informasi dari semua menu AeroDesk, cocokkan, lalu susun <b>Asset Register</b> yang rapi.</p>';
    echo '<h4>Empat kategori aset</h4><ul class="fn">';
    foreach ($cats as $c) {
        echo '<li><span class="dot" style="background:#' . $c[2] . '"></span><span><b>' . $c[0] . '</b> — ' . $c[1] . '</span></li>';
    }
    echo '</ul>';
    echo '<h4>Langkah kerja</h4><ol>';
    echo '<li><b>Inventaris Aset</b> — salin aset yang sudah tercatat. Perhatikan kolom yang kosong.</li>';
    echo '<li><b>Perangkat Terhubung</b> — bandingkan dengan inventaris. Mana yang ada di jaringan tapi tidak tercatat? Mana yang tercatat tapi tidak terlihat?</li>';
    echo '<li><b>Pembelian</b> — adakah barang yang sudah dibeli tapi belum masuk inventaris? Apakah semua barang yang dibeli termasuk aset?</li>';
    echo '<li><b>Lisensi &amp; Kontrak</b> — catat software dan layanan. Mana yang sudah habis atau hampir habis?</li>';
    echo '<li><b>Tiket Helpdesk</b> — cari petunjuk: aset hilang, dibongkar, atau tidak dikenal.</li>';
    echo '</ol>';
    echo '<h4>Untuk setiap aset, tentukan</h4><ul>';
    echo '<li>Kategori, lokasi, dan <b>pemilik</b> (siapa yang bertanggung jawab).</li>';
    echo '<li><b>Kepentingan</b>: kalau aset ini rusak, apakah bandara terganggu? Apakah berisi data pribadi?</li>';
    echo '<li><b>Status</b>: aktif, tidak aktif/hilang, tidak dikenal, atau usang (tidak didukung lagi).</li>';
    echo '</ul>';
    echo '<p class="tip">Ingat: aset bukan hanya perangkat. Tulis semuanya di <b>Lembar Kerja Asset Register</b> (dokumen terpisah), termasuk temuan dan rekomendasi Anda.</p>';
    echo '</div></aside>';
    echo '<script>(function(){var b=document.getElementById("panduanBtn"),d=document.getElementById("panduanDrawer"),g=document.getElementById("panduanBackdrop"),c=document.getElementById("panduanClose");function o(){d.classList.add("open");g.classList.add("open");d.setAttribute("aria-hidden","false");}function x(){d.classList.remove("open");g.classList.remove("open");d.setAttribute("aria-hidden","true");}b.addEventListener("click",o);c.addEventListener("click",x);g.addEventListener("click",x);document.addEventListener("keydown",function(e){if(e.key==="Escape")x();});})();</script>';
}

function render_search($table, $placeholder) {
    echo '<input class="search" data-table="' . h($table) . '" placeholder="' . h($placeholder) . '">';
}

function render_foot() {
    echo '<footer class="appfoot"><span>AeroDesk IT Service &amp; Asset Portal v2.3</span><nav><a href="#">Tentang</a> · <a href="#">Bantuan</a></nav></footer>';
    echo '</main>';
    echo '<script>document.querySelectorAll("input.search").forEach(function(s){s.addEventListener("input",function(){var q=s.value.toLowerCase();document.querySelectorAll("#"+s.dataset.table+" tbody tr").forEach(function(tr){tr.style.display=tr.textContent.toLowerCase().indexOf(q)>-1?"":"none";});});});</script>';
    render_panduan();
    echo '</body></html>';
}

<?php
session_start();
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

// Status langsung dari server-server tiruan (lewat API).
function live_status() {
    return api_get('/status') ?: ['checked_at' => '', 'services' => [], 'components' => []];
}

function lamp_class($status) {
    return ['Normal' => 'ok', 'Terganggu' => 'warn', 'Mati' => 'bad', 'Terdampak' => 'warn'][$status] ?? 'ok';
}

function render_board($services) {
    $icons = ['CHK' => '🧳', 'BRD' => '🎫', 'BAG' => '🛄', 'FIDS' => '🖥️', 'SEC' => '📹', 'WEB' => '🌐'];
    echo '<div class="board">';
    foreach ($services as $s) {
        $cls = lamp_class($s['status']);
        echo '<div class="tile ' . $cls . '"><div class="tile-ico">' . ($icons[$s['code']] ?? '•') . '</div>';
        echo '<div class="tile-name">' . h($s['name']) . '</div>';
        echo '<div class="tile-status"><span class="lamp ' . $cls . '"></span>' . h($s['status']) . '</div></div>';
    }
    echo '</div>';
}

function render_head($title, $active = '', $refresh = 0) {
    $nav = [
        'index.php'      => 'Status Layanan',
        'services.php'   => 'Katalog Layanan',
        'components.php' => 'Komponen Sistem',
        'incidents.php'  => 'Riwayat Gangguan',
    ];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    if ($refresh) echo '<meta http-equiv="refresh" content="' . (int)$refresh . '">';
    echo '<title>OpsView — ' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="appbar"><div class="brand"><div class="brand-mark">◉</div><div><strong>OpsView</strong><small>Airport Operations Control Center</small></div></div>';
    echo '<div class="who">Analis AOCC <span>XYZ International Airport</span></div>';
    echo '</header><nav class="topnav">';
    foreach ($nav as $file => $label) {
        $cls = ($file === $active) ? ' class="on"' : '';
        echo '<a href="' . $file . '"' . $cls . '>' . h($label) . '</a>';
    }
    echo '</nav>';
    echo '<main>';
}

function render_panduan() {
    echo '<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan">❓ Panduan</button>';
    echo '<div class="panduan-backdrop" id="panduanBackdrop"></div>';
    echo '<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true"><div class="panduan-head"><strong>📋 Panduan Analis</strong><button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button></div><div class="panduan-body">';
    echo '<p>Anda <b>analis Pusat Kendali Operasi (AOCC)</b>. Tentukan aset mana yang paling kritis bagi bandara dan petakan apa saja yang saling bergantung.</p>';
    echo '<h4>Tiga lapis ketergantungan</h4><ul class="fn">';
    echo '<li><span class="dot" style="background:#1565C0"></span><span><b>Layanan</b> — yang dirasakan penumpang: check-in, boarding, bagasi…</span></li>';
    echo '<li><span class="dot" style="background:#2E7D32"></span><span><b>Sistem</b> — server, database, perangkat yang menjalankan layanan</span></li>';
    echo '<li><span class="dot" style="background:#E65100"></span><span><b>Infrastruktur &amp; Pihak Luar</b> — jaringan, listrik, internet, vendor</span></li>';
    echo '</ul>';
    echo '<h4>Langkah kerja</h4><ol>';
    echo '<li><b>Katalog Layanan</b> — catat komponen langsung tiap layanan, pemilik, dan batas toleransi gangguannya.</li>';
    echo '<li><b>Telusuri koneksi</b> — setiap komponen adalah server sungguhan. Lihat nama host-nya di <b>Komponen Sistem</b>, lalu di terminal jalankan:<code>docker exec airport-p5-&lt;host&gt; show-connections</code>Lanjutkan ke server yang muncul sampai tidak ada koneksi lagi. Gambar rantainya.</li>';
    echo '<li><b>Uji peta Anda</b> — hentikan satu server, amati <b>Status Layanan</b> (diperbarui otomatis), lalu nyalakan kembali:<code>docker stop airport-p5-&lt;host&gt;</code><code>docker start airport-p5-&lt;host&gt;</code></li>';
    echo '<li><b>Riwayat Gangguan</b> — lihat dampak nyata: berapa lama, berapa penerbangan tertunda, berapa penumpang terdampak.</li>';
    echo '</ol>';
    echo '<h4>Pertanyaan penilaian</h4><ul>';
    echo '<li>Kalau aset ini mati, berapa banyak penumpang atau penerbangan yang terganggu?</li>';
    echo '<li>Apakah ada dampak keselamatan, keamanan, atau hukum?</li>';
    echo '<li>Berapa lama aset ini boleh mati?</li>';
    echo '<li>Berapa layanan yang bergantung padanya, dan adakah cadangannya?</li>';
    echo '</ul>';
    echo '<p class="tip">Tulis hasilnya di <b>Lembar Kerja Critical Asset List &amp; Dependency Map</b> (dokumen terpisah).</p>';
    echo '</div></aside>';
    echo '<script>(function(){var b=document.getElementById("panduanBtn"),d=document.getElementById("panduanDrawer"),g=document.getElementById("panduanBackdrop"),c=document.getElementById("panduanClose");function o(){d.classList.add("open");g.classList.add("open");d.setAttribute("aria-hidden","false");}function x(){d.classList.remove("open");g.classList.remove("open");d.setAttribute("aria-hidden","true");}b.addEventListener("click",o);c.addEventListener("click",x);g.addEventListener("click",x);document.addEventListener("keydown",function(e){if(e.key==="Escape")x();});})();</script>';
}

function render_foot() {
    echo '<footer class="appfoot"><span>OpsView AOCC v3.1</span><nav><a href="#">Tentang</a> · <a href="#">Bantuan</a></nav></footer>';
    echo '</main>';
    render_panduan();
    echo '</body></html>';
}

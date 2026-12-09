<?php
session_start();
date_default_timezone_set('Asia/Jakarta');
$API = getenv('API_URL') ?: 'http://api';

function api_get($path, $timeout = 8) {
    global $API;
    $ch = curl_init($API . $path);
    curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout]);
    $r = curl_exec($ch);
    curl_close($ch);
    return $r === false ? null : json_decode($r, true);
}

function h($s) { return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8'); }
function flash($type, $text) { $_SESSION['flash'][] = [$type, $text]; }

function cached($key, $path) {
    static $c = [];
    return $c[$key] ??= api_get($path) ?: [];
}
function findings() { $o = []; foreach (cached('f', '/findings') as $r) $o[$r['code']] = $r; return $o; }
function assets() { return cached('a', '/assets'); }
function bulletins() { return cached('b', '/bulletins'); }
function threats() { return cached('t', '/threats'); }
function controls() { return cached('c', '/controls'); }
function scenarios() { $o = []; foreach (cached('s', '/scenarios') as $r) $o[$r['code']] = $r; return $o; }
function report() { return cached('r', '/report'); }
function status() { return cached('st', '/status'); }

function training_done() { return !empty($_SESSION['training']); }

// Status setiap kontrol: dibaca dari server tiruan, kecuali pelatihan (kegiatan administratif).
function control_on($verify) {
    if ($verify === 'training') return training_done();
    return !empty(status()['controls'][$verify]);
}

// Temuan yang terdeteksi pada pemindaian terakhir, ditambah temuan non-pemindaian.
function detected_codes() {
    $plugins = array_column(report()['hits'] ?? [], 'plugin');
    $codes = [];
    foreach (findings() as $code => $f) {
        if ($f['plugin'] === null || in_array($f['plugin'], $plugins, true)) $codes[] = $code;
    }
    return $codes;
}

function sev_class($s) { return ['Kritis' => 'ext', 'Tinggi' => 'high', 'Sedang' => 'med', 'Rendah' => 'low'][$s] ?? 'low'; }

function handle_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
    $act = $_POST['act'] ?? '';
    if ($act === 'reset') {
        $_SESSION = [];
        flash('info', 'Catatan pelatihan dan hasil uji dikosongkan. Kondisi server tiruan tidak berubah; jalankan ulang lab untuk mengembalikannya.');
    } elseif ($act === 'training') {
        $_SESSION['training'] = date('d-m-Y H:i');
        flash('ok', 'Pelatihan kesadaran phishing dicatat. Ingat: pelatihan mengurangi staf yang tertipu, tetapi tidak menghentikan sandi yang sudah tercuri.');
    } elseif ($act === 'attack') {
        $r = api_get('/attack?training=' . (training_done() ? '1' : '0'), 45);
        if (!$r || empty($r['results'])) {
            flash('bad', 'Uji ketahanan gagal dijalankan. Pastikan semua container lab berstatus Up.');
        } else {
            $_SESSION['attacks'][] = $r;
            flash('ok', 'Uji ketahanan selesai pukul ' . $r['ran_at'] . '.');
        }
    }
    $back = basename(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
    header('Location: ' . (preg_match('/^[a-z]+\.php$/', $back) ? $back : 'index.php'));
    exit;
}

function render_head($title, $active = '', $refresh = 0) {
    $nav = [
        'index.php'    => 'Dasbor',
        'laporan.php'  => 'Laporan Pemindaian',
        'buletin.php'  => 'Buletin Keamanan',
        'aset.php'     => 'Aset & Ancaman',
        'kontrol.php'  => 'Kontrol',
        'uji.php'      => 'Uji Ketahanan',
        'zona.php'     => 'Zona Jaringan',
    ];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    if ($refresh) echo '<meta http-equiv="refresh" content="' . (int)$refresh . '">';
    echo '<title>SentryGuard — ' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="appbar"><div class="brand"><div class="brand-mark">🛡</div><div><strong>SentryGuard</strong><small>Vulnerability &amp; Protection Console</small></div></div>';
    $t = report()['time'] ?? null;
    echo '<div class="scores"><span>Pemindaian terakhir <b>' . h($t ? substr($t, 11) : 'belum ada') . '</b></span></div>';
    echo '</header><nav class="topnav">';
    foreach ($nav as $file => $label) {
        echo '<a href="' . $file . '"' . ($file === $active ? ' class="on"' : '') . '>' . h($label) . '</a>';
    }
    echo '</nav><main>';
    foreach ($_SESSION['flash'] ?? [] as [$type, $text]) {
        echo '<div class="flash ' . h($type) . '">' . h($text) . '</div>';
    }
    unset($_SESSION['flash']);
}

function render_panduan() {
    echo '<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan">❓ Panduan</button>';
    echo '<div class="panduan-backdrop" id="panduanBackdrop"></div>';
    echo '<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true"><div class="panduan-head"><strong>📋 Panduan Analis Keamanan</strong><button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button></div><div class="panduan-body">';
    echo '<p>Anda <b>analis keamanan</b> XYZ Airport. Temukan celah pada server bandara, saring yang keliru, tentukan prioritas, tutup celahnya, lalu buktikan bahwa serangan tidak lagi berhasil.</p>';
    echo '<h4>Langkah kerja</h4><ol>';
    echo '<li><b>Temukan</b> — jalankan pemindai di terminal, lalu buka <b>Laporan Pemindaian</b>:<code>docker exec airport-p6b-scanner scan</code></li>';
    echo '<li><b>Saring</b> — baca setiap temuan dan Catatan Admin. Buktikan temuan yang meragukan dari servernya sendiri. Cocokkan <b>Buletin Keamanan</b> dengan:<code>docker exec airport-p6b-scanner inventory</code></li>';
    echo '<li><b>Nilai</b> — tentukan prioritas P1–P4 dari keparahan dan tingkat kritis aset (menu <b>Aset &amp; Ancaman</b>).</li>';
    echo '<li><b>Uji awal</b> — jalankan <b>Uji Ketahanan</b> sebelum memasang kontrol.</li>';
    echo '<li><b>Lindungi</b> — pasang kontrol dari menu <b>Kontrol</b> (perintah terminal tersedia di sana).</li>';
    echo '<li><b>Buktikan</b> — pindai ulang, jalankan Uji Ketahanan lagi, lalu periksa <b>Zona Jaringan</b>.</li>';
    echo '</ol>';
    echo '<p class="tip">Tulis Vulnerability Register, Control Matrix, dan Security Design di <b>Lembar Kerja</b> (dokumen terpisah). Kondisi server hanya tersimpan di memori container lab.</p>';
    echo '</div></aside>';
    echo '<script>(function(){var b=document.getElementById("panduanBtn"),d=document.getElementById("panduanDrawer"),g=document.getElementById("panduanBackdrop"),c=document.getElementById("panduanClose");function o(){d.classList.add("open");g.classList.add("open");d.setAttribute("aria-hidden","false");}function x(){d.classList.remove("open");g.classList.remove("open");d.setAttribute("aria-hidden","true");}b.addEventListener("click",o);c.addEventListener("click",x);g.addEventListener("click",x);document.addEventListener("keydown",function(e){if(e.key==="Escape")x();});})();</script>';
}

function render_foot() {
    echo '<footer class="appfoot"><span>SentryGuard Vulnerability &amp; Protection Console v1.0 · Mode latihan — perubahan server hanya di memori container lab</span>';
    echo '<form method="post" class="inline"><input type="hidden" name="act" value="reset"><button class="btn-link" onclick="return confirm(\'Kosongkan catatan pelatihan dan hasil uji?\')">↺ Reset catatan</button></form></footer>';
    echo '</main>';
    render_panduan();
    echo '</body></html>';
}

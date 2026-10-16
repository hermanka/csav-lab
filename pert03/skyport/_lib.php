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

function api_post($path, $data) {
    global $API;
    $ch = curl_init($API . $path);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($data),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 5
    ]);
    $r = curl_exec($ch);
    $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    return [$code, $r === false ? null : json_decode($r, true)];
}

function require_login() {
    if (empty($_SESSION['user'])) {
        header('Location: index.php');
        exit;
    }
}

function h($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }

function render_head($title, $active = '', $withNav = true) {
    $user = $_SESSION['user'] ?? null;
    $nav = [
        'dashboard.php'  => 'Dashboard',
        'passengers.php' => 'Data Penumpang',
        'users.php'      => 'Akun Staf',
        'activity.php'   => 'Riwayat Aktivitas',
        'policy.php'     => 'Kebijakan Keamanan',
    ];
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>SkyPort — ' . h($title) . '</title><link rel="stylesheet" href="style.css"></head><body>';
    echo '<header class="appbar"><div class="brand"><div class="brand-mark">✈</div><div><strong>SkyPort</strong><small>Airport Operations System</small></div></div>';
    if ($withNav && $user) {
        echo '<div class="who">' . h($user['full_name']) . ' <span>' . h($user['role']) . '</span><span><a href="logout.php" style="color:white">Logout</a></span></div>';
    }
    echo '</header>';
    if ($withNav) {
        echo '<nav class="topnav">';
        foreach ($nav as $file => $label) {
            $cls = ($file === $active) ? ' class="on"' : '';
            echo '<a href="' . $file . '"' . $cls . '>' . h($label) . '</a>';
        }
        echo '</nav>';
    }
    echo '<main>';
}

function render_panduan() {
    $funcs = [
        ['GV', 'Govern', 'aturan & penanggung jawab keamanan', '6A1B9A'],
        ['ID', 'Identify', 'kenali aset & data yang dijaga', '1565C0'],
        ['PR', 'Protect', 'login, sandi, hak akses, penyamaran data', '2E7D32'],
        ['DE', 'Detect', 'log aktivitas & peringatan', 'E65100'],
        ['RS', 'Respond', 'lapor & tangani insiden', 'C62828'],
        ['RC', 'Recover', 'cadangan & pemulihan layanan', '00838F'],
    ];
    echo '<button class="panduan-fab" id="panduanBtn" aria-label="Buka panduan audit">❓ Panduan</button>';
    echo '<div class="panduan-backdrop" id="panduanBackdrop"></div>';
    echo '<aside class="panduan-drawer" id="panduanDrawer" aria-hidden="true"><div class="panduan-head"><strong>📋 Panduan Audit</strong><button class="panduan-close" id="panduanClose" aria-label="Tutup panduan">&times;</button></div><div class="panduan-body">';
    echo '<p>Anda <b>auditor keamanan</b>. Telusuri seluruh halaman SkyPort dan nilai kesiapannya terhadap enam fungsi NIST CSF.</p>';
    echo '<h4>Enam fungsi NIST CSF</h4><ul class="fn">';
    foreach ($funcs as $f) {
        echo '<li><span class="dot" style="background:#' . $f[3] . '"></span><b>' . $f[0] . ' · ' . $f[1] . '</b> — ' . $f[2] . '</li>';
    }
    echo '</ul>';
    echo '<h4>Yang perlu diperiksa</h4><ul>';
    echo '<li>Adakah tombol <b>Logout</b> dan batas waktu sesi?</li>';
    echo '<li>Di Data Penumpang, apakah nomor paspor tampil penuh atau disamarkan?</li>';
    echo '<li>Apakah semua staf bisa melihat semua data (tanpa pembatasan peran)?</li>';
    echo '<li>Adakah halaman <b>Kebijakan Keamanan</b> yang berisi, dan penanggung jawabnya?</li>';
    echo '<li>Adakah catatan aktivitas/log yang memadai, atau peringatan?</li>';
    echo '<li>Adakah fitur <b>lapor insiden</b> atau kontak keamanan?</li>';
    echo '<li>Adakah tanda adanya <b>cadangan</b> data atau rencana pemulihan?</li>';
    echo '</ul>';
    echo '<p class="tip">Catat tiap temuan di <b>Lembar Kerja NIST CSF Checklist</b> (dokumen terpisah): fungsi, bukti, status (Ada / Belum / Perlu perbaikan), dan rekomendasi.</p>';
    echo '</div></aside>';
    echo '<script>(function(){var b=document.getElementById("panduanBtn"),d=document.getElementById("panduanDrawer"),g=document.getElementById("panduanBackdrop"),c=document.getElementById("panduanClose");function o(){d.classList.add("open");g.classList.add("open");d.setAttribute("aria-hidden","false");}function x(){d.classList.remove("open");g.classList.remove("open");d.setAttribute("aria-hidden","true");}b.addEventListener("click",o);c.addEventListener("click",x);g.addEventListener("click",x);document.addEventListener("keydown",function(e){if(e.key==="Escape")x();});})();</script>';
}

function render_foot() {
    echo '</main>';
    render_panduan();
    echo '</body></html>';
}

<?php
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/health') { echo json_encode(['status' => 'ok']); exit; }

// Server tiruan. API terhubung ke zona Publik, Internal, dan Terisolasi (seperti konsol manajemen).
// PC FIDS dicari lewat nama container karena alamatnya berubah saat dipindah zona.
const HOSTS = [
    'web'     => ['addr' => '10.60.1.10', 'name' => 'web-01'],
    'router'  => ['addr' => '10.60.2.10', 'name' => 'core-router'],
    'chk'     => ['addr' => '10.60.2.11', 'name' => 'chk-srv-01'],
    'db'      => ['addr' => '10.60.2.12', 'name' => 'db-pax-01'],
    'fids'    => ['addr' => 'airport-p6b-fids-pc', 'name' => 'fids-pc-01'],
    'ap'      => ['addr' => '10.60.2.14', 'name' => 'TP-LINK_B3F2'],
];
const SCANNER = '10.60.2.5';
const ATTACKER = '10.60.2.66';

// Kirim satu baris perintah ke layanan port 8080 sebuah server tiruan; null bila tidak terjangkau.
function ask($addr, $cmd, $timeout = 3) {
    $f = @fsockopen($addr, 8080, $errno, $errstr, 1.0);
    if (!$f) return null;
    stream_set_timeout($f, $timeout);
    fwrite($f, $cmd . "\n");
    $out = stream_get_contents($f);
    fclose($f);
    return $out === false ? null : trim($out);
}
function kv($text) {
    $o = [];
    foreach (explode("\n", (string)$text) as $line) {
        if (str_contains($line, '=')) { [$k, $v] = explode('=', $line, 2); $o[trim($k)] = trim($v); }
    }
    return $o;
}

if (in_array($path, ['/findings', '/assets', '/bulletins', '/threats', '/controls', '/scenarios'], true)) {
    try {
        $pdo = new PDO('mysql:host=' . getenv('DB_HOST') . ';port=' . getenv('DB_PORT') . ';dbname=' . getenv('DB_NAME') . ';charset=utf8mb4',
            getenv('DB_USER'), getenv('DB_PASSWORD'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    } catch (Exception $e) {
        http_response_code(503); echo json_encode(['error' => 'Database unavailable']); exit;
    }
    $sql = [
        '/findings'  => 'SELECT * FROM findings ORDER BY sort_order',
        '/assets'    => 'SELECT * FROM assets ORDER BY sort_order',
        '/bulletins' => 'SELECT * FROM bulletins ORDER BY published_on DESC',
        '/threats'   => 'SELECT * FROM threat_sources ORDER BY sort_order',
        '/controls'  => 'SELECT * FROM controls ORDER BY sort_order',
        '/scenarios' => 'SELECT * FROM scenarios ORDER BY code',
    ][$path];
    echo json_encode($pdo->query($sql)->fetchAll());
    exit;
}

// Hasil pemindaian terakhir, dibaca langsung dari container pemindai.
if ($path === '/report') {
    $raw = ask(SCANNER, 'REPORT');
    $out = ['reachable' => $raw !== null, 'time' => null, 'hits' => [], 'unreachable' => []];
    foreach (explode("\n", (string)$raw) as $line) {
        if (str_starts_with($line, 'time=')) { $out['time'] = substr($line, 5); continue; }
        $p = explode('|', $line);
        if ($p[0] === 'UNREACH' && count($p) >= 3) $out['unreachable'][] = ['ip' => $p[1], 'host' => $p[2]];
        elseif (str_starts_with($p[0], 'PLG-') && count($p) >= 4) $out['hits'][] = ['plugin' => $p[0], 'ip' => $p[1], 'host' => $p[2], 'evidence' => $p[3]];
    }
    echo json_encode($out);
    exit;
}

// Kondisi langsung setiap server dan status kontrol teknis yang bisa dibuktikan dari server itu sendiri.
if ($path === '/status') {
    $hosts = [];
    foreach (HOSTS as $key => $h) {
        $raw = ask($h['addr'], 'STATUS', 2);
        $hosts[$key] = ['name' => $h['name'], 'reachable' => $raw !== null, 'facts' => kv($raw)];
    }
    $f = fn($k, $field) => $hosts[$k]['facts'][$field] ?? null;
    $fidsZone = (string)$f('fids', 'zone');
    $controls = [
        'router'  => $hosts['router']['reachable'] && $f('router', 'admin_password') === 'custom',
        'web'     => $hosts['web']['reachable'] && version_compare(preg_replace('/^PortalCMS /', '', (string)$f('web', 'software')), '3.4', '>='),
        'mfa'     => $f('chk', 'mfa') === 'on',
        'tls'     => in_array($f('db', 'tls_min'), ['1.2', '1.3'], true),
        // terisolasi = PC masih menyala, berada di zona Terisolasi, dan tidak lagi di zona Internal
        'isolate' => $hosts['fids']['reachable'] && str_contains($fidsZone, 'Terisolasi') && !str_contains($fidsZone, 'Internal'),
        'ap'      => !$hosts['ap']['reachable'],
    ];
    echo json_encode(['checked_at' => date('H:i:s'), 'hosts' => $hosts, 'controls' => $controls]);
    exit;
}

// Uji Ketahanan: container penyerang menjalankan tujuh skenario terhadap server tiruan.
if ($path === '/attack') {
    $training = ($_GET['training'] ?? '0') === '1' ? '1' : '0';
    $raw = ask(ATTACKER, 'RUN ' . $training, 40);
    if ($raw === null) { http_response_code(503); echo json_encode(['error' => 'Penyerang tiruan tidak terjangkau']); exit; }
    $res = [];
    foreach (explode("\n", $raw) as $line) {
        $p = explode('|', $line, 3);
        if (count($p) === 3) $res[] = ['code' => $p[0], 'result' => $p[1], 'detail' => $p[2]];
    }
    echo json_encode(['ran_at' => date('H:i:s'), 'results' => $res]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

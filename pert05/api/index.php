<?php
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

$host = getenv('DB_HOST') ?: 'db';
$port = getenv('DB_PORT') ?: '3306';
$name = getenv('DB_NAME') ?: 'airport';
$user = getenv('DB_USER') ?: 'airport';
$pass = getenv('DB_PASSWORD') ?: 'airport';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$name;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (Exception $e) {
    http_response_code(503);
    echo json_encode(['error' => 'Database unavailable']);
    exit;
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];

if ($path === '/health') {
    echo json_encode(['status' => 'ok']);
    exit;
}

if ($method !== 'GET') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

function components_by_code($pdo) {
    $out = [];
    foreach ($pdo->query("SELECT code, host, name, layer, location, has_backup, backup_note, remarks FROM components ORDER BY sort_order") as $c) {
        $c['has_backup'] = (bool)$c['has_backup'];
        $out[$c['code']] = $c;
    }
    return $out;
}

// Tanya satu server tiruan di jaringan airport-lan: jawabannya NORMAL atau TERDAMPAK.
// Tidak menjawab = server dihentikan (docker stop).
function probe($host) {
    $f = @fsockopen($host, 8080, $errno, $errstr, 1);
    if (!$f) return 'Mati';
    stream_set_timeout($f, 1);
    fwrite($f, "
");
    $line = trim((string)fgets($f));
    fclose($f);
    return $line === 'TERDAMPAK' ? 'Terdampak' : ($line === 'NORMAL' ? 'Normal' : 'Mati');
}

function services_with_components($pdo) {
    $out = [];
    foreach ($pdo->query("SELECT code, name, description, owner, hours, pax_per_hour, tolerance FROM services ORDER BY sort_order") as $s) {
        $s['components'] = [];
        $out[$s['code']] = $s;
    }
    foreach ($pdo->query("SELECT service_code, component_code FROM service_components") as $r) {
        $out[$r['service_code']]['components'][] = $r['component_code'];
    }
    return $out;
}

if ($path === '/services') {
    echo json_encode(array_values(services_with_components($pdo)));
    exit;
}

if ($path === '/components') {
    echo json_encode(array_values(components_by_code($pdo)));
    exit;
}

if ($path === '/incidents') {
    echo json_encode($pdo->query("SELECT occurred_on, title, cause, services_hit, duration, flights_delayed, pax_affected, notes FROM incidents ORDER BY occurred_on DESC")->fetchAll());
    exit;
}

// Status langsung: komponen dibaca dari server tiruannya; layanan "Mati" bila komponen
// langsungnya yang tanpa cadangan bermasalah, "Terganggu" bila hanya komponen bercadangan.
if ($path === '/status') {
    $comps = components_by_code($pdo);
    $compStatus = [];
    $bad = [];
    foreach ($comps as $code => $c) {
        $st = probe($c['host']);
        if ($st !== 'Normal') $bad[$code] = true;
        $compStatus[] = ['code' => $code, 'host' => $c['host'], 'name' => $c['name'], 'layer' => $c['layer'], 'status' => $st];
    }

    $svcStatus = [];
    foreach (services_with_components($pdo) as $code => $s) {
        $status = 'Normal';
        foreach ($s['components'] as $cc) {
            if (!isset($bad[$cc])) continue;
            if (!$comps[$cc]['has_backup']) { $status = 'Mati'; break; }
            $status = 'Terganggu';
        }
        $svcStatus[] = ['code' => $code, 'name' => $s['name'], 'status' => $status];
    }

    echo json_encode(['checked_at' => date('H:i:s'), 'services' => $svcStatus, 'components' => $compStatus]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

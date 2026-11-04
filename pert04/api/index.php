<?php
header('Content-Type: application/json');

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

if ($path === '/summary') {
    echo json_encode([
        'inventory'      => (int)$pdo->query("SELECT COUNT(*) FROM inventory")->fetchColumn(),
        'network'        => (int)$pdo->query("SELECT COUNT(*) FROM network_devices")->fetchColumn(),
        'open_tickets'   => (int)$pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'Terbuka'")->fetchColumn(),
        'contracts_due'  => (int)$pdo->query("SELECT COUNT(*) FROM licenses WHERE ends_on <= CURDATE() + INTERVAL 30 DAY")->fetchColumn(),
    ]);
    exit;
}

// Inventaris lama: banyak kolom pemilik kosong, belum diperbarui sejak 2023.
if ($path === '/inventory') {
    echo json_encode($pdo->query("SELECT asset_code, asset_name, asset_type, location, owner, recorded_on, remarks FROM inventory ORDER BY asset_code")->fetchAll());
    exit;
}

if ($path === '/network') {
    echo json_encode($pdo->query("SELECT hostname, ip_address, device_type, location, operating_system, last_seen FROM network_devices ORDER BY INET_ATON(ip_address)")->fetchAll());
    exit;
}

if ($path === '/purchases') {
    echo json_encode($pdo->query("SELECT po_number, po_date, item, quantity, vendor, requested_by, status FROM purchases ORDER BY po_date DESC")->fetchAll());
    exit;
}

if ($path === '/licenses') {
    echo json_encode($pdo->query("SELECT name, kind, vendor, used_for, ends_on, DATEDIFF(ends_on, CURDATE()) AS days_left FROM licenses ORDER BY ends_on")->fetchAll());
    exit;
}

if ($path === '/tickets') {
    echo json_encode($pdo->query("SELECT ticket_no, opened_on, reporter, title, description, status FROM tickets ORDER BY opened_on DESC")->fetchAll());
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

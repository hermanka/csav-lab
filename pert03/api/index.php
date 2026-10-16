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

// Login staf SkyPort
if ($path === '/auth/login' && $method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
    $u = trim($input['username'] ?? '');
    $p = trim($input['password'] ?? '');

    $stmt = $pdo->prepare("SELECT id, username, password, full_name, role FROM staff_users WHERE username = ? LIMIT 1");
    $stmt->execute([$u]);
    $row = $stmt->fetch();

    // Catatan audit: perbandingan kata sandi teks biasa, tanpa aturan kekuatan sandi.
    if (!$row || $row['password'] !== $p) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Nama pengguna atau kata sandi salah.']);
        exit;
    }

    $upd = $pdo->prepare("UPDATE staff_users SET last_login = NOW() WHERE id = ?");
    $upd->execute([$row['id']]);
    $ll = $pdo->prepare("SELECT last_login FROM staff_users WHERE id = ?");
    $ll->execute([$row['id']]);
    $last = $ll->fetch();

    echo json_encode(['success' => true, 'user' => [
        'id' => (int)$row['id'],
        'username' => $row['username'],
        'full_name' => $row['full_name'],
        'role' => $row['role'],
        'last_login' => $last['last_login']
    ]]);
    exit;
}

if ($path === '/flights' && $method === 'GET') {
    $stmt = $pdo->query("SELECT flight_number, destination, gate, departure_time, status FROM flights ORDER BY departure_time");
    echo json_encode($stmt->fetchAll());
    exit;
}

// Catatan audit: seluruh data pribadi dikembalikan tanpa penyamaran, tanpa kontrol peran.
if ($path === '/passengers' && $method === 'GET') {
    $stmt = $pdo->query(
        "SELECT p.full_name, p.passport_number, p.date_of_birth, p.nationality, p.email, p.phone,
                p.booking_reference, p.seat, f.flight_number, f.destination
         FROM passengers p JOIN flights f ON p.flight_id = f.id
         ORDER BY f.flight_number, p.seat"
    );
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($path === '/users' && $method === 'GET') {
    $stmt = $pdo->query("SELECT username, full_name, role, last_login FROM staff_users ORDER BY id");
    echo json_encode($stmt->fetchAll());
    exit;
}

if (preg_match('#^/activity/(\d+)$#', $path, $m) && $method === 'GET') {
    $stmt = $pdo->prepare("SELECT full_name, last_login FROM staff_users WHERE id = ? LIMIT 1");
    $stmt->execute([(int)$m[1]]);
    $row = $stmt->fetch();
    echo json_encode($row ?: ['error' => 'not found']);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

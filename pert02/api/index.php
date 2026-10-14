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

// Health check
if ($path === '/health') {
    echo json_encode(['status' => 'ok']);
    exit;
}

// Flights list
if ($path === '/flights' && $method === 'GET') {
    $stmt = $pdo->query("SELECT * FROM flights ORDER BY departure_time");
    echo json_encode($stmt->fetchAll());
    exit;
}

// ==========================================
// SIMULASI 1 - KIOSK: Self Check-in
// Kelemahan: data dikumpulkan & ditampilkan berlebihan (minimisasi data).
// Respons memuat seluruh kolom tabel, dan UI mencetak semuanya di boarding pass.
// ==========================================
if ($path === '/kiosk/checkin' && $method === 'POST') {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?: $_POST;
    $booking = trim($input['booking_reference'] ?? '');
    $lastName = trim($input['last_name'] ?? '');

    $stmt = $pdo->prepare(
        "SELECT p.*, f.flight_number, f.destination, f.destination_code, f.gate, f.boarding_time
         FROM passengers p
         JOIN flights f ON p.flight_id = f.id
         WHERE UPPER(p.booking_reference) = UPPER(?)
           AND (LOWER(p.full_name) LIKE LOWER(?) OR LOWER(?) = '')
         LIMIT 1"
    );
    $stmt->execute([$booking, '%' . $lastName . '%', $lastName]);
    $passenger = $stmt->fetch();

    if (!$passenger) {
        http_response_code(404);
        echo json_encode([
            'success' => false,
            'message' => 'Data penumpang tidak ditemukan. Periksa kembali kode booking dan nama belakang.'
        ]);
        exit;
    }

    $updateStmt = $pdo->prepare("UPDATE passengers SET checked_in = 1 WHERE id = ?");
    $updateStmt->execute([$passenger['id']]);
    $passenger['checked_in'] = 1;

    echo json_encode([
        'success' => true,
        'message' => 'Check-in berhasil. Boarding pass diterbitkan.',
        'passenger' => $passenger
    ]);
    exit;
}

// ==========================================
// SIMULASI 2 - BOOKING: Cek Status Booking
// Kelemahan: Broken Object Level Authorization / IDOR (OWASP API1).
// Objek penumpang diambil hanya dari nomor urut e-tiket, tanpa memeriksa
// apakah pemanggil memang pemilik tiket tersebut.
// ==========================================
if (preg_match('#^/booking/(\d+)$#', $path, $matches) && $method === 'GET') {
    $id = (int)$matches[1];
    $stmt = $pdo->prepare(
        "SELECT p.*, f.flight_number, f.destination, f.destination_code, f.gate, f.boarding_time
         FROM passengers p
         JOIN flights f ON p.flight_id = f.id
         WHERE p.id = ? LIMIT 1"
    );
    $stmt->execute([$id]);
    $passenger = $stmt->fetch();

    if (!$passenger) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Nomor e-tiket tidak ditemukan.']);
        exit;
    }

    echo json_encode(['success' => true, 'passenger' => $passenger]);
    exit;
}

// ==========================================
// SIMULASI 3 - GATE: Boarding Verification & Statistics
// Kelemahan: Excessive Data Exposure pada endpoint agregat (OWASP API3).
// /gate/flight/{flight} membocorkan manifes lengkap penumpang,
// padahal UI monitor hanya butuh jumlah (boarded vs total).
// ==========================================
if ($path === '/gate/verify' && $method === 'POST') {
    $raw = file_get_contents('php://input');
    $input = json_decode($raw, true) ?: $_POST;
    $booking = trim($input['booking_reference'] ?? '');

    $stmt = $pdo->prepare(
        "SELECT p.*, f.flight_number, f.destination, f.gate
         FROM passengers p
         JOIN flights f ON p.flight_id = f.id
         WHERE UPPER(p.booking_reference) = UPPER(?) LIMIT 1"
    );
    $stmt->execute([$booking]);
    $p = $stmt->fetch();

    if (!$p) {
        http_response_code(404);
        echo json_encode(['success' => false, 'cleared' => false, 'message' => 'Boarding pass tidak dikenali.']);
        exit;
    }

    if (!$p['checked_in']) {
        echo json_encode([
            'success' => false,
            'cleared' => false,
            'message' => 'Penumpang belum menyelesaikan check-in. Arahkan ke Counter.'
        ]);
        exit;
    }

    $up = $pdo->prepare("UPDATE passengers SET boarded = 1 WHERE id = ?");
    $up->execute([$p['id']]);

    echo json_encode([
        'success' => true,
        'cleared' => true,
        'passenger' => [
            'full_name' => $p['full_name'],
            'flight_number' => $p['flight_number'],
            'seat' => $p['seat'],
            'gate' => $p['gate'],
            'boarded' => 1
        ]
    ]);
    exit;
}

if (preg_match('#^/gate/flight/([A-Za-z0-9-]+)$#', $path, $matches) && $method === 'GET') {
    $flightNumber = strtoupper($matches[1]);
    $stmt = $pdo->prepare("SELECT * FROM flights WHERE UPPER(flight_number) = ? LIMIT 1");
    $stmt->execute([$flightNumber]);
    $flight = $stmt->fetch();

    if (!$flight) {
        http_response_code(404);
        echo json_encode(['error' => 'Flight not found']);
        exit;
    }

    // VULNERABILITY NOTE: Mengembalikan daftar lengkap penumpang (nama, booking ref, kursi)
    // padahal UI gate hanya memerlukan angka (jumlah boarded vs total)!
    $pStmt = $pdo->prepare(
        "SELECT full_name, booking_reference, seat, checked_in, boarded
         FROM passengers
         WHERE flight_id = ?
         ORDER BY seat"
    );
    $pStmt->execute([$flight['id']]);
    $manifest = $pStmt->fetchAll();

    $boardedCount = 0;
    foreach ($manifest as $m) {
        if ($m['boarded']) $boardedCount++;
    }

    echo json_encode([
        'flight' => $flight['flight_number'],
        'destination' => $flight['destination'],
        'gate' => $flight['gate'],
        'total' => count($manifest),
        'boarded' => $boardedCount,
        'passengers' => $manifest
    ]);
    exit;
}

http_response_code(404);
echo json_encode(['error' => 'Endpoint not found']);

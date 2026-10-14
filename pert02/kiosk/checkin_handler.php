<?php
header('Content-Type: application/json');

$api = getenv('API_URL') ?: 'http://api';

$raw = file_get_contents('php://input');
$input = json_decode($raw, true) ?: $_POST;

$booking = trim($input['booking_reference'] ?? '');
$lastName = trim($input['last_name'] ?? '');

$payload = json_encode([
    'booking_reference' => $booking,
    'last_name' => $lastName
]);

$ch = curl_init($api . '/kiosk/checkin');
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => $payload,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(503);
    echo json_encode([
        'success' => false,
        'message' => 'Airport API service is unreachable.'
    ]);
    exit;
}

http_response_code($httpCode ?: 200);
echo $response;


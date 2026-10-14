<?php
header('Content-Type: application/json');

// VULNERABILITY NOTE: Excessive Data Exposure in Aggregate Endpoint (OWASP API3)
// The API returns the entire manifest array of all passengers, instead of just total and boarded numbers!
$api = getenv('API_URL') ?: 'http://api';

$flight = trim($_GET['flight'] ?? 'GA-102');

$ch = curl_init($api . '/gate/flight/' . urlencode($flight));
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 5
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($response === false) {
    http_response_code(503);
    echo json_encode(['error' => 'Gate API unreachable.']);
    exit;
}

http_response_code($httpCode ?: 200);
echo $response;


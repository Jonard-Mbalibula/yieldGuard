<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

global $pdo;

if (!is_post_request()) {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

$settings = fetch_mqtt_settings($pdo);
$providedKey = $_SERVER['HTTP_X_INGEST_KEY'] ?? ($_POST['api_key'] ?? '');

if (!is_string($providedKey) || !hash_equals($settings['ingest_key'], $providedKey)) {
    http_response_code(401);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid ingest key.',
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

$rawBody = (string) file_get_contents('php://input');
$payload = json_decode($rawBody, true);
if (!is_array($payload)) {
    $payload = $_POST;
}

$temperature = isset($payload['temp']) ? filter_var($payload['temp'], FILTER_VALIDATE_FLOAT) : false;
$humidity = isset($payload['hum']) ? filter_var($payload['hum'], FILTER_VALIDATE_FLOAT) : false;
$timestamp = isset($payload['timestamp']) && is_string($payload['timestamp']) && $payload['timestamp'] !== '' ? $payload['timestamp'] : gmdate('c');
$sensorId = isset($payload['sensor_id']) && is_string($payload['sensor_id']) ? trim($payload['sensor_id']) : 'warehouse-1';

if ($temperature === false || $humidity === false) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'error',
        'message' => 'Temperature and humidity are required numeric values.',
    ], JSON_UNESCAPED_SLASHES);
    exit;
}

$reading = [
    'timestamp' => $timestamp,
    'temp' => (float) $temperature,
    'hum' => (float) $humidity,
    'sensor_id' => $sensorId !== '' ? $sensorId : 'warehouse-1',
    'source' => 'mqtt_bridge',
    'received_at' => gmdate('c'),
];

save_latest_reading($reading);
append_reading_to_csv($reading['timestamp'], $reading['temp'], $reading['hum'], 'mqtt_bridge');

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => 'success',
    'message' => 'Reading accepted.',
    'reading' => $reading,
], JSON_UNESCAPED_SLASHES);

<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

global $pdo;

require_role('farmer', 'manager', 'admin');

$dataDirectory = __DIR__ . '/data';
$metaFile = $dataDirectory . '/meta.json';

ensure_directory($dataDirectory);

if (!file_exists($metaFile)) {
    file_put_contents($metaFile, json_encode(['lastCleaned' => '4 days ago'], JSON_PRETTY_PRINT));
}

$meta = json_decode((string) file_get_contents($metaFile), true);
$thresholds = fetch_thresholds($pdo);
$mqttSettings = fetch_mqtt_settings($pdo);
$cachedReading = read_latest_reading();

if ($mqttSettings['data_source'] === 'mqtt_bridge' && $cachedReading !== null) {
    $reading = $cachedReading;
} else {
    $reading = [
        'timestamp' => gmdate('c'),
        'temp' => round(24 + (mt_rand(-250, 650) / 100) + sin(microtime(true)) * 1.6, 2),
        'hum' => round(52 + (mt_rand(-220, 520) / 100) + cos(microtime(true)) * 2.4, 2),
        'source' => 'simulation',
    ];

    append_reading_to_csv($reading['timestamp'], $reading['temp'], $reading['hum'], 'simulation');
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'timestamp' => $reading['timestamp'],
    'temp' => $reading['temp'],
    'hum' => $reading['hum'],
    'source' => $reading['source'] ?? 'simulation',
    'lastCleaned' => $meta['lastCleaned'] ?? '4 days ago',
    'thresholds' => [
        'temp' => $thresholds['temp_limit'],
        'hum' => $thresholds['hum_limit'],
    ],
], JSON_UNESCAPED_SLASHES);

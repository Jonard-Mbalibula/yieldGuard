<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

global $pdo;

require_role('admin');

if (!is_post_request()) {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}

try {
    verify_csrf();

    $temperatureLimit = filter_input(INPUT_POST, 'temp', FILTER_VALIDATE_FLOAT);
    $humidityLimit = filter_input(INPUT_POST, 'hum', FILTER_VALIDATE_FLOAT);

    if ($temperatureLimit === false || $humidityLimit === false) {
        throw new RuntimeException('Both thresholds must be valid numbers.');
    }

    $statement = $pdo->prepare('UPDATE thresholds SET temp_limit = ?, hum_limit = ? WHERE id = 1');
    $statement->execute([(float) $temperatureLimit, (float) $humidityLimit]);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'success',
        'message' => 'Thresholds updated successfully.',
    ], JSON_UNESCAPED_SLASHES);
} catch (RuntimeException $exception) {
    http_response_code(422);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode([
        'status' => 'error',
        'message' => $exception->getMessage(),
    ], JSON_UNESCAPED_SLASHES);
}

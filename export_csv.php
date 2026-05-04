<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

require_role('farmer', 'manager', 'admin');

$file = __DIR__ . '/data/readings.csv';

if (!file_exists($file)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    exit('No readings have been recorded yet. Open a dashboard first to generate sample data.');
}

header('Content-Description: File Transfer');
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="yieldguard_readings_' . date('Ymd_His') . '.csv"');
header('Content-Length: ' . (string) filesize($file));
readfile($file);

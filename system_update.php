<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

require_role('admin');

$logDirectory = __DIR__ . '/data';
$logFile = $logDirectory . '/system_log.txt';

ensure_directory($logDirectory);

$entry = sprintf("[%s] System update executed by %s%s", date('c'), current_user()['username'], PHP_EOL);
file_put_contents($logFile, $entry, FILE_APPEND | LOCK_EX);

header('Content-Type: application/json; charset=utf-8');
echo json_encode([
    'status' => 'success',
    'message' => 'System update recorded successfully.',
], JSON_UNESCAPED_SLASHES);

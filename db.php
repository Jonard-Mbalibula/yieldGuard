<?php
declare(strict_types=1);

$host = 'localhost';
$database = 'yieldguard_v2';
$username = 'root';
$password = '';
$charset = 'utf8mb4';

$baseDsn = sprintf('mysql:host=%s;charset=%s', $host, $charset);
$databaseDsn = sprintf('mysql:host=%s;dbname=%s;charset=%s', $host, $database, $charset);
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $bootstrapConnection = new PDO($baseDsn, $username, $password, $options);
    $safeDatabase = str_replace('`', '``', $database);
    $bootstrapConnection->exec("CREATE DATABASE IF NOT EXISTS `{$safeDatabase}` CHARACTER SET {$charset} COLLATE {$charset}_unicode_ci");

    $pdo = new PDO($databaseDsn, $username, $password, $options);

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL,
            role ENUM('farmer', 'manager', 'admin') NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset}"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS thresholds (
            id INT PRIMARY KEY DEFAULT 1,
            temp_limit FLOAT NOT NULL DEFAULT 30.0,
            hum_limit FLOAT NOT NULL DEFAULT 75.0,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset}"
    );

    $pdo->exec(
        "CREATE TABLE IF NOT EXISTS mqtt_settings (
            id INT PRIMARY KEY DEFAULT 1,
            data_source ENUM('simulation', 'mqtt_bridge') NOT NULL DEFAULT 'simulation',
            broker_host VARCHAR(255) NOT NULL DEFAULT '',
            broker_port INT NOT NULL DEFAULT 1883,
            client_id VARCHAR(120) NOT NULL DEFAULT 'yieldguard-web',
            topic VARCHAR(255) NOT NULL DEFAULT 'yieldguard/sensors/warehouse-1',
            username VARCHAR(120) DEFAULT NULL,
            password VARCHAR(255) DEFAULT NULL,
            use_tls TINYINT(1) NOT NULL DEFAULT 0,
            ingest_key VARCHAR(80) NOT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET={$charset}"
    );

    $count = (int) $pdo->query('SELECT COUNT(*) FROM thresholds')->fetchColumn();
    if ($count === 0) {
        $statement = $pdo->prepare('INSERT INTO thresholds (id, temp_limit, hum_limit) VALUES (1, 30.0, 75.0)');
        $statement->execute();
    }

    $mqttCount = (int) $pdo->query('SELECT COUNT(*) FROM mqtt_settings')->fetchColumn();
    if ($mqttCount === 0) {
        $statement = $pdo->prepare(
            'INSERT INTO mqtt_settings (id, data_source, broker_host, broker_port, client_id, topic, username, password, use_tls, ingest_key)
             VALUES (1, :data_source, :broker_host, :broker_port, :client_id, :topic, :username, :password, :use_tls, :ingest_key)'
        );
        $statement->execute([
            'data_source' => 'simulation',
            'broker_host' => '',
            'broker_port' => 1883,
            'client_id' => 'yieldguard-web',
            'topic' => 'yieldguard/sensors/warehouse-1',
            'username' => null,
            'password' => null,
            'use_tls' => 0,
            'ingest_key' => bin2hex(random_bytes(16)),
        ]);
    }
} catch (PDOException $exception) {
    http_response_code(500);
    exit('A database connection error occurred. Please review the local database configuration.');
}

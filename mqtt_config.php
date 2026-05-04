<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/includes/views.php';

global $pdo;

$user = require_role('admin');
$flash = pull_flash();
$settings = fetch_mqtt_settings($pdo);
$latestReading = read_latest_reading();

if (is_post_request()) {
    try {
        verify_csrf();

        $dataSource = (string) ($_POST['data_source'] ?? 'simulation');
        $brokerHost = trim((string) ($_POST['broker_host'] ?? ''));
        $brokerPort = filter_input(INPUT_POST, 'broker_port', FILTER_VALIDATE_INT);
        $clientId = trim((string) ($_POST['client_id'] ?? 'yieldguard-web'));
        $topic = trim((string) ($_POST['topic'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $useTls = isset($_POST['use_tls']) ? 1 : 0;
        $regenerateKey = isset($_POST['regenerate_key']);

        if (!in_array($dataSource, ['simulation', 'mqtt_bridge'], true)) {
            throw new RuntimeException('Choose a valid monitoring source.');
        }

        if ($brokerPort === false || $brokerPort < 1 || $brokerPort > 65535) {
            throw new RuntimeException('Enter a valid MQTT broker port.');
        }

        if ($clientId === '' || $topic === '') {
            throw new RuntimeException('Client ID and topic are required.');
        }

        if ($dataSource === 'mqtt_bridge' && $brokerHost === '') {
            throw new RuntimeException('Broker host is required when MQTT bridge mode is enabled.');
        }

        $ingestKey = $regenerateKey ? generate_ingest_key() : $settings['ingest_key'];
        $storedPassword = $password !== '' ? $password : $settings['password'];

        $statement = $pdo->prepare(
            'UPDATE mqtt_settings
             SET data_source = :data_source,
                 broker_host = :broker_host,
                 broker_port = :broker_port,
                 client_id = :client_id,
                 topic = :topic,
                 username = :username,
                 password = :password,
                 use_tls = :use_tls,
                 ingest_key = :ingest_key
             WHERE id = 1'
        );
        $statement->execute([
            'data_source' => $dataSource,
            'broker_host' => $brokerHost,
            'broker_port' => $brokerPort,
            'client_id' => $clientId,
            'topic' => $topic,
            'username' => $username !== '' ? $username : null,
            'password' => $storedPassword !== '' ? $storedPassword : null,
            'use_tls' => $useTls,
            'ingest_key' => $ingestKey,
        ]);

        flash('success', $regenerateKey ? 'MQTT settings saved and ingest key regenerated.' : 'MQTT settings saved successfully.');
        redirect('mqtt_config.php');
    } catch (RuntimeException $exception) {
        $flash = [
            'type' => 'error',
            'message' => $exception->getMessage(),
        ];
    }

    $settings = fetch_mqtt_settings($pdo);
}

$settings = fetch_mqtt_settings($pdo);
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptDirectory = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$basePath = $scriptDirectory !== '' ? '/' . $scriptDirectory : '';
$ingestUrl = $scheme . '://' . $host . $basePath . '/mqtt_ingest.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?> | MQTT Configuration</title>
    <meta name="description" content="Configure MQTT bridge settings for live yieldGUARD sensor ingestion.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?= e(asset_url('css/app.css')); ?>">
</head>
<body class="dashboard-page admin-theme">
<?php render_dashboard_nav(['label' => 'Administrator'], $user); ?>

<main class="dashboard-shell">
    <section class="dashboard-hero panel">
        <div>
            <p class="eyebrow">Live ingestion</p>
            <h1>MQTT bridge configuration</h1>
            <p class="hero-copy">Configure how yieldGUARD should accept live readings from your sensor network. MQTT bridge mode expects a subscriber service to forward validated readings into this application.</p>
        </div>
        <div class="hero-actions">
            <a class="button button-outline" href="<?= e(app_url('dashboard_admin.php')); ?>"><i class="fa-solid fa-arrow-left"></i> Back to dashboard</a>
        </div>
    </section>

    <?php render_flash_banner($flash); ?>

    <section class="settings-grid">
        <article class="panel settings-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Broker settings</p>
                    <h2>Connection details</h2>
                </div>
            </div>
            <form method="post" class="form-grid">
                <?= csrf_input(); ?>
                <div class="settings-columns">
                    <div class="input-group">
                        <label for="data_source">Monitoring source</label>
                        <select id="data_source" name="data_source">
                            <option value="simulation"<?= $settings['data_source'] === 'simulation' ? ' selected' : ''; ?>>Simulation mode</option>
                            <option value="mqtt_bridge"<?= $settings['data_source'] === 'mqtt_bridge' ? ' selected' : ''; ?>>MQTT bridge mode</option>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="broker_host">Broker host</label>
                        <input id="broker_host" name="broker_host" type="text" value="<?= e($settings['broker_host']); ?>" placeholder="broker.example.com">
                    </div>
                    <div class="input-group">
                        <label for="broker_port">Broker port</label>
                        <input id="broker_port" name="broker_port" type="number" min="1" max="65535" value="<?= e((string) $settings['broker_port']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label for="client_id">Client ID</label>
                        <input id="client_id" name="client_id" type="text" value="<?= e($settings['client_id']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label for="topic">MQTT topic</label>
                        <input id="topic" name="topic" type="text" value="<?= e($settings['topic']); ?>" required>
                    </div>
                    <div class="input-group">
                        <label for="username">MQTT username</label>
                        <input id="username" name="username" type="text" value="<?= e($settings['username']); ?>">
                    </div>
                    <div class="input-group">
                        <label for="password">MQTT password</label>
                        <input id="password" name="password" type="password" placeholder="<?= $settings['password'] !== '' ? 'Saved password will be kept unless replaced' : 'Enter password'; ?>">
                    </div>
                    <div class="input-group input-group-checkbox">
                        <label class="checkbox-row">
                            <input type="checkbox" name="use_tls"<?= $settings['use_tls'] ? ' checked' : ''; ?>>
                            <span>Use TLS/SSL</span>
                        </label>
                    </div>
                </div>
                <div class="inline-row">
                    <label class="checkbox-row">
                        <input type="checkbox" name="regenerate_key">
                        <span>Regenerate ingest key while saving</span>
                    </label>
                    <button type="submit" class="button">Save MQTT settings</button>
                </div>
            </form>
        </article>

        <article class="panel settings-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Bridge details</p>
                    <h2>Live ingestion endpoint</h2>
                </div>
            </div>
            <div class="info-stack">
                <div>
                    <p class="metric-label">Current mode</p>
                    <strong class="metric-value metric-value-small"><?= $settings['data_source'] === 'mqtt_bridge' ? 'MQTT bridge mode' : 'Simulation mode'; ?></strong>
                </div>
                <div>
                    <p class="metric-label">HTTP endpoint</p>
                    <code class="code-block"><?= e($ingestUrl); ?></code>
                </div>
                <div>
                    <p class="metric-label">Ingest key</p>
                    <code class="code-block"><?= e($settings['ingest_key']); ?></code>
                </div>
                <div>
                    <p class="metric-label">Latest live reading</p>
                    <p><?= $latestReading !== null ? e(sprintf('%s | %.1f °C | %.1f%%', $latestReading['timestamp'], $latestReading['temp'], $latestReading['hum'])) : 'No live reading has been received yet.'; ?></p>
                </div>
            </div>
        </article>
    </section>

    <section class="settings-grid">
        <article class="panel settings-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Payload guide</p>
                    <h2>Expected JSON format</h2>
                </div>
            </div>
<pre class="code-block code-block-multiline">POST /mqtt_ingest.php
Header: X-INGEST-KEY: <?= e($settings['ingest_key']); ?>
Content-Type: application/json

{
  "temp": 26.4,
  "hum": 61.8,
  "timestamp": "<?= e(gmdate('c')); ?>",
  "sensor_id": "warehouse-1"
}</pre>
        </article>

        <article class="panel settings-panel">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Implementation notes</p>
                    <h2>How the live flow works</h2>
                </div>
            </div>
            <ul class="auth-list auth-list-compact">
                <li><i class="fa-solid fa-check"></i> Your MQTT client or bridge subscribes to the broker and topic above.</li>
                <li><i class="fa-solid fa-check"></i> It forwards each trusted reading to the ingest endpoint with the <code>X-INGEST-KEY</code> header.</li>
                <li><i class="fa-solid fa-check"></i> The dashboard switches from simulated readings to the latest stored live reading when MQTT bridge mode is enabled.</li>
            </ul>
        </article>
    </section>
</main>

<?php render_site_footer(); ?>
</body>
</html>

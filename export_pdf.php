<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

require_role('farmer', 'manager', 'admin');

$csvFile = __DIR__ . '/data/readings.csv';
$rows = [];

if (file_exists($csvFile)) {
    $handle = fopen($csvFile, 'rb');
    if ($handle !== false) {
        while (($row = fgetcsv($handle)) !== false) {
            $rows[] = $row;
        }
        fclose($handle);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e(APP_NAME); ?> | Climate Report</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: "Manrope", sans-serif;
            margin: 2rem;
            color: #17301f;
            background: #f7f5ef;
        }

        .report-shell {
            max-width: 960px;
            margin: 0 auto;
            background: #fff;
            padding: 2rem;
            border-radius: 24px;
            box-shadow: 0 16px 36px rgba(18, 32, 21, 0.08);
        }

        h1 {
            margin-bottom: 0.4rem;
        }

        p {
            color: #546356;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1.5rem;
        }

        th,
        td {
            padding: 0.9rem;
            border-bottom: 1px solid rgba(23, 48, 31, 0.1);
            text-align: left;
            font-size: 0.95rem;
        }

        th {
            background: #eef3ec;
        }

        .actions {
            margin-top: 1.5rem;
        }

        button {
            border: 0;
            border-radius: 999px;
            padding: 0.85rem 1.2rem;
            background: #1f6b3b;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        @media print {
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <main class="report-shell">
        <h1><?= e(APP_NAME); ?> climate report</h1>
        <p>Generated on <?= e(date('Y-m-d H:i:s')); ?></p>

        <?php if (count($rows) <= 1): ?>
            <p>No readings are available yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Temperature (&deg;C)</th>
                        <th>Humidity (%)</th>
                        <th>Source</th>
                    </tr>
                </thead>
                <tbody>
                    <?php for ($index = 1; $index < count($rows); $index++): ?>
                        <tr>
                            <td><?= e($rows[$index][0] ?? ''); ?></td>
                            <td><?= e($rows[$index][1] ?? ''); ?></td>
                            <td><?= e($rows[$index][2] ?? ''); ?></td>
                            <td><?= e($rows[$index][3] ?? 'simulation'); ?></td>
                        </tr>
                    <?php endfor; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <div class="actions">
            <button type="button" onclick="window.print()">Print or Save as PDF</button>
        </div>
    </main>
</body>
</html>

<?php
declare(strict_types=1);

$pageConfig = [
    'self' => 'dashboard_manager.php',
    'role' => 'manager',
    'label' => 'Warehouse Manager',
    'theme' => 'manager-theme',
    'title' => 'yieldGUARD | Warehouse Manager Dashboard',
    'heading' => 'Warehouse manager dashboard',
    'eyebrow' => 'Operational monitoring',
    'description' => 'Use live readings and quick exports to stay ahead of storage risks and keep warehouse decisions well informed.',
    'assistant_intro' => 'Hello Manager. I am ready to summarize live storage conditions and current threshold risk.',
    'assistant_safe' => 'The current warehouse readings are inside the configured operating limits.',
    'assistant_warning' => 'One or more warehouse conditions are above target. Review the charts and arrange an intervention.',
];

require __DIR__ . '/includes/dashboard-page.php';

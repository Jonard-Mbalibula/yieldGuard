<?php
declare(strict_types=1);

$pageConfig = [
    'self' => 'dashboard_admin.php',
    'role' => 'admin',
    'label' => 'Administrator',
    'theme' => 'admin-theme',
    'title' => 'yieldGUARD | Administrator Dashboard',
    'heading' => 'Administrator dashboard',
    'eyebrow' => 'System oversight',
    'description' => 'Review live warehouse readings, manage threshold limits, and export reports from one consolidated control surface.',
    'assistant_intro' => 'Hello Administrator. I am watching the live readings and can summarize current risk levels.',
    'assistant_safe' => 'Current readings are inside the configured limits, so storage conditions look stable right now.',
    'assistant_warning' => 'At least one reading is above the configured threshold. Review the charts and respond quickly.',
];

require __DIR__ . '/includes/dashboard-page.php';

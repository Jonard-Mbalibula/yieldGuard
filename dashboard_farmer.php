<?php
declare(strict_types=1);

$pageConfig = [
    'self' => 'dashboard_farmer.php',
    'role' => 'farmer',
    'label' => 'Farmer',
    'theme' => 'farmer-theme',
    'title' => 'yieldGUARD | Farmer Dashboard',
    'heading' => 'Farmer dashboard',
    'eyebrow' => 'Storage quality',
    'description' => 'Track day-to-day storage conditions with a streamlined view focused on practical quality and safety checks.',
    'assistant_intro' => 'Hello. I am monitoring your storage conditions and can help explain the latest readings.',
    'assistant_safe' => 'The latest temperature and humidity are still inside the safe range for the configured thresholds.',
    'assistant_warning' => 'One or more conditions are above the safe range. Consider ventilation or corrective action now.',
];

require __DIR__ . '/includes/dashboard-page.php';

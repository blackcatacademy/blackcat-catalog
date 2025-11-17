<?php

declare(strict_types=1);

return [
    'config_profile' => [
        'file' => dirname(__DIR__) . '/../blackcat-config/config/profiles.php',
        'environment' => 'development',
    ],
    'paths' => [
        'root' => dirname(__DIR__),
        'docs_root' => dirname(__DIR__) . '/docs',
    ],
    'sources' => [
        dirname(__DIR__) . '/catalog/backend.php',
    ],
    'integrations' => [
        'machine_catalog' => dirname(__DIR__) . '/../blackcat-modules/modules.json',
    ],
    'telemetry' => [
        'prometheus_file' => dirname(__DIR__) . '/var/catalog.prom',
    ],
    'security' => [
        'require_machine_catalog' => true,
        'require_docs' => true,
        'require_dependencies' => true,
    ],
];

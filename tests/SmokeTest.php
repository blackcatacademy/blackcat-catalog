<?php

declare(strict_types=1);

require __DIR__ . '/../src/autoload.php';

use BlackCat\Catalog\CatalogRuntime;
use BlackCat\Catalog\Config\CatalogConfig;

$config = CatalogConfig::fromFile(__DIR__ . '/../config/example.catalog.php');
$runtime = CatalogRuntime::boot($config);

$modules = $runtime->listModules();
assert($modules !== []);

$auth = $runtime->showModule('blackcat-auth');
assert($auth !== null);
assert($auth->category() === 'identity');

$report = $runtime->scanSecurity();
assert($report->isSuccessful());

echo "Catalog smoke test ok\n";

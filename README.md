# BlackCat Module Catalog

Human-readable katalog modulů, který doplňuje machine-readable JSON z `blackcat-modules`. Stage 1 přidává konfigurovatelný loader, CLI a security/integration kontroly, aby šly rychle ověřit vazby mezi dokumentací a instalátorem.

## Stage 1 – Foundation
- PHP config loader (`config/example.catalog.php`) + env profil z `blackcat-config`.
- Registry pro moduly (`catalog/backend.php`) + telemetrie do `var/catalog.prom`.
- CLI `bin/catalog` s příkazy `modules:list`, `module:show`, `security:scan`.
- Security scanner validuje, že všechny moduly mají docs a že odpovídají `blackcat-modules/modules.json`.
- Smoke test: `php tests/SmokeTest.php`.

## Configuration
`config/example.catalog.php` ukazuje, jak poskládat zdroje a integrace:

```php
return [
    'paths' => [
        'root' => dirname(__DIR__),
        'docs_root' => dirname(__DIR__) . '/docs',
    ],
    'sources' => [dirname(__DIR__) . '/catalog/backend.php'],
    'integrations' => [
        'machine_catalog' => dirname(__DIR__) . '/../blackcat-modules/modules.json',
    ],
    'telemetry' => ['prometheus_file' => dirname(__DIR__) . '/var/catalog.prom'],
];
```

Nastav `BLACKCAT_CATALOG_CONFIG` nebo použij `--config` pokud chceš spouštět CLI s vlastní konfigurací.

## CLI Usage

```bash
php bin/catalog modules:list
php bin/catalog modules:list --category=identity
php bin/catalog module:show blackcat-auth | jq
php bin/catalog security:scan --format=json
```

`security:scan` validuje existenci dokumentace, dependency links a sync s `blackcat-modules`. Výstup lze ingestovat do CI protože končí s nenulovým exit kodem při chybě.

## Telemetry a testy
- Telemetrie se ukládá do `var/catalog.prom` (Prometheus text format) – metriky `catalog_command_total` a výsledky security scanů.
- Smoke test pokrývá načtení configu a security check: `php tests/SmokeTest.php`.

## Dokumentace
- `docs/modules/*.md` – detail každého backend modulu, cross-links do dalších repozitářů.
- `docs/ROADMAP.md` – další fáze (frontend katalog, playbooks, AI guidance).

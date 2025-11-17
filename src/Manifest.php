<?php

declare(strict_types=1);

namespace BlackCat\Catalog;

/**
 * Auto-generated descriptor stub to anchor blackcat-catalog source tree.
 * Populate orchestrators/services per docs/ROADMAP.md.
 */
final class Manifest
{
    public const REPOSITORY = 'blackcat-catalog';

    public static function describe(): array
    {
        return [
            'repository' => self::REPOSITORY,
            'role' => 'Human-readable module catalog.',
            'integrations' => 'Detailed docs/playbooks for selecting modules; complements machine-readable catalog.',
            'status' => 'stage-1-foundation',
            'cli' => 'bin/catalog',
            'telemetry' => 'var/catalog.prom',
        ];
    }
}

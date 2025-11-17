<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Telemetry;

final class CatalogTelemetry
{
    /** @var array<string,int> */
    private array $counters = [];

    public function __construct(private readonly ?string $prometheusFile)
    {
    }

    public function recordCommand(string $command): void
    {
        $metric = 'catalog_command_total{command="' . $this->sanitize($command) . '"}';
        $this->increment($metric);
    }

    public function recordSecurityScan(bool $ok): void
    {
        $metric = $ok ? 'catalog_security_scan_success_total' : 'catalog_security_scan_failure_total';
        $this->increment($metric);
    }

    private function increment(string $metric, int $value = 1): void
    {
        $this->counters[$metric] = ($this->counters[$metric] ?? 0) + $value;
        $this->flush();
    }

    private function flush(): void
    {
        if ($this->prometheusFile === null) {
            return;
        }

        $dir = dirname($this->prometheusFile);
        if (!is_dir($dir)) {
            mkdir($dir, 0777, true);
        }

        $lines = [];
        foreach ($this->counters as $metric => $value) {
            $lines[] = sprintf('%s %d', $metric, $value);
        }

        file_put_contents($this->prometheusFile, implode("\n", $lines));
    }

    private function sanitize(string $label): string
    {
        return preg_replace('/[^a-zA-Z0-9_:\-]/', '_', $label) ?? 'unknown';
    }
}

<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Integration;

final class MachineCatalog
{
    /** @var array<string,array<string,mixed>> */
    private array $modules;

    private function __construct(array $modules)
    {
        $this->modules = $modules;
    }

    public static function fromPath(?string $path): self
    {
        if ($path === null || !is_file($path)) {
            return new self([]);
        }

        $raw = file_get_contents($path);
        $decoded = $raw ? json_decode($raw, true) : null;
        if (!is_array($decoded)) {
            return new self([]);
        }

        $modules = [];
        foreach ($decoded as $entry) {
            if (!is_array($entry)) {
                continue;
            }
            $name = strtolower(trim((string) ($entry['name'] ?? '')));
            if ($name === '') {
                continue;
            }
            $modules[$name] = $entry;
        }

        return new self($modules);
    }

    public function has(string $name): bool
    {
        return isset($this->modules[strtolower($name)]);
    }

    /**
     * @return array<string,mixed>|null
     */
    public function get(string $name): ?array
    {
        return $this->modules[strtolower($name)] ?? null;
    }

    /**
     * @return array<int,string>
     */
    public function names(): array
    {
        return array_keys($this->modules);
    }
}

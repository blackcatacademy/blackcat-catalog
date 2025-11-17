<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Registry;

use BlackCat\Catalog\Config\CatalogConfig;
use InvalidArgumentException;

final class ModuleRegistry
{
    /** @var array<string,ModuleDefinition> */
    private array $modules = [];

    private function __construct()
    {
    }

    public static function fromConfig(CatalogConfig $config): self
    {
        $registry = new self();
        foreach ($config->sourceFiles() as $source) {
            if (!is_file($source)) {
                throw new InvalidArgumentException("Catalog source missing: {$source}");
            }

            $entries = require $source;
            if (!is_array($entries)) {
                throw new InvalidArgumentException("Catalog source must return array: {$source}");
            }

            foreach ($entries as $entry) {
                if (!is_array($entry)) {
                    continue;
                }
                $definition = ModuleDefinition::fromArray($entry, $source);
                $registry->modules[strtolower($definition->name())] = $definition;
            }
        }

        return $registry;
    }

    /**
     * @return array<int,ModuleDefinition>
     */
    public function modules(?string $category = null): array
    {
        if ($category === null) {
            return array_values($this->modules);
        }

        $category = strtolower($category);
        $filtered = [];
        foreach ($this->modules as $definition) {
            if (strtolower($definition->category()) === $category) {
                $filtered[] = $definition;
            }
        }

        return $filtered;
    }

    public function find(string $name): ?ModuleDefinition
    {
        $key = strtolower($name);
        return $this->modules[$key] ?? null;
    }

    /**
     * @return array<int,string>
     */
    public function categories(): array
    {
        $categories = [];
        foreach ($this->modules as $definition) {
            $categories[] = $definition->category();
        }
        sort($categories);
        return array_values(array_unique($categories));
    }

    public function count(): int
    {
        return count($this->modules);
    }
}

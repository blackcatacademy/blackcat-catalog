<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Registry;

use InvalidArgumentException;

final class ModuleDefinition
{
    /** @var array<int,string> */
    private array $capabilities;
    /** @var array<int,string> */
    private array $dependencies;
    /** @var array<int,string> */
    private array $cli;
    /** @var array<int,string> */
    private array $docs;

    private function __construct(
        private readonly string $name,
        private readonly string $category,
        private readonly string $summary,
        array $capabilities,
        array $dependencies,
        array $cli,
        array $docs,
        private readonly string $source
    ) {
        $this->capabilities = $capabilities;
        $this->dependencies = $dependencies;
        $this->cli = $cli;
        $this->docs = $docs;
    }

    /**
     * @param array<string,mixed> $payload
     */
    public static function fromArray(array $payload, string $source): self
    {
        $name = trim((string) ($payload['name'] ?? ''));
        $category = trim((string) ($payload['category'] ?? ''));
        $summary = trim((string) ($payload['summary'] ?? ''));

        if ($name === '' || $category === '' || $summary === '') {
            throw new InvalidArgumentException("Invalid module definition in {$source}");
        }

        $capabilities = self::normalizeList($payload['capabilities'] ?? []);
        $dependencies = self::normalizeList($payload['dependencies'] ?? []);
        $cli = self::normalizeList($payload['cli'] ?? []);
        $docs = self::normalizeList($payload['docs'] ?? []);

        return new self($name, $category, $summary, $capabilities, $dependencies, $cli, $docs, $source);
    }

    public function name(): string
    {
        return $this->name;
    }

    public function category(): string
    {
        return $this->category;
    }

    public function summary(): string
    {
        return $this->summary;
    }

    /**
     * @return array<int,string>
     */
    public function capabilities(): array
    {
        return $this->capabilities;
    }

    /**
     * @return array<int,string>
     */
    public function dependencies(): array
    {
        return $this->dependencies;
    }

    /**
     * @return array<int,string>
     */
    public function cli(): array
    {
        return $this->cli;
    }

    /**
     * @return array<int,string>
     */
    public function docs(): array
    {
        return $this->docs;
    }

    public function source(): string
    {
        return $this->source;
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'category' => $this->category,
            'summary' => $this->summary,
            'capabilities' => $this->capabilities,
            'dependencies' => $this->dependencies,
            'cli' => $this->cli,
            'docs' => $this->docs,
        ];
    }

    /**
     * @param mixed $list
     * @return array<int,string>
     */
    private static function normalizeList(mixed $list): array
    {
        if (!is_array($list)) {
            return [];
        }

        $values = [];
        foreach ($list as $value) {
            if (!is_string($value)) {
                continue;
            }
            $value = trim($value);
            if ($value === '') {
                continue;
            }
            $values[] = $value;
        }

        return array_values(array_unique($values));
    }
}

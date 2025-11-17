<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Config;

use InvalidArgumentException;

final class CatalogConfig
{
    /** @var array<string,mixed> */
    private array $payload;
    private string $rootDir;

    private function __construct(array $payload, string $rootDir)
    {
        $this->payload = $payload;
        $this->rootDir = $rootDir;
    }

    public static function fromFile(string $path): self
    {
        if (!is_file($path)) {
            throw new InvalidArgumentException("Catalog config missing: {$path}");
        }

        $raw = require $path;
        if (!is_array($raw)) {
            throw new InvalidArgumentException('Catalog config must return array');
        }

        $profileEnv = self::loadProfileEnv($raw);
        $resolved = self::resolve($raw, $profileEnv);

        $rootDir = $resolved['paths']['root'] ?? dirname(__DIR__, 2);
        if (!is_string($rootDir) || $rootDir === '') {
            $rootDir = dirname(__DIR__, 2);
        }

        return new self($resolved, $rootDir);
    }

    /**
     * @return array<int,string>
     */
    public function sourceFiles(): array
    {
        $sources = $this->payload['sources'] ?? [];
        if (!is_array($sources)) {
            return [];
        }

        $files = [];
        foreach ($sources as $source) {
            if (!is_string($source) || $source === '') {
                continue;
            }
            $files[] = $this->absolutePath($source);
        }

        return $files;
    }

    public function moduleCatalogPath(): ?string
    {
        $path = $this->payload['integrations']['machine_catalog'] ?? null;
        if (!is_string($path) || $path === '') {
            return null;
        }

        return $this->absolutePath($path);
    }

    public function docsRoot(): string
    {
        $root = $this->payload['paths']['docs_root'] ?? ($this->rootDir . '/docs');
        if (!is_string($root) || $root === '') {
            $root = $this->rootDir . '/docs';
        }

        return $this->absolutePath($root);
    }

    public function repoRoot(): string
    {
        return $this->rootDir;
    }

    public function telemetryFile(): ?string
    {
        $file = $this->payload['telemetry']['prometheus_file'] ?? null;
        if (!is_string($file) || $file === '') {
            return null;
        }

        return $this->absolutePath($file);
    }

    /**
     * @return array<string,mixed>
     */
    public function security(): array
    {
        $security = $this->payload['security'] ?? [];
        return is_array($security) ? $security : [];
    }

    /**
     * @param mixed $value
     * @return mixed
     */
    private static function resolve(mixed $value, array $profileEnv): mixed
    {
        if (is_string($value)) {
            if (preg_match('/^\$\{env:([^}]+)}/', $value, $matches)) {
                $envKey = $matches[1];
                return $profileEnv[$envKey] ?? getenv($envKey) ?: '';
            }
            if (preg_match('/^\$\{file:([^}]+)}/', $value, $matches)) {
                $file = $matches[1];
                return is_file($file) ? trim((string) file_get_contents($file)) : '';
            }
            return $value;
        }

        if (is_array($value)) {
            $resolved = [];
            foreach ($value as $key => $inner) {
                $resolved[$key] = self::resolve($inner, $profileEnv);
            }
            return $resolved;
        }

        return $value;
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,string>
     */
    private static function loadProfileEnv(array $payload): array
    {
        $profile = $payload['config_profile'] ?? null;
        if (!is_array($profile)) {
            return [];
        }

        $file = $profile['file'] ?? null;
        if (!is_string($file) || !is_file($file)) {
            return [];
        }

        $targetEnv = $profile['environment'] ?? null;
        $targetName = $profile['name'] ?? null;

        $autoload = dirname(__DIR__, 3) . '/blackcat-config/src/autoload.php';
        if (is_file($autoload)) {
            require_once $autoload;
        }

        if (class_exists('\\BlackCat\\Config\\Config\\ProfileConfig')) {
            $profiles = \BlackCat\Config\Config\ProfileConfig::fromFile($file)->profiles();
            foreach ($profiles as $configProfile) {
                $matches = ($targetName && $configProfile->name() === $targetName)
                    || ($targetEnv && $configProfile->environment() === $targetEnv);
                if ($matches) {
                    return $configProfile->env();
                }
            }
        }

        $raw = require $file;
        if (!is_array($raw)) {
            return [];
        }

        foreach ($raw as $candidate) {
            $matches = ($targetName && ($candidate['name'] ?? null) === $targetName)
                || ($targetEnv && ($candidate['environment'] ?? null) === $targetEnv);
            if ($matches) {
                $env = $candidate['env'] ?? [];
                return is_array($env) ? $env : [];
            }
        }

        return [];
    }

    private function absolutePath(string $path): string
    {
        if ($path === '') {
            return $path;
        }

        if ($this->isAbsolutePath($path)) {
            return $path;
        }

        return rtrim($this->rootDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($path, DIRECTORY_SEPARATOR);
    }

    private function isAbsolutePath(string $path): bool
    {
        return str_starts_with($path, DIRECTORY_SEPARATOR)
            || (preg_match('/^[A-Za-z]:\\\\/', $path) === 1);
    }
}

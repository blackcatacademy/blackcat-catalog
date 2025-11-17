<?php

declare(strict_types=1);

namespace BlackCat\Catalog;

use BlackCat\Catalog\Config\CatalogConfig;
use BlackCat\Catalog\Integration\MachineCatalog;
use BlackCat\Catalog\Registry\ModuleDefinition;
use BlackCat\Catalog\Registry\ModuleRegistry;
use BlackCat\Catalog\Security\CatalogSecurityReport;
use BlackCat\Catalog\Security\CatalogSecurityScanner;
use BlackCat\Catalog\Telemetry\CatalogTelemetry;

final class CatalogRuntime
{
    private function __construct(
        private readonly CatalogConfig $config,
        private readonly ModuleRegistry $registry,
        private readonly MachineCatalog $machineCatalog,
        private readonly CatalogTelemetry $telemetry
    ) {
    }

    public static function boot(CatalogConfig $config): self
    {
        $registry = ModuleRegistry::fromConfig($config);
        $machineCatalog = MachineCatalog::fromPath($config->moduleCatalogPath());
        $telemetry = new CatalogTelemetry($config->telemetryFile());

        return new self($config, $registry, $machineCatalog, $telemetry);
    }

    /**
     * @return array<int,ModuleDefinition>
     */
    public function listModules(?string $category = null): array
    {
        $this->telemetry->recordCommand('modules:list');
        return $this->registry->modules($category);
    }

    public function showModule(string $name): ?ModuleDefinition
    {
        $this->telemetry->recordCommand('module:show');
        return $this->registry->find($name);
    }

    public function registry(): ModuleRegistry
    {
        return $this->registry;
    }

    public function config(): CatalogConfig
    {
        return $this->config;
    }

    public function machineCatalog(): MachineCatalog
    {
        return $this->machineCatalog;
    }

    public function telemetry(): CatalogTelemetry
    {
        return $this->telemetry;
    }

    public function scanSecurity(): CatalogSecurityReport
    {
        $scanner = new CatalogSecurityScanner($this->config, $this->registry, $this->machineCatalog);
        $report = $scanner->scan();
        $this->telemetry->recordSecurityScan($report->isSuccessful());
        return $report;
    }
}

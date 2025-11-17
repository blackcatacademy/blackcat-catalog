<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Security;

use BlackCat\Catalog\Config\CatalogConfig;
use BlackCat\Catalog\Integration\MachineCatalog;
use BlackCat\Catalog\Registry\ModuleDefinition;
use BlackCat\Catalog\Registry\ModuleRegistry;

final class CatalogSecurityScanner
{
    public function __construct(
        private readonly CatalogConfig $config,
        private readonly ModuleRegistry $registry,
        private readonly MachineCatalog $machineCatalog
    ) {
    }

    public function scan(): CatalogSecurityReport
    {
        $errors = [];
        $warnings = [];
        $security = $this->config->security();
        $requireDocs = (bool) ($security['require_docs'] ?? false);
        $requireDependencies = (bool) ($security['require_dependencies'] ?? false);
        $requireMachineCatalog = (bool) ($security['require_machine_catalog'] ?? false);

        if ($requireMachineCatalog && $this->config->moduleCatalogPath() === null) {
            $errors[] = 'Machine catalog path missing in config.';
        }

        foreach ($this->registry->modules() as $module) {
            $errors = array_merge($errors, $this->validateModuleDocs($module, $requireDocs));
            [$moduleErrors, $moduleWarnings] = $this->validateDependencies($module, $requireDependencies);
            $errors = array_merge($errors, $moduleErrors);
            $warnings = array_merge($warnings, $moduleWarnings);

            if ($this->config->moduleCatalogPath() !== null && !$this->machineCatalog->has($module->name())) {
                $warnings[] = sprintf('Module %s is missing from blackcat-modules.', $module->name());
            }
        }

        return new CatalogSecurityReport($errors, $warnings, $this->registry->count());
    }

    /**
     * @return array<int,string>
     */
    private function validateModuleDocs(ModuleDefinition $module, bool $requireDocs): array
    {
        if (!$requireDocs) {
            return [];
        }

        $errors = [];
        foreach ($module->docs() as $doc) {
            $absolute = $this->resolvePath($doc);
            if (!is_file($absolute)) {
                $errors[] = sprintf('Doc %s missing for module %s', $doc, $module->name());
            }
        }

        if ($module->docs() === []) {
            $errors[] = sprintf('Module %s is missing docs reference', $module->name());
        }

        return $errors;
    }

    /**
     * @return array{0:array<int,string>,1:array<int,string>}
     */
    private function validateDependencies(ModuleDefinition $module, bool $requireDependencies): array
    {
        $errors = [];
        $warnings = [];

        $dependencies = $module->dependencies();
        if ($requireDependencies && $dependencies === []) {
            $errors[] = sprintf('Module %s has no declared dependencies', $module->name());
            return [$errors, $warnings];
        }

        foreach ($dependencies as $dependency) {
            if ($this->registry->find($dependency) !== null) {
                continue;
            }
            if ($this->machineCatalog->has($dependency)) {
                continue;
            }
            $warnings[] = sprintf('Dependency %s (declared by %s) not found in catalog sources', $dependency, $module->name());
        }

        return [$errors, $warnings];
    }

    private function resolvePath(string $relative): string
    {
        if ($relative === '') {
            return $relative;
        }

        if ($relative[0] === DIRECTORY_SEPARATOR || preg_match('/^[A-Za-z]:\\/', $relative) === 1) {
            return $relative;
        }

        return rtrim($this->config->repoRoot(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . ltrim($relative, DIRECTORY_SEPARATOR);
    }
}

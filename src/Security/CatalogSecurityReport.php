<?php

declare(strict_types=1);

namespace BlackCat\Catalog\Security;

final class CatalogSecurityReport
{
    /**
     * @param array<int,string> $errors
     * @param array<int,string> $warnings
     */
    public function __construct(
        private readonly array $errors,
        private readonly array $warnings,
        private readonly int $modulesChecked
    ) {
    }

    /**
     * @return array<int,string>
     */
    public function errors(): array
    {
        return $this->errors;
    }

    /**
     * @return array<int,string>
     */
    public function warnings(): array
    {
        return $this->warnings;
    }

    public function modulesChecked(): int
    {
        return $this->modulesChecked;
    }

    public function isSuccessful(): bool
    {
        return $this->errors === [];
    }

    /**
     * @return array<string,mixed>
     */
    public function toArray(): array
    {
        return [
            'modules_checked' => $this->modulesChecked,
            'errors' => $this->errors,
            'warnings' => $this->warnings,
            'status' => $this->isSuccessful() ? 'ok' : 'failed',
        ];
    }
}

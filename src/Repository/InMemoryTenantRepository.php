<?php

declare(strict_types=1);

namespace DocumentValidation\Repository;

use DocumentValidation\Exception\TenantDoesNotExistException;
use DocumentValidation\Model\Tenant;
use LogicException;

final class InMemoryTenantRepository implements TenantRepositoryInterface
{
    /** @var array<string, Tenant> */
    private array $tenantsById = [];

    public function add(Tenant $tenant): void
    {
        if (isset($this->tenantsById[$tenant->id])) {
            throw new LogicException(sprintf('Tenant "%s" is already added.', $tenant->id));
        }

        $this->tenantsById[$tenant->id] = $tenant;
    }

    /**
     * @inheritDoc
     */
    public function findById(string $tenantId): Tenant
    {
        return $this->tenantsById[$tenantId] ?? throw TenantDoesNotExistException::withId($tenantId);
    }

    public function findAll(): array
    {
        return $this->tenantsById;
    }
}

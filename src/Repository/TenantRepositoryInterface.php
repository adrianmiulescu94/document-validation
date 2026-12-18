<?php

declare(strict_types=1);

namespace DocumentValidation\Repository;

use DocumentValidation\Exception\TenantDoesNotExistException;
use DocumentValidation\Model\Tenant;

interface TenantRepositoryInterface
{
    /**
     * @param string $tenantId
     * @return Tenant
     * @throws TenantDoesNotExistException
     */
    public function findById(string $tenantId): Tenant;
}

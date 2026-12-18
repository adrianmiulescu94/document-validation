<?php

declare(strict_types=1);

namespace DocumentValidation\Exception;

use Exception;

final class TenantDoesNotExistException extends Exception
{
    public static function withId(string $tenantId): self
    {
        return new self(sprintf('Tenant with id %s does not exist.', $tenantId));
    }
}

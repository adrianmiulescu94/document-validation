<?php

declare(strict_types=1);

namespace DocumentValidation\Model;

use InvalidArgumentException;

final readonly class Document
{
    public function __construct(
        public string $id,
        public string $tenantId,
        public string $content,
        public array $metadata = [],
    ) {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Document id must not be blank.');
        }

        if (trim($tenantId) === '') {
            throw new InvalidArgumentException('Tenant id must not be blank.');
        }
    }
}

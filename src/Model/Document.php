<?php

declare(strict_types=1);

namespace DocumentValidation\Model;

final readonly class Document
{
    public function __construct(
        public string $id,
        public string $tenantId,
        public string $content,
        public array $metadata = [],
    ) {
    }
}

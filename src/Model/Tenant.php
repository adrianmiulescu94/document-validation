<?php

declare(strict_types=1);

namespace DocumentValidation\Model;

use DocumentValidation\Validation\Rule\ValidationRule;

final readonly class Tenant
{
    /** @var ValidationRule[] */
    public array $validationRules;

    public function __construct(
        public string $id,
        public string $name,
        ValidationRule ...$validationRules,
    ) {
        $this->validationRules = $validationRules;
    }
}

<?php

declare(strict_types=1);

namespace DocumentValidation\Model;

use DocumentValidation\Validation\Rule\ValidationRule;
use InvalidArgumentException;

final readonly class Tenant
{
    /** @var ValidationRule[] */
    public array $validationRules;

    public function __construct(
        public string $id,
        ValidationRule ...$validationRules,
    ) {
        if (trim($id) === '') {
            throw new InvalidArgumentException('Tenant id must not be blank.');
        }

        $this->validationRules = $validationRules;
    }
}

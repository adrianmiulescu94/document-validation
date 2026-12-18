<?php

declare(strict_types=1);

namespace DocumentValidation\Validation;

final readonly class ValidationResult
{
    public bool $isValid;
    public array $errors;
}

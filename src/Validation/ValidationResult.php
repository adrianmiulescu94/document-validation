<?php

declare(strict_types=1);

namespace DocumentValidation\Validation;

use InvalidArgumentException;

final readonly class ValidationResult
{
    public bool $isValid;
    public array $errors;

    public function __construct(Error ...$errors)
    {
        foreach ($errors as $error) {
            if (trim($error) === '') {
                throw new InvalidArgumentException('Error messages must not be blank.');
            }
        }

        $this->errors = $errors;
        $this->isValid = $this->errors === [];
    }
}

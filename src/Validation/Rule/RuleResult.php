<?php

declare(strict_types = 1);

namespace DocumentValidation\Validation\Rule;

use InvalidArgumentException;

final readonly class RuleResult
{
    private function __construct(
        public bool $passed,
        public ?string $errorMessage = null,
    ) {
        if ($this->errorMessage !== null && trim($this->errorMessage) === '') {
            throw new InvalidArgumentException('Error message must not be blank.');
        }
    }

    public static function passed(): self
    {
        return new self(true);
    }

    public static function fail(string $errorMessage): self
    {
        return new self(false, $errorMessage);
    }
}

<?php

declare(strict_types=1);

namespace DocumentValidation\Validation;

use DocumentValidation\Validation\Rule\RuleResult;

final readonly class ValidationResult
{
    public bool $isValid;
    public array $errors;

    public function __construct(RuleResult ...$ruleResults)
    {
        $errors = [];
        foreach ($ruleResults as $ruleResult) {
            if ($ruleResult->passed) {
                continue;
            }
            $errors[] = $ruleResult->errorMessage;
        }

        $this->errors = $errors;
        $this->isValid = $errors === [];
    }
}

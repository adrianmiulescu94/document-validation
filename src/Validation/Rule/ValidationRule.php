<?php

declare(strict_types=1);

namespace DocumentValidation\Validation\Rule;

use DocumentValidation\Model\Document;
use DocumentValidation\Validation\ValidationResult;

interface ValidationRule
{
    public function validate(Document $document): ValidationResult;
}

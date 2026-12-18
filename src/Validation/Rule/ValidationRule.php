<?php

declare(strict_types=1);

namespace DocumentValidation\Validation\Rule;

use DocumentValidation\Model\Document;

interface ValidationRule
{
    public function validate(Document $document): RuleResult;
}

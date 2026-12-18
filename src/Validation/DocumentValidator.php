<?php

declare(strict_types=1);

namespace DocumentValidation\Validation;

use DocumentValidation\Model\Document;
use DocumentValidation\Repository\TenantRepositoryInterface;

final readonly class DocumentValidator
{
    public function __construct(private TenantRepositoryInterface $tenantRepository)
    {
    }

    public function validate(Document $document): ValidationResult
    {
        $tenant = $this->tenantRepository->findById($document->tenantId);

        $ruleResults = [];
        foreach ($tenant->validationRules as $rule) {
            $ruleResults[] = $rule->validate($document);
        }

        return new ValidationResult(...$ruleResults);
    }
}

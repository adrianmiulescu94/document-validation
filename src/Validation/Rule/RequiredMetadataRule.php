<?php

declare(strict_types=1);

namespace DocumentValidation\Validation\Rule;

use DocumentValidation\Model\Document;
use InvalidArgumentException;
use Override;

final readonly class RequiredMetadataRule implements ValidationRule
{
    /** @var string[] */
    private array $fields;

    public function __construct(string ...$fields)
    {
        foreach ($fields as $fieldName) {
            if (trim($fieldName) === '') {
                throw new InvalidArgumentException('Required metadata fields must not be blank.');
            }
        }

        $this->fields = array_unique($fields);
    }

    #[Override]
    public function validate(Document $document): RuleResult
    {
        $missingFields = [];
        foreach ($this->fields as $field) {
            if ($this->isBlank($document->metadata[$field] ?? null)) {
                $missingFields[] = $field;
            }
        }

        if (empty($missingFields)) {
            return RuleResult::passed();
        }

        return RuleResult::fail(
            sprintf('The following metadata fields are missing: %s', implode(', ', $missingFields))
        );
    }

    private function isBlank(mixed $value): bool
    {
        return $value === null
            || $value === []
            || (is_string($value) && trim($value) === '');
    }
}

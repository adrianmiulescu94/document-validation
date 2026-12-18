<?php

declare(strict_types=1);

namespace DocumentValidation\Validation\Rule;

use DocumentValidation\Model\Document;
use InvalidArgumentException;
use Override;

final readonly class MaximumDocumentSizeRule implements ValidationRule
{
    public function __construct(private int $maxBytes)
    {
        if ($this->maxBytes < 1) {
            throw new InvalidArgumentException('Maximum document size must be at least 1 byte.');
        }
    }

    #[Override]
    public function validate(Document $document): RuleResult
    {
        $bytes = strlen($document->content);

        if ($bytes <= $this->maxBytes) {
            return RuleResult::passed();
        }

        return RuleResult::fail(sprintf('Document is %d bytes. The maximum should be %d bytes.', $bytes, $this->maxBytes));
    }
}

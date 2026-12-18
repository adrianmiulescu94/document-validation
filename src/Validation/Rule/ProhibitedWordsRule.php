<?php

declare(strict_types=1);

namespace DocumentValidation\Validation\Rule;

use DocumentValidation\Model\Document;
use InvalidArgumentException;
use Override;

final readonly class ProhibitedWordsRule implements ValidationRule
{
    /** @var string[] */
    private array $words;

    public function __construct(string ...$words)
    {
        foreach ($words as $word) {
            if ($word === '') {
                throw new InvalidArgumentException('Prohibited words must not be blank.');
            }
        }

        $this->words = array_unique($words);
    }

    #[Override]
    public function validate(Document $document): RuleResult
    {
        $prohibitedWordsFound = [];
        foreach ($this->words as $word) {
            if (preg_match('/\b' . preg_quote($word, '/') . '\b/i', $document->content)) {
                $prohibitedWordsFound[] = $word;
            }
        }

        if (empty($prohibitedWordsFound)) {
            return RuleResult::passed();
        }

        return RuleResult::fail(sprintf('Content contains the following prohibited words: %s', implode(', ', $prohibitedWordsFound)));
    }
}

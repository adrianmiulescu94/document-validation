<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Helpers;

use DocumentValidation\Model\Document;

trait DocumentTrait
{
    private function documentWithContent(string $content): Document
    {
        return new Document('doc-1', 'tn1', $content);
    }

    private function documentWithMetadata(array $metadata): Document
    {
        return new Document('doc-1', 'tn1', 'content', $metadata);
    }
}

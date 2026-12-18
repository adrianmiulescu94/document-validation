<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Model;

use DocumentValidation\Model\Document;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class DocumentTest extends TestCase
{
    #[DataProvider('blankIdentifiers')]
    public function testRejectsBlankIdentifiers(string $id, string $tenantId, string $expectedMessage): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessageIsOrContains($expectedMessage);

        new Document($id, $tenantId, 'content');
    }

    public static function blankIdentifiers(): iterable
    {
        yield 'empty id' => ['', 'tn1', 'Document id'];
        yield 'whitespace id' => ['  ', 'tn1', 'Document id'];
        yield 'empty tenant id' => ['doc-1', '', 'Tenant id'];
        yield 'whitespace tenant id' => ['doc-1', ' ', 'Tenant id'];
    }

    public function testAcceptsEmptyContentBecauseJudgingContentIsTheJobOfTheRules(): void
    {
        $document = new Document('doc-1', 'acme', '');

        self::assertSame('', $document->content);
        self::assertSame([], $document->metadata);
    }
}

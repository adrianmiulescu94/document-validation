<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation\Rule;

use DocumentValidation\Tests\Helpers\DocumentTrait;
use DocumentValidation\Validation\Rule\MaximumDocumentSizeRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class MaximumDocumentSizeRuleTest extends TestCase
{
    use DocumentTrait;

    #[DataProvider('contentWithinLimit')]
    public function testAcceptsContentUpToAndIncludingTheLimit(string $content): void
    {
        self::assertNull(
            new MaximumDocumentSizeRule(5)->validate($this->documentWithContent($content))->errorMessage
        );
    }

    public static function contentWithinLimit(): iterable
    {
        yield 'empty' => [''];
        yield 'below limit' => ['1234'];
        yield 'exactly at limit' => ['12345'];
    }

    public function testRejectsContentOverTheLimit(): void
    {
        $errorMessage = new MaximumDocumentSizeRule(5)
            ->validate($this->documentWithContent('123456'))
            ->errorMessage;

        self::assertSame('Document is 6 bytes. The maximum should be 5 bytes.', $errorMessage);
    }

    #[DataProvider('nonPositiveLimits')]
    public function testCannotBeConfiguredWithANonPositiveLimit(int $maxBytes): void
    {
        $this->expectException(InvalidArgumentException::class);

        new MaximumDocumentSizeRule($maxBytes);
    }

    public static function nonPositiveLimits(): iterable
    {
        yield 'zero' => [0];
        yield 'negative' => [-7];
    }
}

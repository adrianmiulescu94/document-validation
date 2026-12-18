<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation\Rule;

use DocumentValidation\Tests\Helpers\DocumentTrait;
use DocumentValidation\Validation\Rule\ProhibitedWordsRule;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ProhibitedWordsRuleTest extends TestCase
{
    use DocumentTrait;

    #[DataProvider('contentWithoutTheWord')]
    public function testAcceptsContentWithoutTheProhibitedWord(string $word, string $content): void
    {
        self::assertNull(new ProhibitedWordsRule($word)->validate($this->documentWithContent($content))->errorMessage);
    }

    public static function contentWithoutTheWord(): iterable
    {
        yield 'empty content' => ['secret', ''];
        yield 'only part of a longer word' => ['class', 'classified'];
    }

    public function testReportsEveryProhibitedWordFound(): void
    {
        $errorMessage = new ProhibitedWordsRule('draft', 'secret', 'test')
            ->validate($this->documentWithContent('Internal draft which contains a SECRET'))->errorMessage;

        self::assertSame('Content contains the following prohibited words: draft, secret', $errorMessage);
    }
}

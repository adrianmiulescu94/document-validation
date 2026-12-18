<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation\Rule;

use DocumentValidation\Validation\Rule\RuleResult;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RuleResultTest extends TestCase
{
    public function testAPassHasNoError(): void
    {
        $result = RuleResult::pass();

        self::assertTrue($result->passed);
        self::assertNull($result->errorMessage);
    }

    #[DataProvider('errorWithABlankMessage')]
    public function testRejectsABlankErrorMessage(string $error): void
    {
        $this->expectException(InvalidArgumentException::class);

        RuleResult::fail($error);
    }

    public static function errorWithABlankMessage(): iterable
    {
        yield 'whitespace' => ['   '];
        yield 'empty string' => [''];
    }
}

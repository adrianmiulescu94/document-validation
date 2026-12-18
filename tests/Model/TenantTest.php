<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Model;

use DocumentValidation\Model\Tenant;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class TenantTest extends TestCase
{
    #[DataProvider('blankIds')]
    public function testRejectsABlankId(string $id): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Tenant($id);
    }

    public static function blankIds(): iterable
    {
        yield 'empty' => [''];
        yield 'whitespace' => [' '];
    }

    public function testMayHaveNoValidationRules(): void
    {
        self::assertSame([], new Tenant('tn1')->validationRules);
    }
}

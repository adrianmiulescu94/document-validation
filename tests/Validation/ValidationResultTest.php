<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation;

use DocumentValidation\Validation\Rule\RuleResult;
use DocumentValidation\Validation\ValidationResult;
use PHPUnit\Framework\TestCase;

final class ValidationResultTest extends TestCase
{
    public function testIsValidWhenEveryRulePassed(): void
    {
        $result = new ValidationResult(RuleResult::pass(), RuleResult::pass());

        self::assertTrue($result->isValid);
        self::assertSame([], $result->errors);
    }

    public function testIsValidWhenNoRulesRan(): void
    {
        self::assertTrue(new ValidationResult()->isValid);
    }

    public function testIsInvalidAndListsTheErrorsOfEveryFailedRuleInOrder(): void
    {
        $result = new ValidationResult(
            RuleResult::pass(),
            RuleResult::fail('1st'),
            RuleResult::pass(),
            RuleResult::fail('2nd'),
            RuleResult::pass(),
            RuleResult::fail('3rd'),
        );

        self::assertFalse($result->isValid);
        self::assertSame(['1st', '2nd', '3rd'], $result->errors);
    }
}

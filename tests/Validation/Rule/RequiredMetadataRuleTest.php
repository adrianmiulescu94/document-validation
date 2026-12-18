<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation\Rule;

use DocumentValidation\Tests\Helpers\DocumentTrait;
use DocumentValidation\Validation\Rule\RequiredMetadataRule;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class RequiredMetadataRuleTest extends TestCase
{
    use DocumentTrait;

    #[DataProvider('metadataWithoutAnAuthor')]
    public function testRejectsFieldsWithoutAValue(array $metadata): void
    {
        $errorMessage = new RequiredMetadataRule('author')
            ->validate($this->documentWithMetadata($metadata))
            ->errorMessage;

        self::assertSame('The following metadata fields are missing: author', $errorMessage);
    }

    public static function metadataWithoutAnAuthor(): iterable
    {
        yield 'absent' => [['title' => 'Report']];
        yield 'null' => [['author' => null]];
        yield 'empty string' => [['author' => '']];
        yield 'whitespace' => [['author' => "  \n"]];
        yield 'empty list' => [['author' => []]];
    }

    #[DataProvider('presentValues')]
    public function testAcceptsFalsyValuesThatStillCarryInformation(mixed $value): void
    {
        $errorMessage = new RequiredMetadataRule('field')
            ->validate($this->documentWithMetadata(['field' => $value]))
            ->errorMessage;

        self::assertNull($errorMessage);
    }

    public static function presentValues(): iterable
    {
        yield 'text' => ['Adrian'];
        yield 'zero' => [0];
        yield 'zero as string' => ['0'];
        yield 'false' => [false];
    }

    public function testReportsEveryMissingField(): void
    {
        $errorMessage = new RequiredMetadataRule('author', 'title', 'type')
            ->validate($this->documentWithMetadata(['title' => 'Report']))->errorMessage;

        self::assertSame('The following metadata fields are missing: author, type', $errorMessage);
    }

    public function testCannotBeConfiguredWithABlankField(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new RequiredMetadataRule('author', ' ');
    }
}

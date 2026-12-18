<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Validation;

use DocumentValidation\Model\Document;
use DocumentValidation\Model\Tenant;
use DocumentValidation\Repository\InMemoryTenantRepository;
use DocumentValidation\Validation\DocumentValidator;
use DocumentValidation\Validation\Rule\MaximumDocumentSizeRule;
use DocumentValidation\Validation\Rule\ProhibitedWordsRule;
use DocumentValidation\Validation\Rule\RequiredMetadataRule;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;

final class DocumentValidatorTest extends TestCase
{
    private InMemoryTenantRepository|MockObject $tenantRepository;
    private DocumentValidator $validator;

    protected function setUp(): void
    {
        $this->tenantRepository = $this->createMock(InMemoryTenantRepository::class);
        $this->validator = new DocumentValidator($this->tenantRepository);
    }

    public function testValidateSuccessfully(): void
    {
        $this->tenantRepository
            ->expects($this->once())
            ->method('findById')
            ->with('tn1')
            ->willReturn(
                new Tenant(
                    'tn1',
                    new MaximumDocumentSizeRule(128),
                    new RequiredMetadataRule('author'),
                )
            );

        $result = $this->validator->validate(
            new Document('doc-1', 'tn1', 'Hello', ['author' => 'Adrian'])
        );

        self::assertTrue($result->isValid);
        self::assertSame([], $result->errors);
    }

    public function testValidateFails(): void
    {
        $this->tenantRepository
            ->expects($this->once())
            ->method('findById')
            ->with('tn1')
            ->willReturn(
                new Tenant(
                    'tn1',
                    new MaximumDocumentSizeRule(4),
                    new RequiredMetadataRule('type'),
                    new ProhibitedWordsRule('hello'),
                )
            );

        $result = $this->validator->validate(
            new Document('doc-1', 'tn1', 'Hello', ['author' => 'Adrian'])
        );

        self::assertfalse($result->isValid);
        self::assertSame([
            'Document is 5 bytes. The maximum should be 4 bytes.',
            'The following metadata fields are missing: type',
            'Content contains the following prohibited words: hello',
        ], $result->errors);
    }
}

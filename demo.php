<?php

declare(strict_types=1);

use DocumentValidation\Exception\TenantDoesNotExistException;
use DocumentValidation\Model\Document;
use DocumentValidation\Model\Tenant;
use DocumentValidation\Repository\InMemoryTenantRepository;
use DocumentValidation\Validation\Rule\MaximumDocumentSizeRule;
use DocumentValidation\Validation\Rule\ProhibitedWordsRule;
use DocumentValidation\Validation\Rule\RequiredMetadataRule;
use DocumentValidation\Validation\DocumentValidator;

require_once __DIR__ . '/vendor/autoload.php';

$tenantRepository = new InMemoryTenantRepository();

$tenantRepository->add(new Tenant(
    'tn1',
    new MaximumDocumentSizeRule(10),
    new RequiredMetadataRule('author'),
));

$tenantRepository->add(new Tenant(
    'tn2',
    new RequiredMetadataRule('type'),
));

$tenantRepository->add(new Tenant(
    'tn3',
    new MaximumDocumentSizeRule(1000),
    new ProhibitedWordsRule('Contract', 'Signed', 'ADDENDUM'),
    new RequiredMetadataRule('type'),
));

$validator = new DocumentValidator($tenantRepository);

$documents = [
    new Document('doc1', 'tn1', 'Signed agreement.', ['author' => 'Adrian', 'type' => 'contract']),
    new Document('doc2', 'tn1', 'Test.', ['author' => 'Adrian']),
    new Document('doc3', 'tn2', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', ['type' => 'dummy']),
    new Document('doc4', 'tn3', 'Addendum to the contract no z signed on xx.xx.yyyy.', ['type' => 'contract']),
    new Document('doc5', 'tn1', 'Lorem ipsum dolor.'),
];

echo "Rules per tenant\n";
foreach ($tenantRepository->findAll() as $tenant) {
    $ruleNames = array_map(
        static fn (object $rule): string => new ReflectionClass($rule)->getShortName(),
        $tenant->validationRules,
    );
    printf("  %s: %s\n", $tenant->id, implode(', ', $ruleNames));
}

echo "\nValidation\n";
foreach ($documents as $document) {
    printf("  %s (%s): ", $document->id, $document->tenantId);

    try {
        $result = $validator->validate($document);
    } catch (TenantDoesNotExistException $e) {
        printf("NOT VALIDATED DUE TO MISSING TENANT - %s\n", $e->getMessage());
        continue;
    } catch (Throwable $e) {
        printf("NOT VALIDATED DUE TO GENERAL ERROR - %s\n", $e->getMessage());
        exit(1);
    }

    echo $result->isValid ? "VALID\n" : "INVALID\n";
    foreach ($result->errors as $error) {
        printf("    - %s\n", $error);
    }
}

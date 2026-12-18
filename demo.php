<?php

declare(strict_types=1);

use DocumentValidation\Exception\TenantDoesNotExistException;
use DocumentValidation\Model\Document;
use DocumentValidation\Model\Tenant;
use DocumentValidation\Repository\InMemoryTenantRepository;
use DocumentValidation\Validation\Rule\MaximumDocumentSizeRule;
use DocumentValidation\Validation\DocumentValidator;

require_once __DIR__ . '/vendor/autoload.php';

$tenantRepository = new InMemoryTenantRepository();

$tenantRepository->add(new Tenant(
    id: 'tn1',
    name: 'Test Tenant 1',
    validationRules: new MaximumDocumentSizeRule(5),
));

$tenantRepository->add(new Tenant(
    id: 'tn2',
    name: 'Test Tenant 2',
    validationRules: new MaximumDocumentSizeRule(1000),
));

$validator = new DocumentValidator($tenantRepository);

$documents = [
    new Document('doc1', 'tn1', 'Signed agreement.', ['author' => 'Adrian', 'type' => 'contract']),
    new Document('doc2', 'tn1', 'Addendum to signed agreement.'),
    new Document('doc3', 'tn2', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', ['type' => 'dummy']),
];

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

# document-validation

Validates documents against rules that each tenant configures. Requires PHP 8.4+ and Composer.

```bash
composer install
composer test   # unit tests
composer demo   # integration script (demo.php)
```

## Design

`DocumentValidator` is the engine. It reads the document's tenant ID, loads that `Tenant` from a
`TenantRepository`, applies the tenant's rules one by one and builds one `ValidationResult` from their
`RuleResult`s.

Every check implements `ValidationRule`: it takes a `Document` and returns a `RuleResult`, an
immutable value object that either passes or fails with an error message. A new check is a new `ValidationRule`
class and new storage is a new `TenantRepository`; neither changes the validator, the entities or the existing
rules. The same contract leaves room for rules that combine other rules, such as "logical or" (for example requiring a metadata or another), which would be
ordinary `ValidationRule` classes.

`Document` and `Tenant` are immutable models/entities in their own namespace and know nothing about storage or the
validator. A tenant owns its rules, so `Tenant` refers to the `ValidationRule` interface. The validator depends on the `TenantRepository` interface, not on a storage mechanism.

Problems with a document are expected, so they are returned as errors, all of them at once. Problems with the
setup are faults, so they throw.

## Demo

`composer demo`

```
Rules per tenant
  tn1: MaximumDocumentSizeRule, RequiredMetadataRule
  tn2: RequiredMetadataRule
  tn3: MaximumDocumentSizeRule, ProhibitedWordsRule, RequiredMetadataRule

Validation
  doc1 (tn1): INVALID
    - Document is 17 bytes. The maximum should be 10 bytes.
  doc2 (tn1): VALID
  doc3 (tn2): VALID
  doc4 (tn3): INVALID
    - Content contains the following prohibited words: Contract, Signed, ADDENDUM
  doc5 (tn1): INVALID
    - Document is 18 bytes. The maximum should be 10 bytes.
    - The following metadata fields are missing: author

```

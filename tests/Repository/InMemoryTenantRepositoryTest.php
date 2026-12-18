<?php

declare(strict_types=1);

namespace DocumentValidation\Tests\Repository;

use DocumentValidation\Model\Tenant;
use DocumentValidation\Repository\InMemoryTenantRepository;
use DocumentValidation\Exception\TenantDoesNotExistException;
use LogicException;
use PHPUnit\Framework\TestCase;

final class InMemoryTenantRepositoryTest extends TestCase
{
    public function testReturnsTheTenantWithTheRequestedId(): void
    {
        $tn1 = new Tenant('tn1');
        $tn2 = new Tenant('tn2');
        $tenants = new InMemoryTenantRepository();
        $tenants->add($tn1);
        $tenants->add($tn2);

        self::assertSame($tn1, $tenants->findById('tn1'));
        self::assertSame($tn2, $tenants->findById('tn2'));
    }

    public function testReturnsAllTenants(): void
    {
        $tn1 = new Tenant('tn1');
        $tn2 = new Tenant('tn2');
        $tenants = new InMemoryTenantRepository();
        $tenants->add($tn1);
        $tenants->add($tn2);

        $foundTenants = $tenants->findAll();

        self::assertCount(2, $foundTenants);
    }

    public function testThrowsForAnUnknownTenant(): void
    {
        $tenants = new InMemoryTenantRepository();
        $tenants->add(new Tenant('test'));

        $this->expectException(TenantDoesNotExistException::class);
        $this->expectExceptionMessageIsOrContains('does not exist');

        $tenants->findById('tn1');
    }

    public function testRefusesToSilentlyReplaceATenant(): void
    {
        $tenants = new InMemoryTenantRepository();
        $tenants->add(new Tenant('tn1'));

        $this->expectException(LogicException::class);

        $tenants->add(new Tenant('tn1'));
    }
}

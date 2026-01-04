<?php

declare(strict_types=1);

namespace Tests\Unit\Services;

use App\Scopes\TenantContext;
use PHPUnit\Framework\TestCase;

class TenantContextTest extends TestCase
{
    public function test_sets_and_gets_tenant_id(): void
    {
        $context = new TenantContext;
        $context->setCurrentTenantId('tenant-123');

        $this->assertEquals('tenant-123', $context->getCurrentTenantId());
        $this->assertTrue($context->hasTenant());
    }

    public function test_clears_tenant_context(): void
    {
        $context = new TenantContext;
        $context->setCurrentTenantId('tenant-123');
        $context->clear();

        $this->assertNull($context->getCurrentTenantId());
        $this->assertFalse($context->hasTenant());
    }

    public function test_run_as_executes_in_tenant_context(): void
    {
        $context = new TenantContext;
        $context->setCurrentTenantId('original-tenant');

        $result = $context->runAs('temporary-tenant', function () use ($context) {
            return $context->getCurrentTenantId();
        });

        $this->assertEquals('temporary-tenant', $result);
        $this->assertEquals('original-tenant', $context->getCurrentTenantId());
    }

    public function test_run_without_tenant_clears_context_temporarily(): void
    {
        $context = new TenantContext;
        $context->setCurrentTenantId('tenant-123');

        $result = $context->runWithoutTenant(function () use ($context) {
            return $context->getCurrentTenantId();
        });

        $this->assertNull($result);
        $this->assertEquals('tenant-123', $context->getCurrentTenantId());
    }

    public function test_run_as_restores_context_on_exception(): void
    {
        $context = new TenantContext;
        $context->setCurrentTenantId('original-tenant');

        try {
            $context->runAs('temporary-tenant', function () {
                throw new \RuntimeException('Test exception');
            });
        } catch (\RuntimeException) {
            // Expected
        }

        $this->assertEquals('original-tenant', $context->getCurrentTenantId());
    }
}

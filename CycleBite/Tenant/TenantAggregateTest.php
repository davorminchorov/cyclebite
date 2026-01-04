<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use PHPUnit\Framework\TestCase;

class TenantAggregateTest extends TestCase
{
    public function test_can_register_a_new_tenant(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
            timezone: 'America/New_York',
            locale: 'en',
        );

        $events = $tenant->releaseEvents();

        $this->assertCount(1, $events);
        $this->assertInstanceOf(TenantRegistered::class, $events[0]->payload());

        $event = $events[0]->payload();
        $this->assertEquals('Test Company', $event->name);
        $this->assertEquals('America/New_York', $event->timezone);
        $this->assertEquals('en', $event->locale);
    }

    public function test_cannot_configure_settings_on_archived_tenant(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
        );

        // Archive the tenant
        $tenant->archive('No longer needed');

        // Try to configure settings - should throw
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot perform action on archived tenant.');

        $tenant->configureSettings(timezone: 'UTC');
    }

    public function test_cannot_archive_already_archived_tenant(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
        );

        $tenant->archive('First archive');

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot perform action on archived tenant.');

        $tenant->archive('Second archive');
    }

    public function test_can_reactivate_archived_tenant(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
        );

        $tenant->archive('Temporary archive');
        $tenant->reactivate();

        $events = $tenant->releaseEvents();

        // Should have: TenantRegistered, TenantArchived, TenantReactivated
        $this->assertCount(3, $events);
        $this->assertInstanceOf(TenantReactivated::class, $events[2]->payload());
    }

    public function test_cannot_reactivate_non_archived_tenant(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Tenant is not archived.');

        $tenant->reactivate();
    }

    public function test_can_configure_meal_periods(): void
    {
        $tenantId = $this->createMock(TenantId::class);
        $tenantId->method('toString')->willReturn('123456789');

        $tenant = TenantAggregate::register(
            tenantId: $tenantId,
            name: 'Test Company',
        );

        $mealPeriods = [
            ['name' => 'Breakfast', 'sort_order' => 0],
            ['name' => 'Lunch', 'sort_order' => 1],
            ['name' => 'Dinner', 'sort_order' => 2],
        ];

        $tenant->configureMealPeriods($mealPeriods);

        $events = $tenant->releaseEvents();

        $this->assertCount(2, $events);
        $this->assertInstanceOf(MealPeriodsConfigured::class, $events[1]->payload());

        $event = $events[1]->payload();
        $this->assertEquals($mealPeriods, $event->mealPeriods);
    }
}

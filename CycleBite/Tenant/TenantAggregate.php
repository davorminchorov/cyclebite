<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Tenant aggregate root.
 *
 * Manages tenant lifecycle and configuration through event sourcing.
 */
class TenantAggregate extends AggregateRoot
{
    private string $name = '';
    private string $timezone = 'UTC';
    private string $locale = 'en';

    /** @var array<string, mixed> */
    private array $settings = [];

    /** @var array<int, array{name: string, sort_order: int}> */
    private array $mealPeriods = [];

    private bool $isArchived = false;
    private bool $onboardingCompleted = false;

    /**
     * Register a new tenant.
     */
    public static function register(
        TenantId $tenantId,
        string $name,
        string $timezone = 'UTC',
        string $locale = 'en',
    ): self {
        $tenant = new self($tenantId);

        $tenant->recordThat(new TenantRegistered(
            tenantId: $tenantId->toString(),
            name: $name,
            timezone: $timezone,
            locale: $locale,
            registeredAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $tenant;
    }

    /**
     * Configure tenant settings.
     *
     * @param array<string, mixed> $settings
     */
    public function configureSettings(
        ?string $timezone = null,
        ?string $locale = null,
        array $settings = [],
    ): void {
        $this->assertNotArchived();

        $this->recordThat(new TenantSettingsConfigured(
            tenantId: $this->aggregateRootId()->toString(),
            timezone: $timezone,
            locale: $locale,
            settings: $settings,
            configuredAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Configure meal periods for the tenant.
     *
     * @param array<int, array{name: string, sort_order: int}> $mealPeriods
     */
    public function configureMealPeriods(array $mealPeriods): void
    {
        $this->assertNotArchived();

        $this->recordThat(new MealPeriodsConfigured(
            tenantId: $this->aggregateRootId()->toString(),
            mealPeriods: $mealPeriods,
            configuredAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Archive the tenant.
     */
    public function archive(?string $reason = null): void
    {
        $this->assertNotArchived();

        $this->recordThat(new TenantArchived(
            tenantId: $this->aggregateRootId()->toString(),
            reason: $reason,
            archivedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reactivate an archived tenant.
     */
    public function reactivate(): void
    {
        $this->assertIsArchived();

        $this->recordThat(new TenantReactivated(
            tenantId: $this->aggregateRootId()->toString(),
            reactivatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Complete the onboarding process for this tenant.
     */
    public function completeOnboarding(string $completedBy): void
    {
        $this->assertNotArchived();
        $this->assertOnboardingNotCompleted();

        $this->recordThat(new OnboardingCompleted(
            tenantId: $this->aggregateRootId()->toString(),
            completedBy: $completedBy,
            completedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Check if onboarding has been completed.
     */
    public function isOnboardingCompleted(): bool
    {
        return $this->onboardingCompleted;
    }

    /**
     * Apply TenantRegistered event.
     */
    protected function applyTenantRegistered(TenantRegistered $event): void
    {
        $this->name = $event->name;
        $this->timezone = $event->timezone;
        $this->locale = $event->locale;
    }

    /**
     * Apply TenantSettingsConfigured event.
     */
    protected function applyTenantSettingsConfigured(TenantSettingsConfigured $event): void
    {
        if ($event->timezone !== null) {
            $this->timezone = $event->timezone;
        }

        if ($event->locale !== null) {
            $this->locale = $event->locale;
        }

        $this->settings = array_merge($this->settings, $event->settings);
    }

    /**
     * Apply MealPeriodsConfigured event.
     */
    protected function applyMealPeriodsConfigured(MealPeriodsConfigured $event): void
    {
        $this->mealPeriods = $event->mealPeriods;
    }

    /**
     * Apply TenantArchived event.
     */
    protected function applyTenantArchived(TenantArchived $event): void
    {
        $this->isArchived = true;
    }

    /**
     * Apply TenantReactivated event.
     */
    protected function applyTenantReactivated(TenantReactivated $event): void
    {
        $this->isArchived = false;
    }

    /**
     * Apply OnboardingCompleted event.
     */
    protected function applyOnboardingCompleted(OnboardingCompleted $event): void
    {
        $this->onboardingCompleted = true;
    }

    /**
     * Assert that the tenant is not archived.
     *
     * @throws \DomainException
     */
    private function assertNotArchived(): void
    {
        if ($this->isArchived) {
            throw new \DomainException('Cannot perform action on archived tenant.');
        }
    }

    /**
     * Assert that the tenant is archived.
     *
     * @throws \DomainException
     */
    private function assertIsArchived(): void
    {
        if (! $this->isArchived) {
            throw new \DomainException('Tenant is not archived.');
        }
    }

    /**
     * Assert that onboarding has not been completed.
     *
     * @throws \DomainException
     */
    private function assertOnboardingNotCompleted(): void
    {
        if ($this->onboardingCompleted) {
            throw new \DomainException('Onboarding has already been completed.');
        }
    }
}

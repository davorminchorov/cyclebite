<?php

declare(strict_types=1);

namespace CycleBite\Tenant;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Tenant read model from events.
 */
class TenantProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'tenant_projector';
    }

    /**
     * Reset the projector by truncating the tenants table.
     */
    public function reset(): void
    {
        DB::table('tenants')->truncate();
    }

    /**
     * Apply TenantRegistered event - create the tenant record.
     */
    protected function applyTenantRegistered(TenantRegistered $event, Message $message): void
    {
        Tenant::create([
            'id' => $event->tenantId,
            'name' => $event->name,
            'timezone' => $event->timezone,
            'locale' => $event->locale,
            'settings' => [],
            'billing_status' => BillingStatus::Trial->value,
            'created_at' => CarbonImmutable::parse($event->registeredAt),
            'updated_at' => CarbonImmutable::parse($event->registeredAt),
        ]);
    }

    /**
     * Apply TenantSettingsConfigured event - update tenant settings.
     */
    protected function applyTenantSettingsConfigured(TenantSettingsConfigured $event, Message $message): void
    {
        $tenant = Tenant::find($event->tenantId);

        if ($tenant === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->configuredAt),
        ];

        if ($event->timezone !== null) {
            $updates['timezone'] = $event->timezone;
        }

        if ($event->locale !== null) {
            $updates['locale'] = $event->locale;
        }

        if (! empty($event->settings)) {
            $currentSettings = $tenant->settings ?? [];
            $updates['settings'] = array_merge($currentSettings, $event->settings);
        }

        $tenant->update($updates);
    }

    /**
     * Apply MealPeriodsConfigured event - store meal periods in settings.
     */
    protected function applyMealPeriodsConfigured(MealPeriodsConfigured $event, Message $message): void
    {
        $tenant = Tenant::find($event->tenantId);

        if ($tenant === null) {
            return;
        }

        $currentSettings = $tenant->settings ?? [];
        $currentSettings['meal_periods'] = $event->mealPeriods;

        $tenant->update([
            'settings' => $currentSettings,
            'updated_at' => CarbonImmutable::parse($event->configuredAt),
        ]);
    }

    /**
     * Apply TenantArchived event - soft delete the tenant.
     */
    protected function applyTenantArchived(TenantArchived $event, Message $message): void
    {
        $tenant = Tenant::find($event->tenantId);

        if ($tenant === null) {
            return;
        }

        $tenant->update([
            'deleted_at' => CarbonImmutable::parse($event->archivedAt),
        ]);
    }

    /**
     * Apply TenantReactivated event - restore the tenant.
     */
    protected function applyTenantReactivated(TenantReactivated $event, Message $message): void
    {
        $tenant = Tenant::withTrashed()->find($event->tenantId);

        if ($tenant === null) {
            return;
        }

        $tenant->restore();
        $tenant->update([
            'updated_at' => CarbonImmutable::parse($event->reactivatedAt),
        ]);
    }

    /**
     * Apply OnboardingCompleted event - mark tenant onboarding as complete.
     */
    protected function applyOnboardingCompleted(OnboardingCompleted $event, Message $message): void
    {
        $tenant = Tenant::find($event->tenantId);

        if ($tenant === null) {
            return;
        }

        $tenant->update([
            'onboarding_completed_at' => CarbonImmutable::parse($event->completedAt),
            'updated_at' => CarbonImmutable::parse($event->completedAt),
        ]);
    }
}

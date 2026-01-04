<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantSettings;

use App\Http\Resources\JsonApiResource;
use Illuminate\Http\Request;

/**
 * JSON:API resource for tenant settings.
 */
class TenantSettingsResource extends JsonApiResource
{
    /**
     * The resource type.
     */
    protected function resourceType(): string
    {
        return 'tenant-settings';
    }

    /**
     * Get the resource attributes.
     *
     * @return array<string, mixed>
     */
    protected function resourceAttributes(Request $request): array
    {
        return [
            'name' => $this->resource->name,
            'timezone' => $this->resource->timezone,
            'locale' => $this->resource->locale,
            'billing_status' => $this->resource->billing_status,
            'settings' => $this->resource->settings ?? [],
            'meal_periods' => $this->resource->getSetting('meal_periods', []),
            'order_window' => $this->resource->getOrderWindowRules(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}

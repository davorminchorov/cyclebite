<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantDashboard;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for tenant dashboard.
 */
class TenantDashboardResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $tenant = $this->resource['tenant'];

        return [
            'data' => [
                'type' => 'tenant-dashboard',
                'id' => (string) $tenant->id,
                'attributes' => [
                    'name' => $tenant->name,
                    'timezone' => $tenant->timezone,
                    'locale' => $tenant->locale,
                    'billing_status' => $tenant->billing_status,
                    'is_active' => $tenant->isActive(),
                ],
                'meta' => [
                    'stats' => $this->resource['stats'],
                ],
            ],
        ];
    }

    /**
     * Customize the response for the resource.
     */
    public function withResponse(Request $request, \Illuminate\Http\JsonResponse $response): void
    {
        $response->header('Content-Type', 'application/vnd.api+json');
    }
}

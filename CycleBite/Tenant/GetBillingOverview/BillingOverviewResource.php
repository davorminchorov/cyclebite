<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetBillingOverview;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for tenant billing overview.
 */
class BillingOverviewResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => [
                'type' => 'billing-overview',
                'id' => (string) $this->resource['tenant_id'],
                'attributes' => [
                    'billing_status' => $this->resource['billing_status'],
                    'can_operate' => $this->resource['can_operate'],
                    'needs_attention' => $this->resource['needs_attention'],
                ],
                'meta' => [
                    'usage' => $this->resource['usage'],
                    'invoices' => $this->resource['invoices'],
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

<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetApprovalQueue;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for approval queue item.
 */
class ApprovalQueueResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'approval-queue-items';
    }

    /**
     * Get the resource ID.
     */
    public function id(): string
    {
        return $this->resource->id;
    }

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function attributes(): array
    {
        return [
            'name' => $this->resource->name,
            'description' => $this->resource->description,
            'cycle_length_days' => $this->resource->cycle_length_days,
            'submitted_at' => $this->resource->updated_at?->toIso8601String(),
            'created_by' => $this->resource->created_by,
        ];
    }

    /**
     * Get the relationships for the resource.
     *
     * @return array<string, mixed>
     */
    public function relationships(): array
    {
        return [
            'cycle_menu' => [
                'data' => [
                    'type' => 'cycle-menus',
                    'id' => $this->resource->id,
                ],
            ],
        ];
    }
}

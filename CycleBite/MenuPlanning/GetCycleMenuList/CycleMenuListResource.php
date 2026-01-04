<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuList;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for cycle menu list item.
 */
class CycleMenuListResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'cycle-menus';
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
            'status' => $this->resource->status->value,
            'cycle_length_days' => $this->resource->cycle_length_days,
            'start_date' => $this->resource->start_date?->toDateString(),
            'created_at' => $this->resource->created_at?->toIso8601String(),
        ];
    }
}

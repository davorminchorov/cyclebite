<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDietaryProfile;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for customer dietary profile.
 */
class DietaryProfileResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'dietary-profiles';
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
            'customer_name' => $this->resource->name,
            'allergens' => $this->resource->allergens ?? [],
            'dietary_patterns' => $this->resource->dietary_patterns ?? [],
            'special_instructions' => $this->resource->special_instructions,
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}

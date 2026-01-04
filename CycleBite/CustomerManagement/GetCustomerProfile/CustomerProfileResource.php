<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerProfile;

use App\Http\Resources\JsonApiResource;

/**
 * JSON:API resource for full customer profile.
 */
class CustomerProfileResource extends JsonApiResource
{
    /**
     * Get the resource type.
     */
    public function type(): string
    {
        return 'customers';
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
            'email' => $this->resource->email,
            'phone' => $this->resource->phone,
            'address' => $this->resource->address,
            'notes' => $this->resource->notes,
            'tags' => $this->resource->tags ?? [],
            'allergens' => $this->resource->allergens ?? [],
            'dietary_patterns' => $this->resource->dietary_patterns ?? [],
            'special_instructions' => $this->resource->special_instructions,
            'cycle_menu_id' => $this->resource->cycle_menu_id,
            'created_at' => $this->resource->created_at?->toIso8601String(),
            'updated_at' => $this->resource->updated_at?->toIso8601String(),
        ];
    }
}

<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalProfile;

use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * JSON:API resource for customer portal profile.
 *
 * @mixin Customer
 */
class PortalProfileResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'type' => 'customers',
            'id' => $this->id,
            'attributes' => [
                'name' => $this->name,
                'email' => $this->email,
                'phone' => $this->phone,
                'address' => $this->address,
                'allergens' => $this->allergens ?? [],
                'dietary_patterns' => $this->dietary_patterns ?? [],
                'special_instructions' => $this->special_instructions,
                'cycle_menu_id' => $this->cycle_menu_id,
                'created_at' => $this->created_at?->toIso8601String(),
            ],
        ];
    }
}

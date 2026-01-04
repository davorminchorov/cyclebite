<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateDietaryProfile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for updating customer dietary profile through the portal.
 */
class UpdateDietaryProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<string>>
     */
    public function rules(): array
    {
        return [
            'allergens' => ['sometimes', 'array'],
            'allergens.*' => ['string', 'max:100'],
            'dietary_patterns' => ['sometimes', 'array'],
            'dietary_patterns.*' => ['string', 'max:100'],
            'special_instructions' => ['sometimes', 'nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Get custom error messages for validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'allergens.array' => 'Allergens must be a list.',
            'allergens.*.max' => 'Each allergen must not exceed 100 characters.',
            'dietary_patterns.array' => 'Dietary patterns must be a list.',
            'dietary_patterns.*.max' => 'Each dietary pattern must not exceed 100 characters.',
            'special_instructions.max' => 'Special instructions must not exceed 1000 characters.',
        ];
    }
}

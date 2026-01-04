<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SetDietaryProfile;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for setting a customer's dietary profile.
 */
class SetDietaryProfileRequest extends FormRequest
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
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'allergens' => ['nullable', 'array'],
            'allergens.*' => ['string', 'max:50'],
            'dietary_patterns' => ['nullable', 'array'],
            'dietary_patterns.*' => ['string', 'max:50'],
            'special_instructions' => ['nullable', 'string', 'max:2000'],
        ];
    }
}

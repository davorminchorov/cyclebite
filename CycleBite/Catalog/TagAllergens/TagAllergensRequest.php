<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagAllergens;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for tagging allergens.
 */
final class TagAllergensRequest extends FormRequest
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
            'allergens' => ['required', 'array'],
            'allergens.*' => ['string', 'max:50'],
        ];
    }

    /**
     * Get custom error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'allergens.required' => 'Allergens list is required.',
            'allergens.array' => 'Allergens must be an array.',
            'allergens.*.max' => 'Allergen names cannot exceed 50 characters.',
        ];
    }
}

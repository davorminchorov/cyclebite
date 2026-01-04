<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagDietaryPatterns;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for tagging dietary patterns.
 */
final class TagDietaryPatternsRequest extends FormRequest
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
            'dietary_patterns' => ['required', 'array'],
            'dietary_patterns.*' => ['string', 'max:50'],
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
            'dietary_patterns.required' => 'Dietary patterns list is required.',
            'dietary_patterns.array' => 'Dietary patterns must be an array.',
            'dietary_patterns.*.max' => 'Dietary pattern names cannot exceed 50 characters.',
        ];
    }
}

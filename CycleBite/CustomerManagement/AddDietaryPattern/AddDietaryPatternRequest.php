<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddDietaryPattern;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for adding a dietary pattern.
 */
class AddDietaryPatternRequest extends FormRequest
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
            'dietary_pattern' => ['required', 'string', 'max:50'],
        ];
    }
}

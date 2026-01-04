<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AddMenuDay;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for adding a menu day.
 */
final class AddMenuDayRequest extends FormRequest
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
            'day_number' => ['required', 'integer', 'min:1', 'max:42'],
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
            'day_number.required' => 'Day number is required.',
            'day_number.integer' => 'Day number must be a whole number.',
            'day_number.min' => 'Day number must be at least 1.',
            'day_number.max' => 'Day number cannot exceed 42.',
        ];
    }
}

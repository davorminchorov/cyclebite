<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ConfigureMealPeriods;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for configuring meal periods.
 */
final class ConfigureMealPeriodsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Requires tenant admin or owner permissions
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
            'meal_periods' => ['required', 'array', 'min:1', 'max:10'],
            'meal_periods.*.name' => ['required', 'string', 'min:1', 'max:100'],
            'meal_periods.*.sort_order' => ['required', 'integer', 'min:0'],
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
            'meal_periods.required' => 'At least one meal period is required.',
            'meal_periods.min' => 'At least one meal period is required.',
            'meal_periods.max' => 'Cannot have more than 10 meal periods.',
            'meal_periods.*.name.required' => 'Each meal period must have a name.',
            'meal_periods.*.sort_order.required' => 'Each meal period must have a sort order.',
        ];
    }
}

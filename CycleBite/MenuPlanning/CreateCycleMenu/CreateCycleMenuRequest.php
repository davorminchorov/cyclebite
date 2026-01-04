<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\CreateCycleMenu;

use CycleBite\MenuPlanning\PauseBehavior;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Form request for cycle menu creation.
 */
final class CreateCycleMenuRequest extends FormRequest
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
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:1', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'cycle_length_days' => ['sometimes', 'integer', 'min:1', 'max:42'],
            'pause_behavior' => [
                'sometimes',
                'string',
                Rule::in(array_column(PauseBehavior::cases(), 'value')),
            ],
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
            'name.required' => 'Menu name is required.',
            'name.min' => 'Menu name cannot be empty.',
            'name.max' => 'Menu name cannot exceed 255 characters.',
            'description.max' => 'Description cannot exceed 2000 characters.',
            'cycle_length_days.integer' => 'Cycle length must be a whole number.',
            'cycle_length_days.min' => 'Cycle length must be at least 1 day.',
            'cycle_length_days.max' => 'Cycle length cannot exceed 42 days.',
            'pause_behavior.in' => 'Invalid pause behavior. Must be: skip, reset, or hold.',
        ];
    }
}

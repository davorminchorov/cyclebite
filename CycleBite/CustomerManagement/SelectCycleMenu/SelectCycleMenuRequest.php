<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SelectCycleMenu;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for selecting a cycle menu.
 */
class SelectCycleMenuRequest extends FormRequest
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
            'cycle_menu_id' => ['required', 'string'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'cycle_menu_id.required' => 'A cycle menu must be selected.',
        ];
    }
}

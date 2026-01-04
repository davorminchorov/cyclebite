<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\UpdateCycleMenu;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for cycle menu update.
 */
final class UpdateCycleMenuRequest extends FormRequest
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
            'name' => ['sometimes', 'string', 'min:1', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}

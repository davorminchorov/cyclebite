<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PauseMenu;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for pausing a menu.
 */
final class PauseMenuRequest extends FormRequest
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
            'reason' => ['sometimes', 'nullable', 'string', 'max:2000'],
        ];
    }
}

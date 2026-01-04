<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PublishMenu;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for publishing a menu.
 */
final class PublishMenuRequest extends FormRequest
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
            'start_date' => ['sometimes', 'nullable', 'date', 'after_or_equal:today'],
        ];
    }
}

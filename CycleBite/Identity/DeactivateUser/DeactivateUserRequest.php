<?php

declare(strict_types=1);

namespace CycleBite\Identity\DeactivateUser;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Request validation for deactivating a user.
 */
class DeactivateUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization checked via policy
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'reason' => [
                'nullable',
                'string',
                'max:500',
            ],
        ];
    }
}

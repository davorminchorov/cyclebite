<?php

declare(strict_types=1);

namespace CycleBite\Identity\InviteStaffMember;

use CycleBite\Identity\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Request validation for inviting a staff member.
 */
class InviteStaffMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Authorization checked via middleware/policy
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
            'email' => [
                'required',
                'email:rfc',
                'max:255',
            ],
            'name' => [
                'required',
                'string',
                'min:2',
                'max:255',
            ],
            'role' => [
                'required',
                'string',
                Rule::enum(UserRole::class),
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
            'email.required' => 'An email address is required.',
            'email.email' => 'Please provide a valid email address.',
            'name.required' => 'A name is required.',
            'name.min' => 'Name must be at least 2 characters.',
            'role.required' => 'A role is required.',
            'role.enum' => 'Invalid role selected.',
        ];
    }
}

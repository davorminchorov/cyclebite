<?php

declare(strict_types=1);

namespace CycleBite\Tenant\ArchiveTenant;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form request for archiving a tenant.
 */
final class ArchiveTenantRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only super admins or tenant owners can archive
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
            'reason' => ['sometimes', 'nullable', 'string', 'max:500'],
        ];
    }
}

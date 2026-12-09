<?php

namespace App\Http\Requests\Dashboard;

use App\Models\TenantStaff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'role' => ['required', 'string', Rule::in([TenantStaff::ROLE_MANAGER, TenantStaff::ROLE_MODERATOR])],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in(array_keys(TenantStaff::AVAILABLE_PERMISSIONS))],
        ];
    }
}

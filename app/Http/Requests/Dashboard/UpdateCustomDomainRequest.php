<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomDomainRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app()->bound('current_tenant') && $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Tenant|null $tenant */
        $tenant = app()->bound('current_tenant') ? app('current_tenant') : null;

        return [
            'custom_domain' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tenants', 'custom_domain')->ignore($tenant?->id),
            ],
        ];
    }
}

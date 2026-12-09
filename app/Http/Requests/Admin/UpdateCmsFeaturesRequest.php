<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsFeaturesRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_super_admin;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'steps' => ['required', 'array', 'min:1', 'max:6'],
            'steps.*.icon' => ['nullable', 'string', 'max:80'],
            'steps.*.title' => ['required', 'string', 'max:200'],
            'steps.*.desc' => ['required', 'string', 'max:500'],
            'features' => ['required', 'array', 'min:1', 'max:12'],
            'features.*.icon' => ['nullable', 'string', 'max:80'],
            'features.*.title' => ['required', 'string', 'max:200'],
            'features.*.desc' => ['required', 'string', 'max:500'],
        ];
    }
}

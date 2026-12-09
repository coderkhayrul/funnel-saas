<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsPricingRequest extends FormRequest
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
            'plan_title' => ['required', 'string', 'max:200'],
            'monthly_fee' => ['required', 'numeric', 'min:0', 'max:100000'],
            'per_order_fee' => ['required', 'numeric', 'min:0', 'max:500'],
            'trial_bonus' => ['required', 'numeric', 'min:0', 'max:10000'],
            'features_lines' => ['required', 'string', 'max:3000'],
        ];
    }
}

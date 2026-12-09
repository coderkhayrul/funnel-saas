<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminSettingsRequest extends FormRequest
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
            'default_signup_bonus' => ['required', 'numeric', 'min:0', 'max:10000'],
            'default_per_order_fee' => ['required', 'numeric', 'min:0', 'max:500'],
            'bkash_send_money_number' => ['nullable', 'string', 'max:50'],
            'nagad_send_money_number' => ['nullable', 'string', 'max:50'],
            'central_fraud_api_key' => ['nullable', 'string', 'max:255'],
            'blacklisted_phones' => ['nullable', 'string', 'max:5000'],
        ];
    }
}

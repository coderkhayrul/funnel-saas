<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSmsSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', 'in:sandbox,bulksmsbd,greenweb'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'sender_id' => ['nullable', 'string', 'max:100'],
            'auto_confirm_sms' => ['nullable', 'boolean'],
            'auto_confirm_whatsapp' => ['nullable', 'boolean'],
        ];
    }
}

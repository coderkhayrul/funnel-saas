<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsContactRequest extends FormRequest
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
            'support_phone' => ['required', 'string', 'max:60'],
            'whatsapp_number' => ['required', 'string', 'max:40'],
            'whatsapp_greeting' => ['nullable', 'string', 'max:300'],
            'support_email' => ['required', 'email', 'max:150'],
            'office_address' => ['required', 'string', 'max:400'],
            'facebook_url' => ['nullable', 'string', 'max:300'],
            'youtube_url' => ['nullable', 'string', 'max:300'],
            'footer_about' => ['required', 'string', 'max:600'],
            'footer_copyright' => ['required', 'string', 'max:300'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCmsHeroRequest extends FormRequest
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
            'site_name' => ['required', 'string', 'max:120'],
            'logo_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp,svg', 'max:2048'],
            'hero_image_file' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'remove_logo' => ['nullable', 'boolean'],
            'announcement_enabled' => ['nullable', 'boolean'],
            'announcement_text' => ['nullable', 'string', 'max:400'],
            'hero_badge' => ['required', 'string', 'max:200'],
            'hero_headline' => ['required', 'string', 'max:400'],
            'hero_subtitle' => ['required', 'string', 'max:1000'],
            'primary_cta_text' => ['required', 'string', 'max:120'],
            'trust_stores_label' => ['required', 'string', 'max:120'],
            'trust_stores_value' => ['required', 'string', 'max:60'],
            'trust_orders_label' => ['required', 'string', 'max:120'],
            'trust_orders_value' => ['required', 'string', 'max:60'],
            'trust_success_label' => ['required', 'string', 'max:120'],
            'trust_success_value' => ['required', 'string', 'max:60'],
        ];
    }
}

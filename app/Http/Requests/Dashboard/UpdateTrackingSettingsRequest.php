<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTrackingSettingsRequest extends FormRequest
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
            'meta_pixel_id' => ['nullable', 'string', 'max:100'],
            'meta_capi_token' => ['nullable', 'string', 'max:1000'],
            'meta_test_event_code' => ['nullable', 'string', 'max:100'],
            'tiktok_pixel_id' => ['nullable', 'string', 'max:100'],
            'tiktok_access_token' => ['nullable', 'string', 'max:1000'],
            'ga4_measurement_id' => ['nullable', 'string', 'max:100'],
            'ga4_api_secret' => ['nullable', 'string', 'max:255'],
        ];
    }
}

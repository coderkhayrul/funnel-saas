<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

class CaptureLeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return app()->bound('current_tenant');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>|string>
     */
    public function rules(): array
    {
        return [
            'funnel_page_id' => ['nullable', 'integer'],
            'name' => ['nullable', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'address' => ['nullable', 'string', 'max:1000'],
            'cart' => ['nullable', 'array'],
        ];
    }
}

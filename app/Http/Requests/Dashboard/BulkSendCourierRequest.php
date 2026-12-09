<?php

namespace App\Http\Requests\Dashboard;

use Illuminate\Foundation\Http\FormRequest;

class BulkSendCourierRequest extends FormRequest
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
        return [
            'order_ids' => ['required', 'array', 'min:1'],
            'order_ids.*' => ['integer'],
            'courier' => ['nullable', 'string', 'in:steadfast,pathao,redx'],
        ];
    }
}

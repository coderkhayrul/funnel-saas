<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

class CheckoutOrderRequest extends FormRequest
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
            'product_id' => ['nullable', 'integer'],
            'bundle_index' => ['nullable', 'integer', 'min:0'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:100'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_phone' => ['required', 'string', 'max:32', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'customer_address' => ['nullable', 'string', 'max:1000'],
            'delivery_zone' => ['nullable', 'string', 'in:inside_dhaka,outside_dhaka,digital'],
            'selected_size' => ['nullable', 'string', 'max:50'],
            'selected_color' => ['nullable', 'string', 'max:50'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'customer_phone.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 017XXXXXXXX)।',
        ];
    }
}

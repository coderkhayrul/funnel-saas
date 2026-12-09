<?php

namespace App\Http\Requests\Dashboard;

use App\Models\WalletTopupRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ManualTopupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'gateway' => ['required', 'string', Rule::in([
                WalletTopupRequest::GATEWAY_BKASH_MANUAL,
                WalletTopupRequest::GATEWAY_NAGAD_MANUAL,
            ])],
            'amount' => ['required', 'numeric', 'min:10', 'max:100000'],
            'sender_number' => ['required', 'string', 'max:32', 'regex:/^(?:\+?88)?01[3-9]\d{8}$/'],
            'trx_id' => ['required', 'string', 'min:4', 'max:100'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_number.regex' => 'সঠিক ১১ ডিজিটের মোবাইল নম্বর দিন (যেমন: 017XXXXXXXX)।',
        ];
    }
}

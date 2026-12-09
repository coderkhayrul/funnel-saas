<?php

namespace App\Http\Requests\Dashboard;

use App\Models\DailyAdSpend;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdSpendRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        return [
            'spend_date' => ['required', 'date'],
            'platform' => ['required', 'string', Rule::in([
                DailyAdSpend::PLATFORM_META,
                DailyAdSpend::PLATFORM_TIKTOK,
                DailyAdSpend::PLATFORM_GOOGLE,
            ])],
            'usd_amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'exchange_rate' => ['required', 'numeric', 'min:1', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}

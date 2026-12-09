<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\SystemConfigService;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminSettingsController extends Controller
{
    public function __construct(
        protected SystemConfigService $configService
    ) {}

    public function index(): View
    {
        return view('admin.settings.index', [
            'settings' => $this->configService->allSettings(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'default_signup_bonus' => ['required', 'numeric', 'min:0', 'max:10000'],
            'default_per_order_fee' => ['required', 'numeric', 'min:0', 'max:500'],
            'bkash_send_money_number' => ['nullable', 'string', 'max:50'],
            'nagad_send_money_number' => ['nullable', 'string', 'max:50'],
            'central_fraud_api_key' => ['nullable', 'string', 'max:255'],
            'blacklisted_phones' => ['nullable', 'string', 'max:5000'],
        ]);

        $this->configService->updateSettings($validated);

        return back()->with('success', 'Platform global settings updated.');
    }
}

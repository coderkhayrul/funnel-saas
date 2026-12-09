<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Tenant\Services\IntegrationSettingsService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateCourierSettingsRequest;
use App\Http\Requests\Dashboard\UpdateSmsSettingsRequest;
use App\Http\Requests\Dashboard\UpdateTrackingSettingsRequest;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IntegrationSettingsController extends Controller
{
    public function __construct(
        protected IntegrationSettingsService $settingsService
    ) {}

    public function index(Request $request): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return view('dashboard.settings.integrations', [
            'tenant' => $tenant,
            'activeTab' => $request->string('tab')->toString() ?: session('active_tab', 'couriers'),
            'courier' => $tenant->courier_config ?? [],
            'tracking' => $tenant->tracking_config ?? [],
            'sms' => $tenant->sms_config ?? [],
        ]);
    }

    public function updateCouriers(UpdateCourierSettingsRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $this->settingsService->updateCourierConfig($tenant, $request->validated());

        return redirect()
            ->route('dashboard.integrations.index', ['tab' => 'couriers'])
            ->with('success', 'কুরিয়ার API সেটিংস এনক্রিপ্ট করে সেভ করা হয়েছে।');
    }

    public function updateTracking(UpdateTrackingSettingsRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $this->settingsService->updateTrackingConfig($tenant, $request->validated());

        return redirect()
            ->route('dashboard.integrations.index', ['tab' => 'tracking'])
            ->with('success', 'সার্ভার-সাইড ট্র্যাকিং ও পিক্সেল সেটিংস সেভ করা হয়েছে।');
    }

    public function updateSms(UpdateSmsSettingsRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $this->settingsService->updateSmsConfig($tenant, $request->validated());

        return redirect()
            ->route('dashboard.integrations.index', ['tab' => 'sms'])
            ->with('success', 'SMS ও WhatsApp নোটিফিকেশন সেটিংস সেভ করা হয়েছে।');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\SystemConfigService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateAdminSettingsRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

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

    public function update(UpdateAdminSettingsRequest $request): RedirectResponse
    {
        $this->configService->updateSettings($request->validated());

        return back()->with('success', 'Platform global settings updated.');
    }
}

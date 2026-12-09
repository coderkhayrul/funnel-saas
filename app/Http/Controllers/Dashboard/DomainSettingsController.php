<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Admin\Services\DomainVerificationService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\UpdateCustomDomainRequest;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class DomainSettingsController extends Controller
{
    public function __construct(
        protected DomainVerificationService $domainService
    ) {}

    public function index(): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return view('dashboard.settings.domain', [
            'tenant' => $tenant,
        ]);
    }

    public function update(UpdateCustomDomainRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $validated = $request->validated();

        $this->domainService->submitMerchantDomain($tenant, $validated['custom_domain'] ?? null);

        return back()->with('success', 'কাস্টম ডোমেইন সেভ করা হয়েছে। DNS পয়েন্ট করার পর সুপার অ্যাডমিন ভেরিফাই করে অ্যাক্টিভ করবেন।');
    }
}

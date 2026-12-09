<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Admin\Services\DomainVerificationService;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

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

    public function update(Request $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $validated = $request->validate([
            'custom_domain' => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('tenants', 'custom_domain')->ignore($tenant->id),
            ],
        ]);

        $this->domainService->submitMerchantDomain($tenant, $validated['custom_domain'] ?? null);

        return back()->with('success', 'কাস্টম ডোমেইন সেভ করা হয়েছে। DNS পয়েন্ট করার পর সুপার অ্যাডমিন ভেরিফাই করে অ্যাক্টিভ করবেন।');
    }
}

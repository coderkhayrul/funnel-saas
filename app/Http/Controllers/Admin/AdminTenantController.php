<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\TenantManagementService;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminTenantController extends Controller
{
    public function __construct(
        protected TenantManagementService $tenantService
    ) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString() ?: null;
        $status = $request->string('status')->trim()->toString() ?: null;

        return view('admin.tenants.index', [
            'tenants' => $this->tenantService->paginateTenants($search, $status),
            'search' => $search ?? '',
            'status' => $status ?? '',
        ]);
    }

    public function toggleStatus(Tenant $tenant): RedirectResponse
    {
        $updated = $this->tenantService->toggleStatus($tenant);

        return back()->with('success', sprintf(
            'Store "%s" is now %s.',
            $updated->store_name,
            $updated->is_active ? 'Active' : 'Suspended'
        ));
    }

    public function updateFee(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'per_order_fee' => ['required', 'numeric', 'min:0', 'max:500'],
        ]);

        $this->tenantService->updateOrderFee($tenant, (float) $validated['per_order_fee']);

        return back()->with('success', sprintf('Updated per-order fee for "%s".', $tenant->store_name));
    }

    public function adjustWallet(Request $request, Tenant $tenant): RedirectResponse
    {
        $validated = $request->validate([
            'direction' => ['required', 'string', 'in:credit,debit'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'description' => ['required', 'string', 'max:255'],
        ]);

        $this->tenantService->adjustWallet(
            $tenant,
            $validated['direction'],
            (float) $validated['amount'],
            $validated['description']
        );

        return back()->with('success', sprintf('Wallet adjusted for "%s".', $tenant->store_name));
    }

    public function impersonate(Request $request, Tenant $tenant): RedirectResponse
    {
        $url = $this->tenantService->loginAsTenant($tenant, $request->user(), $request);

        return redirect()->away($url);
    }
}

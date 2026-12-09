<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\DomainVerificationService;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminDomainController extends Controller
{
    public function __construct(
        protected DomainVerificationService $domainService
    ) {}

    public function index(): View
    {
        return view('admin.domains.index', [
            'tenants' => $this->domainService->listCustomDomainRequests(),
        ]);
    }

    public function verify(Request $request, Tenant $tenant): RedirectResponse
    {
        $result = $this->domainService->verifyDnsAndActivate($tenant, $request->boolean('force'));

        return back()->with($result['activated'] ? 'success' : 'error', $result['message']);
    }

    public function deactivate(Tenant $tenant): RedirectResponse
    {
        $this->domainService->deactivateDomain($tenant);

        return back()->with('success', sprintf('Custom domain %s set to pending.', $tenant->custom_domain));
    }
}

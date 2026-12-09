<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\TenantManagementService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ImpersonationController extends Controller
{
    public function __construct(
        protected TenantManagementService $tenantService
    ) {}

    public function leave(Request $request): RedirectResponse
    {
        if (! session()->has('impersonator_id')) {
            abort(403);
        }

        $returnUrl = $this->tenantService->leaveImpersonation($request);

        return redirect()->away($returnUrl);
    }
}

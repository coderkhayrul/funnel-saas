<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Tenant\Services\StaffManagementService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\InviteStaffRequest;
use App\Http\Requests\Dashboard\UpdateStaffRequest;
use App\Models\Tenant;
use App\Models\TenantStaff;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use InvalidArgumentException;

class StaffController extends Controller
{
    public function __construct(
        protected StaffManagementService $staffService
    ) {}

    public function index(): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return view('dashboard.staff.index', [
            'tenant' => $tenant,
            'staffMembers' => $this->staffService->listStaff($tenant),
            'availablePermissions' => TenantStaff::AVAILABLE_PERMISSIONS,
        ]);
    }

    public function store(InviteStaffRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        try {
            $this->staffService->inviteStaff($tenant, $request->validated());
        } catch (InvalidArgumentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'নতুন স্টাফ মেম্বার সফলভাবে যুক্ত করা হয়েছে।');
    }

    public function update(UpdateStaffRequest $request, TenantStaff $staff): RedirectResponse
    {
        $this->staffService->updateStaff($staff, $request->validated());

        return back()->with('success', 'স্টাফ পারমিশন আপডেট করা হয়েছে।');
    }

    public function destroy(TenantStaff $staff): RedirectResponse
    {
        $this->staffService->removeStaff($staff);

        return back()->with('success', 'স্টাফ মেম্বার সরানো হয়েছে।');
    }
}

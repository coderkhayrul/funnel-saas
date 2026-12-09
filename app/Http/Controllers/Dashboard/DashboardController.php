<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Tenant\Services\MerchantDashboardService;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct(
        protected MerchantDashboardService $dashboardService
    ) {}

    public function index(Request $request): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        return view('dashboard.index', $this->dashboardService->getOverviewMetrics($tenant, $request));
    }
}

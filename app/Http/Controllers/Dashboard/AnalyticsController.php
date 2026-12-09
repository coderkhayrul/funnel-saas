<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Order\Services\ProfitAnalyticsService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\StoreAdSpendRequest;
use App\Models\DailyAdSpend;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __construct(
        protected ProfitAnalyticsService $analyticsService
    ) {}

    public function index(Request $request): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $range = $request->string('range')->trim()->toString() ?: 'month';
        $startDate = $request->string('start_date')->trim()->toString() ?: null;
        $endDate = $request->string('end_date')->trim()->toString() ?: null;

        return view('dashboard.analytics.index', $this->analyticsService->getMetrics(
            $tenant,
            $range,
            $startDate,
            $endDate
        ));
    }

    public function storeAdSpend(StoreAdSpendRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $this->analyticsService->logAdSpend($tenant, $request->validated());

        return back()->with('success', 'দৈনিক বিজ্ঞাপন খরচ সফলভাবে যোগ করা হয়েছে।');
    }

    public function destroyAdSpend(DailyAdSpend $adSpend): RedirectResponse
    {
        $this->analyticsService->deleteAdSpend($adSpend);

        return back()->with('success', 'বিজ্ঞাপন খরচের এন্ট্রি মুছে ফেলা হয়েছে।');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\AdminAnalyticsService;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected AdminAnalyticsService $analyticsService
    ) {}

    public function index(): View
    {
        return view('admin.dashboard', $this->analyticsService->getPlatformMetrics());
    }
}

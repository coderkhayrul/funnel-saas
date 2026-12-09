<?php

namespace App\Domains\Admin\Services;

use App\Models\Order;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTopupRequest;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class AdminAnalyticsService
{
    /**
     * Aggregate platform-wide KPIs and alerts for the Super Admin overview dashboard.
     *
     * @return array<string, mixed>
     */
    public function getPlatformMetrics(): array
    {
        $totalMerchants = User::query()->where('is_super_admin', false)->count();
        $totalStores = Tenant::query()->count();
        $activeStores = Tenant::query()->where('is_active', true)->count();

        $totalOrders = Order::withoutGlobalScope('tenant')->count();
        $totalGmv = (float) Order::withoutGlobalScope('tenant')
            ->whereNotIn('order_status', [Order::STATUS_CANCELLED, Order::STATUS_RETURNED])
            ->sum('total_amount');

        $saasFeeRevenue = (float) WalletTransaction::withoutGlobalScope('tenant')
            ->where('type', WalletTransaction::TYPE_ORDER_FEE)
            ->sum('amount');

        $pendingTopupsCount = WalletTopupRequest::withoutGlobalScope('tenant')
            ->where('status', WalletTopupRequest::STATUS_PENDING)
            ->count();

        $failedJobsCount = DB::table('failed_jobs')->count();

        $lowWalletStores = Tenant::query()
            ->with('user')
            ->where(function ($query): void {
                $query->whereColumn('wallet_balance', '<=', 'per_order_fee')
                    ->orWhere('wallet_balance', '<', 20);
            })
            ->orderBy('wallet_balance')
            ->limit(10)
            ->get();

        $recentSignups = Tenant::query()
            ->with('user')
            ->latest()
            ->limit(8)
            ->get();

        $recentOrders = Order::withoutGlobalScope('tenant')
            ->with('tenant')
            ->latest()
            ->limit(8)
            ->get();

        return [
            'totalMerchants' => $totalMerchants,
            'totalStores' => $totalStores,
            'activeStores' => $activeStores,
            'totalOrders' => $totalOrders,
            'totalGmv' => round($totalGmv, 2),
            'saasFeeRevenue' => round($saasFeeRevenue, 2),
            'pendingTopupsCount' => $pendingTopupsCount,
            'failedJobsCount' => $failedJobsCount,
            'lowWalletStores' => $lowWalletStores,
            'recentSignups' => $recentSignups,
            'recentOrders' => $recentOrders,
        ];
    }
}

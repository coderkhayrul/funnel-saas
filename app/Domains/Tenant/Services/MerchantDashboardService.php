<?php

namespace App\Domains\Tenant\Services;

use App\Domains\Tenant\Middleware\IdentifyTenant;
use App\Models\FunnelPage;
use App\Models\Order;
use App\Models\Tenant;
use App\Models\WalletTransaction;
use Illuminate\Http\Request;

class MerchantDashboardService
{
    /**
     * Gather KPI metrics and recent activity for the merchant dashboard overview.
     *
     * @return array<string, mixed>
     */
    public function getOverviewMetrics(Tenant $tenant, Request $request): array
    {
        $centralDomain = IdentifyTenant::matchCentralDomainForHost($request->getHost())
            ?? strtolower((string) config('app.central_domain', 'funnel-saas.localhost'));
        $scheme = $request->getScheme();
        $port = $request->getPort();
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

        $storeHost = $tenant->custom_domain ?: "{$tenant->subdomain}.{$centralDomain}{$portSuffix}";
        $storeUrl = "{$scheme}://{$storeHost}";

        return [
            'tenant' => $tenant,
            'walletBalance' => (float) $tenant->wallet_balance,
            'todaysOrders' => Order::query()->whereDate('created_at', today())->count(),
            'totalRevenue' => (float) Order::query()
                ->whereNotIn('order_status', [Order::STATUS_CANCELLED, Order::STATUS_RETURNED])
                ->sum('total_amount'),
            'activeFunnels' => FunnelPage::query()->where('is_published', true)->count(),
            'recentOrders' => Order::query()->latest()->limit(5)->get(),
            'recentTransactions' => WalletTransaction::query()->latest()->limit(5)->get(),
            'primaryFunnel' => FunnelPage::query()->where('is_published', true)->latest()->first(),
            'storeUrl' => $storeUrl,
        ];
    }
}

<?php

namespace App\Domains\Order\Services;

use App\Models\DailyAdSpend;
use App\Models\Order;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ProfitAnalyticsService
{
    /**
     * Resolve start and end Carbon timestamps for a preset or custom date range.
     *
     * @return array{start: Carbon, end: Carbon}
     */
    public function resolveDateRange(string $range, ?string $startDate = null, ?string $endDate = null): array
    {
        return match ($range) {
            'today' => [
                'start' => now()->startOfDay(),
                'end' => now()->endOfDay(),
            ],
            '7days' => [
                'start' => now()->subDays(6)->startOfDay(),
                'end' => now()->endOfDay(),
            ],
            'custom' => [
                'start' => $startDate ? Carbon::parse($startDate)->startOfDay() : now()->startOfMonth(),
                'end' => $endDate ? Carbon::parse($endDate)->endOfDay() : now()->endOfDay(),
            ],
            default => [
                'start' => now()->startOfMonth(),
                'end' => now()->endOfDay(),
            ],
        };
    }

    /**
     * Compute revenue, COGS, delivery, return loss, ad spend, true net profit, ROAS, and daily breakdown.
     *
     * @return array<string, mixed>
     */
    public function getMetrics(
        Tenant $tenant,
        string $range = 'month',
        ?string $startDate = null,
        ?string $endDate = null
    ): array {
        $dates = $this->resolveDateRange($range, $startDate, $endDate);
        $start = $dates['start'];
        $end = $dates['end'];

        $orders = Order::query()
            ->where('tenant_id', $tenant->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        $adSpends = DailyAdSpend::query()
            ->where('tenant_id', $tenant->id)
            ->whereDate('spend_date', '>=', $start->toDateString())
            ->whereDate('spend_date', '<=', $end->toDateString())
            ->orderByDesc('spend_date')
            ->get();

        $grossRevenue = 0.0;
        $cogs = 0.0;
        $deliveryCharges = 0.0;
        $returnLoss = 0.0;
        $daily = [];

        foreach ($orders as $order) {
            $dateKey = $order->created_at?->toDateString() ?? now()->toDateString();

            if (! isset($daily[$dateKey])) {
                $daily[$dateKey] = [
                    'date' => $dateKey,
                    'orders_count' => 0,
                    'revenue' => 0.0,
                    'cogs' => 0.0,
                    'delivery' => 0.0,
                    'return_loss' => 0.0,
                    'ad_spend' => 0.0,
                    'net_profit' => 0.0,
                ];
            }

            if ($order->order_status === Order::STATUS_RETURNED) {
                $loss = (float) $order->delivery_charge;
                $returnLoss += $loss;
                $daily[$dateKey]['return_loss'] += $loss;
                continue;
            }

            if ($order->order_status === Order::STATUS_CANCELLED) {
                continue;
            }

            $orderRevenue = (float) $order->total_amount;
            $orderDelivery = (float) $order->delivery_charge;
            $orderCogs = $this->calculateOrderCogs($order);

            $grossRevenue += $orderRevenue;
            $cogs += $orderCogs;
            $deliveryCharges += $orderDelivery;

            $daily[$dateKey]['orders_count']++;
            $daily[$dateKey]['revenue'] += $orderRevenue;
            $daily[$dateKey]['cogs'] += $orderCogs;
            $daily[$dateKey]['delivery'] += $orderDelivery;
        }

        $adSpendBdt = 0.0;
        foreach ($adSpends as $spend) {
            $dateKey = $spend->spend_date?->toDateString() ?? now()->toDateString();
            $amountBdt = (float) $spend->bdt_amount;
            $adSpendBdt += $amountBdt;

            if (! isset($daily[$dateKey])) {
                $daily[$dateKey] = [
                    'date' => $dateKey,
                    'orders_count' => 0,
                    'revenue' => 0.0,
                    'cogs' => 0.0,
                    'delivery' => 0.0,
                    'return_loss' => 0.0,
                    'ad_spend' => 0.0,
                    'net_profit' => 0.0,
                ];
            }

            $daily[$dateKey]['ad_spend'] += $amountBdt;
        }

        foreach ($daily as $key => $row) {
            $daily[$key]['net_profit'] = round(
                $row['revenue'] - $row['cogs'] - $row['delivery'] - $row['return_loss'] - $row['ad_spend'],
                2
            );
        }

        krsort($daily);

        $netProfit = round($grossRevenue - $cogs - $deliveryCharges - $returnLoss - $adSpendBdt, 2);
        $roas = $adSpendBdt > 0 ? round($grossRevenue / $adSpendBdt, 2) : 0.0;

        return [
            'range' => $range,
            'startDate' => $start->toDateString(),
            'endDate' => $end->toDateString(),
            'totalOrders' => $orders->whereNotIn('order_status', [Order::STATUS_CANCELLED, Order::STATUS_RETURNED])->count(),
            'grossRevenue' => round($grossRevenue, 2),
            'cogs' => round($cogs, 2),
            'deliveryCharges' => round($deliveryCharges, 2),
            'returnLoss' => round($returnLoss, 2),
            'adSpendBdt' => round($adSpendBdt, 2),
            'netProfit' => $netProfit,
            'roas' => $roas,
            'dailyBreakdown' => array_values($daily),
            'adSpends' => $adSpends,
        ];
    }

    /**
     * Log a daily ad spend entry converting USD to BDT at the provided exchange rate.
     *
     * @param  array<string, mixed>  $data
     */
    public function logAdSpend(Tenant $tenant, array $data): DailyAdSpend
    {
        return DB::transaction(function () use ($tenant, $data): DailyAdSpend {
            $usd = round((float) $data['usd_amount'], 2);
            $rate = round((float) ($data['exchange_rate'] ?? 120.00), 2);
            $bdt = round($usd * $rate, 2);

            return DailyAdSpend::forceCreate([
                'tenant_id' => $tenant->id,
                'spend_date' => $data['spend_date'],
                'platform' => $data['platform'],
                'usd_amount' => number_format($usd, 2, '.', ''),
                'exchange_rate' => number_format($rate, 2, '.', ''),
                'bdt_amount' => number_format($bdt, 2, '.', ''),
                'notes' => $data['notes'] ?? null,
            ]);
        });
    }

    public function deleteAdSpend(DailyAdSpend $adSpend): void
    {
        DB::transaction(fn () => $adSpend->delete());
    }

    protected function calculateOrderCogs(Order $order): float
    {
        $cogs = 0.0;

        foreach (($order->items ?? []) as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $purchasePrice = (float) ($item['purchase_price'] ?? 0);
            $cogs += ($purchasePrice * $qty);
        }

        return round($cogs, 2);
    }
}

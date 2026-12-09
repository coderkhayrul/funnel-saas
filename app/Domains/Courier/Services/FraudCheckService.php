<?php

namespace App\Domains\Courier\Services;

use App\Domains\Order\Services\IncompleteLeadService;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Support\Facades\Cache;

class FraudCheckService
{
    public function __construct(
        protected CourierManagerService $courierManager,
        protected IncompleteLeadService $leadService
    ) {}

    /**
     * Check combined platform + courier delivery success score for a phone number (cached 6h in Redis).
     *
     * @return array{phone: string, total_orders: int, delivered_count: int, returned_count: int, delivery_success_rate: float, risk_score: float, risk_level: string}
     */
    public function checkPhoneScore(Tenant $tenant, string $phone, bool $forceRefresh = false): array
    {
        $normalizedPhone = $this->leadService->normalizePhone($phone);
        $cacheKey = "fraud_score_{$normalizedPhone}";

        if ($forceRefresh) {
            Cache::forget($cacheKey);
        }

        $cached = Cache::get($cacheKey);
        if (is_array($cached) && isset($cached['delivery_success_rate'])) {
            return $cached;
        }

        $internalOrders = Order::withoutGlobalScope('tenant')
            ->where('customer_phone', $normalizedPhone)
            ->get(['order_status']);

        $internalTotal = $internalOrders->count();
        $internalDelivered = $internalOrders->where('order_status', Order::STATUS_DELIVERED)->count();
        $internalBad = $internalOrders->whereIn('order_status', [Order::STATUS_RETURNED, Order::STATUS_CANCELLED])->count();

        $courierData = $this->courierManager->resolve($tenant, 'steadfast')->checkCustomerScore($normalizedPhone);

        $total = $internalTotal + (int) ($courierData['total_parcels'] ?? 0);
        $delivered = $internalDelivered + (int) ($courierData['delivered'] ?? 0);
        $returned = $internalBad + (int) ($courierData['returned'] ?? 0);

        $successRate = $total > 0 ? round(($delivered / $total) * 100, 1) : 100.0;
        $riskScore = $total > 0 ? round(min(100, ($returned / $total) * 100), 2) : 0.00;

        $riskLevel = match (true) {
            $successRate < 45 => 'high',
            $successRate < 75 => 'medium',
            default => 'low',
        };

        $result = [
            'phone' => $normalizedPhone,
            'total_orders' => $total,
            'delivered_count' => $delivered,
            'returned_count' => $returned,
            'delivery_success_rate' => $successRate,
            'risk_score' => $riskScore,
            'risk_level' => $riskLevel,
        ];

        Cache::put($cacheKey, $result, now()->addHours(6));

        return $result;
    }

    /**
     * Refresh and persist an order's fraud_risk_score using FraudCheckService.
     */
    public function refreshOrderFraudScore(Tenant $tenant, Order $order): array
    {
        $scoreData = $this->checkPhoneScore($tenant, $order->customer_phone, true);

        $order->update([
            'fraud_risk_score' => number_format($scoreData['risk_score'], 2, '.', ''),
        ]);

        return $scoreData;
    }
}

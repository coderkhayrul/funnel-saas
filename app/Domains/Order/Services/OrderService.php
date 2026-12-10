<?php

namespace App\Domains\Order\Services;

use App\Domains\Order\Events\OrderCreated;
use App\Domains\Order\Exceptions\InsufficientStockException;
use App\Domains\Wallet\Services\WalletService;
use App\Models\FunnelPage;
use App\Models\IncompleteLead;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrderService
{
    public function __construct(
        protected WalletService $walletService,
        protected IncompleteLeadService $leadService
    ) {}

    /**
     * Place a customer order atomically with Redis stock locking, wallet fee deduction,
     * fraud risk scoring, lead conversion, and OrderCreated event dispatch.
     *
     * @param  array<string, mixed>  $data
     */
    public function placeOrder(Tenant $tenant, array $data, string $sessionId): Order
    {
        $funnelPage = ! empty($data['funnel_page_id'])
            ? FunnelPage::query()->where('tenant_id', $tenant->id)->find((int) $data['funnel_page_id'])
            : null;

        $productId = ! empty($data['product_id'])
            ? (int) $data['product_id']
            : ($funnelPage?->product_id);

        $isDigital = (bool) ($data['is_digital'] ?? $funnelPage?->is_digital ?? false);
        $phone = $this->leadService->normalizePhone((string) $data['customer_phone']);

        $bundleIndex = isset($data['bundle_index']) ? (int) $data['bundle_index'] : 0;
        $bundles = $funnelPage?->bundle_offers ?? [];
        $selectedBundle = is_array($bundles) && isset($bundles[$bundleIndex])
            ? $bundles[$bundleIndex]
            : null;

        $qty = max(1, (int) ($data['qty'] ?? $selectedBundle['qty'] ?? 1));
        $deliveryZone = $isDigital
            ? 'digital'
            : (string) ($data['delivery_zone'] ?? 'inside_dhaka');

        $lockKey = $productId ? "stock_lock_product_{$productId}" : "stock_lock_tenant_{$tenant->id}";

        $order = Cache::lock($lockKey, 5)->block(5, function () use (
            $tenant,
            $data,
            $sessionId,
            $funnelPage,
            $productId,
            $isDigital,
            $phone,
            $selectedBundle,
            $qty,
            $deliveryZone
        ): Order {
            return DB::transaction(function () use (
                $tenant,
                $data,
                $sessionId,
                $funnelPage,
                $productId,
                $isDigital,
                $phone,
                $selectedBundle,
                $qty,
                $deliveryZone
            ): Order {
                $lockedProduct = null;

                if ($productId) {
                    $lockedProduct = Product::query()
                        ->where('tenant_id', $tenant->id)
                        ->whereKey($productId)
                        ->lockForUpdate()
                        ->first();
                }

                if ($lockedProduct && ! $isDigital && $lockedProduct->stock_quantity < $qty) {
                    throw new InsufficientStockException(
                        sprintf('দুঃখিত! "%s" পর্যাপ্ত স্টকে নেই।', $lockedProduct->name)
                    );
                }

                $invoiceNo = $this->generateUniqueInvoiceNo($tenant);

                $this->walletService->chargeOrderFee(
                    $tenant,
                    sprintf('Order fee for invoice %s', $invoiceNo)
                );

                if ($lockedProduct && ! $isDigital) {
                    $lockedProduct->decrement('stock_quantity', $qty);
                }

                $unitSellingPrice = $lockedProduct ? (float) $lockedProduct->selling_price : 990.00;
                $unitPurchasePrice = $lockedProduct ? (float) $lockedProduct->purchase_price : 0.00;
                $subtotal = $selectedBundle
                    ? round((float) ($selectedBundle['price'] ?? ($unitSellingPrice * $qty)), 2)
                    : round($unitSellingPrice * $qty, 2);

                $freeDelivery = $isDigital || (bool) ($selectedBundle['free_delivery'] ?? false);
                $deliveryCharge = $freeDelivery
                    ? 0.00
                    : $this->resolveDeliveryCharge($funnelPage, $deliveryZone);

                $totalAmount = round($subtotal + $deliveryCharge, 2);

                $variantParts = array_filter([
                    $data['selected_size'] ?? null,
                    $data['selected_color'] ?? null,
                ]);

                $itemsSnapshot = [[
                    'product_id' => $lockedProduct?->id,
                    'name' => $lockedProduct?->name ?? ($funnelPage?->title ?? 'Offer Item'),
                    'bundle_label' => $selectedBundle['label'] ?? null,
                    'variant' => $variantParts ? implode(' / ', $variantParts) : null,
                    'qty' => $qty,
                    'purchase_price' => $unitPurchasePrice,
                    'selling_price' => $subtotal,
                ]];

                $fraudScore = $this->calculateFraudRiskScore($phone);

                $order = Order::forceCreate([
                    'tenant_id' => $tenant->id,
                    'funnel_page_id' => $funnelPage?->id,
                    'invoice_no' => $invoiceNo,
                    'customer_name' => trim((string) $data['customer_name']),
                    'customer_phone' => $phone,
                    'customer_address' => $isDigital ? 'Digital Delivery' : trim((string) ($data['customer_address'] ?? '')),
                    'delivery_zone' => $deliveryZone,
                    'items' => $itemsSnapshot,
                    'subtotal' => number_format($subtotal, 2, '.', ''),
                    'delivery_charge' => number_format($deliveryCharge, 2, '.', ''),
                    'total_amount' => number_format($totalAmount, 2, '.', ''),
                    'payment_method' => (string) ($data['payment_method'] ?? ($isDigital ? 'digital_cod' : 'cod')),
                    'payment_status' => Order::PAYMENT_UNPAID,
                    'order_status' => Order::STATUS_PENDING,
                    'fraud_risk_score' => number_format($fraudScore, 2, '.', ''),
                ]);

                $this->leadService->markConvertedBySessionOrPhone($tenant, $sessionId, $phone);

                return $order;
            });
        });

        $eventId = (string) Str::uuid();
        OrderCreated::dispatch($order, $eventId);
        $order->trackingEventId = $eventId;

        return $order;
    }

    /**
     * Convert an abandoned or called lead into a confirmed order.
     *
     * @param  array<string, mixed>  $overrides
     */
    public function convertLeadToOrder(Tenant $tenant, IncompleteLead $lead, array $overrides = []): Order
    {
        $cart = $lead->cart_snapshot ?? [];

        return $this->placeOrder($tenant, [
            'funnel_page_id' => $overrides['funnel_page_id'] ?? $lead->funnel_page_id,
            'customer_name' => $overrides['customer_name'] ?? ($lead->customer_name ?: 'Customer'),
            'customer_phone' => $overrides['customer_phone'] ?? $lead->customer_phone,
            'customer_address' => $overrides['customer_address'] ?? ($lead->customer_address ?: 'Dhaka'),
            'delivery_zone' => $overrides['delivery_zone'] ?? ($cart['delivery_zone'] ?? 'inside_dhaka'),
            'bundle_index' => $overrides['bundle_index'] ?? ($cart['bundle_index'] ?? 0),
            'selected_size' => $overrides['selected_size'] ?? ($cart['size'] ?? null),
            'selected_color' => $overrides['selected_color'] ?? ($cart['color'] ?? null),
        ], $lead->session_id);
    }

    /**
     * Paginate orders for the merchant orders dashboard.
     */
    public function paginateForTenant(
        Tenant $tenant,
        ?string $status = null,
        ?string $search = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        return Order::query()
            ->where('tenant_id', $tenant->id)
            ->when($status && $status !== 'all', fn ($q) => $q->where('order_status', $status))
            ->when($search, function ($query, string $term): void {
                $query->where(function ($sub) use ($term): void {
                    $sub->where('invoice_no', 'like', "%{$term}%")
                        ->orWhere('customer_phone', 'like', "%{$term}%")
                        ->orWhere('customer_name', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Return order counts grouped by status for filter tabs.
     *
     * @return array<string, int>
     */
    public function statusCounts(Tenant $tenant): array
    {
        $grouped = Order::query()
            ->where('tenant_id', $tenant->id)
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status')
            ->all();

        $statuses = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_READY_TO_SHIP,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED,
            Order::STATUS_RETURNED,
            Order::STATUS_CANCELLED,
        ];

        $counts = ['all' => array_sum($grouped)];
        foreach ($statuses as $status) {
            $counts[$status] = (int) ($grouped[$status] ?? 0);
        }

        return $counts;
    }

    /**
     * Update a single order's workflow status.
     */
    public function updateStatus(Order $order, string $status): Order
    {
        $this->assertValidStatus($status);
        $order->update(['order_status' => $status]);

        return $order->fresh();
    }

    /**
     * Update the status of multiple tenant orders atomically.
     *
     * @param  array<int, int|string>  $orderIds
     */
    public function bulkUpdateStatus(Tenant $tenant, array $orderIds, string $status): int
    {
        $this->assertValidStatus($status);

        $ids = array_values(array_filter(array_map('intval', $orderIds)));
        if ($ids === []) {
            return 0;
        }

        return Order::query()
            ->where('tenant_id', $tenant->id)
            ->whereIn('id', $ids)
            ->update(['order_status' => $status]);
    }

    /**
     * Find a tenant order by invoice number or fail with 404.
     */
    public function findByInvoiceForTenant(Tenant $tenant, string $invoiceNo): Order
    {
        return Order::query()
            ->where('tenant_id', $tenant->id)
            ->where('invoice_no', $invoiceNo)
            ->firstOrFail();
    }

    /**
     * Fetch selected orders for bulk invoice printing.
     *
     * @param  array<int, int|string>  $orderIds
     * @return Collection<int, Order>
     */
    public function getOrdersForPrint(Tenant $tenant, array $orderIds): Collection
    {
        $ids = array_values(array_filter(array_map('intval', $orderIds)));

        return Order::query()
            ->where('tenant_id', $tenant->id)
            ->when($ids !== [], fn ($q) => $q->whereIn('id', $ids))
            ->latest()
            ->limit(60)
            ->get();
    }

    /**
     * Calculate fraud risk score (0-100) across the platform from historical returns/cancellations.
     */
    public function calculateFraudRiskScore(string $normalizedPhone): float
    {
        $totalOrders = Order::withoutGlobalScope('tenant')
            ->where('customer_phone', $normalizedPhone)
            ->count();

        if ($totalOrders === 0) {
            return 0.00;
        }

        $negativeOrders = Order::withoutGlobalScope('tenant')
            ->where('customer_phone', $normalizedPhone)
            ->whereIn('order_status', [Order::STATUS_RETURNED, Order::STATUS_CANCELLED])
            ->count();

        return round(min(100, ($negativeOrders / $totalOrders) * 100), 2);
    }

    protected function resolveDeliveryCharge(?FunnelPage $funnelPage, string $deliveryZone): float
    {
        $checkoutBlock = collect($funnelPage?->blocks ?? [])
            ->firstWhere('type', 'one_step_checkout');

        $insideFee = (float) ($checkoutBlock['inside_dhaka_fee'] ?? 60);
        $outsideFee = (float) ($checkoutBlock['outside_dhaka_fee'] ?? 120);

        return $deliveryZone === 'outside_dhaka' ? $outsideFee : $insideFee;
    }

    protected function generateUniqueInvoiceNo(Tenant $tenant): string
    {
        do {
            $invoice = 'INV-' . strtoupper(Str::random(6));
        } while (
            Order::withoutGlobalScope('tenant')
                ->where('tenant_id', $tenant->id)
                ->where('invoice_no', $invoice)
                ->exists()
        );

        return $invoice;
    }

    protected function assertValidStatus(string $status): void
    {
        $allowed = [
            Order::STATUS_PENDING,
            Order::STATUS_CONFIRMED,
            Order::STATUS_READY_TO_SHIP,
            Order::STATUS_SHIPPED,
            Order::STATUS_DELIVERED,
            Order::STATUS_RETURNED,
            Order::STATUS_CANCELLED,
        ];

        if (! in_array($status, $allowed, true)) {
            throw new InvalidArgumentException("Invalid order status [{$status}].");
        }
    }
}

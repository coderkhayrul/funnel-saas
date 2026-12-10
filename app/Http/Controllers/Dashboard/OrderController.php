<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Courier\Services\CourierManagerService;
use App\Domains\Courier\Services\FraudCheckService;
use App\Domains\Order\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\BulkOrderActionRequest;
use App\Http\Requests\Dashboard\BulkSendCourierRequest;
use App\Http\Requests\Dashboard\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected CourierManagerService $courierManager,
        protected FraudCheckService $fraudCheckService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $status = $request->string('status')->trim()->toString() ?: 'all';
        $search = $request->string('search')->trim()->toString() ?: null;

        $orders = $this->orderService->paginateForTenant($tenant, $status, $search);

        $fraudScores = [];
        foreach ($orders as $order) {
            $fraudScores[$order->id] = $this->fraudCheckService->checkPhoneScore($tenant, $order->customer_phone);
        }

        $defaultCourier = (string) ($tenant->courier_config['default_courier'] ?? 'steadfast');

        return view('dashboard.orders.index', [
            'orders' => $orders,
            'counts' => $this->orderService->statusCounts($tenant),
            'activeStatus' => $status,
            'search' => $search ?? '',
            'fraudScores' => $fraudScores,
            'defaultCourier' => $defaultCourier,
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        $this->orderService->updateStatus($order, $request->validated()['order_status']);

        return back()->with('success', sprintf('Order %s status updated.', $order->invoice_no));
    }

    public function bulkStatus(BulkOrderActionRequest $request): RedirectResponse
    {
        $this->authorize('viewAny', Order::class);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $validated = $request->validated();

        $updated = $this->orderService->bulkUpdateStatus(
            $tenant,
            $validated['order_ids'],
            $validated['order_status']
        );

        return back()->with('success', sprintf('%d order(s) updated to %s.', $updated, str_replace('_', ' ', $validated['order_status'])));
    }

    public function sendToCourier(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $courier = $request->string('courier')->trim()->toString() ?: null;

        try {
            $updated = $this->courierManager->sendOrderToCourier($tenant, $order, $courier);
        } catch (Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', sprintf(
            'Parcel booked via %s! Consignment ID: %s',
            strtoupper((string) $updated->courier_name),
            $updated->consignment_id
        ));
    }

    public function bulkSendToCourier(BulkSendCourierRequest $request): RedirectResponse
    {
        $this->authorize('viewAny', Order::class);

        $validated = $request->validated();

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        try {
            $summary = $this->courierManager->bulkSendToCourier(
                $tenant,
                $validated['order_ids'],
                $validated['courier'] ?? null
            );
        } catch (Throwable $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', sprintf(
            '%d parcel(s) booked with courier (%d skipped).',
            $summary['booked'],
            $summary['skipped']
        ));
    }

    public function refreshFraudScore(Order $order): RedirectResponse
    {
        $this->authorize('update', $order);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $scoreData = $this->fraudCheckService->refreshOrderFraudScore($tenant, $order);

        return back()->with('success', sprintf(
            'Customer delivery success rate for %s: %.1f%%',
            $order->customer_phone,
            $scoreData['delivery_success_rate']
        ));
    }

    public function printInvoices(Request $request): View
    {
        $this->authorize('viewAny', Order::class);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $rawIds = $request->input('ids', []);
        if (is_string($rawIds)) {
            $rawIds = explode(',', $rawIds);
        }

        $orders = $this->orderService->getOrdersForPrint($tenant, is_array($rawIds) ? $rawIds : []);

        return view('dashboard.orders.print-invoices', [
            'tenant' => $tenant,
            'orders' => $orders,
        ]);
    }
}

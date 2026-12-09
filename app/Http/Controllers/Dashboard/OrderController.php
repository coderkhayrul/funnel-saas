<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Order\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\BulkOrderActionRequest;
use App\Http\Requests\Dashboard\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $status = $request->string('status')->trim()->toString() ?: 'all';
        $search = $request->string('search')->trim()->toString() ?: null;

        return view('dashboard.orders.index', [
            'orders' => $this->orderService->paginateForTenant($tenant, $status, $search),
            'counts' => $this->orderService->statusCounts($tenant),
            'activeStatus' => $status,
            'search' => $search ?? '',
        ]);
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $this->orderService->updateStatus($order, $request->validated()['order_status']);

        return back()->with('success', sprintf('Order %s status updated.', $order->invoice_no));
    }

    public function bulkStatus(BulkOrderActionRequest $request): RedirectResponse
    {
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

    public function printInvoices(Request $request): View
    {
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

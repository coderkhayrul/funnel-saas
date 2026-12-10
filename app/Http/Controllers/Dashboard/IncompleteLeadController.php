<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Order\Exceptions\InsufficientStockException;
use App\Domains\Order\Services\IncompleteLeadService;
use App\Domains\Order\Services\OrderService;
use App\Domains\Wallet\Exceptions\InsufficientWalletBalanceException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ConvertLeadRequest;
use App\Models\IncompleteLead;
use App\Models\Tenant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class IncompleteLeadController extends Controller
{
    public function __construct(
        protected IncompleteLeadService $leadService,
        protected OrderService $orderService
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', IncompleteLead::class);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $statusTab = $request->string('status')->trim()->toString() ?: 'abandoned';
        $search = $request->string('search')->trim()->toString() ?: null;

        return view('dashboard.leads.index', [
            'leads' => $this->leadService->paginateForTenant($tenant, $statusTab, $search),
            'counts' => $this->leadService->statusCounts($tenant),
            'activeStatus' => $statusTab,
            'search' => $search ?? '',
        ]);
    }

    public function markCalled(IncompleteLead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $this->leadService->markAsCalled($lead);

        return back()->with('success', sprintf('Lead %s marked as called.', $lead->customer_phone));
    }

    public function convertToOrder(ConvertLeadRequest $request, IncompleteLead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        try {
            $order = $this->orderService->convertLeadToOrder($tenant, $lead, $request->validated());
        } catch (InsufficientStockException|InsufficientWalletBalanceException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return redirect()
            ->route('dashboard.orders.index')
            ->with('success', sprintf('Lead converted to Order %s successfully!', $order->invoice_no));
    }
}

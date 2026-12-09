<?php

namespace App\Http\Controllers\Admin;

use App\Domains\Admin\Services\BillingApprovalService;
use App\Http\Controllers\Controller;
use App\Models\WalletTopupRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class AdminBillingController extends Controller
{
    public function __construct(
        protected BillingApprovalService $billingService
    ) {}

    public function index(Request $request): View
    {
        $status = $request->string('status')->trim()->toString() ?: 'all';

        return view('admin.billing.index', [
            'topups' => $this->billingService->paginateTopupRequests($status),
            'ledger' => $this->billingService->paginateGlobalLedger(),
            'activeStatus' => $status,
        ]);
    }

    public function approve(Request $request, int $topupRequest): RedirectResponse
    {
        $record = WalletTopupRequest::withoutGlobalScope('tenant')->findOrFail($topupRequest);

        try {
            $this->billingService->approve($record, $request->string('admin_note')->trim()->toString() ?: null);
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', sprintf('Top-up request #%d approved and wallet credited.', $record->id));
    }

    public function reject(Request $request, int $topupRequest): RedirectResponse
    {
        $record = WalletTopupRequest::withoutGlobalScope('tenant')->findOrFail($topupRequest);

        try {
            $this->billingService->reject($record, $request->string('admin_note')->trim()->toString() ?: null);
        } catch (RuntimeException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', sprintf('Top-up request #%d rejected.', $record->id));
    }
}

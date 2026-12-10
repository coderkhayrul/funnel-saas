<?php

namespace App\Http\Controllers\Dashboard;

use App\Domains\Billing\Adapters\UddoktaPayAdapter;
use App\Domains\Billing\Services\BillingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ManualTopupRequest;
use App\Http\Requests\Dashboard\UddoktaPayTopupRequest;
use App\Models\Tenant;
use App\Models\WalletTopupRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WalletController extends Controller
{
    public function __construct(
        protected BillingService $billingService,
        protected UddoktaPayAdapter $uddoktaPayAdapter
    ) {}

    public function index(): View
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $walletData = $this->billingService->getTenantWalletData($tenant);

        return view('dashboard.wallet', [
            'tenant' => $tenant,
            'topupRequests' => $walletData['topupRequests'],
            'transactions' => $walletData['transactions'],
        ]);
    }

    public function submitManual(ManualTopupRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $validated = $request->validated();

        $result = $this->billingService->initiateTopup(
            $tenant,
            $validated['gateway'],
            (float) $validated['amount'],
            $validated
        );

        return redirect()
            ->route('dashboard.wallet.index')
            ->with('success', $result['message']);
    }

    public function initiateUddoktaPay(UddoktaPayTopupRequest $request): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');
        $validated = $request->validated();

        $result = $this->billingService->initiateTopup(
            $tenant,
            WalletTopupRequest::GATEWAY_UDDOKTAPAY,
            (float) $validated['amount']
        );

        return redirect()->away($result['payment_url']);
    }

    public function sandbox(WalletTopupRequest $topupRequest): View|RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        if ((int) $topupRequest->tenant_id !== (int) $tenant->id) {
            abort(403);
        }

        if ($topupRequest->status !== WalletTopupRequest::STATUS_PENDING) {
            return redirect()
                ->route('dashboard.wallet.index')
                ->with('success', 'This top-up request has already been processed.');
        }

        return view('dashboard.wallet-sandbox', [
            'tenant' => $tenant,
            'topupRequest' => $topupRequest,
        ]);
    }

    public function uddoktapayCallback(Request $request, WalletTopupRequest $topupRequest): RedirectResponse
    {
        /** @var Tenant $tenant */
        $tenant = app('current_tenant');

        $updated = $this->billingService->verifyAndCompleteUddoktaPay($tenant, $topupRequest, $request->all());

        if ($updated->status === WalletTopupRequest::STATUS_APPROVED) {
            return redirect()
                ->route('dashboard.wallet.index')
                ->with('success', sprintf('৳%s সফলভাবে আপনার ওয়ালেটে যোগ হয়েছে!', number_format((float) $updated->amount, 2)));
        }

        return redirect()
            ->route('dashboard.wallet.index')
            ->with('error', 'UddoktaPay পেমেন্ট যাচাই সম্পন্ন হয়নি বা বাতিল করা হয়েছে।');
    }

    public function uddoktapayWebhook(Request $request, int $topupRequest): JsonResponse
    {
        if (! $this->uddoktaPayAdapter->verifyWebhookSignature($request)) {
            return response()->json([
                'error' => 'Invalid webhook signature.',
            ], 401);
        }

        $record = WalletTopupRequest::withoutGlobalScope('tenant')->findOrFail($topupRequest);
        $tenant = Tenant::query()->findOrFail($record->tenant_id);

        $updated = $this->billingService->verifyAndCompleteUddoktaPay($tenant, $record, $request->all());

        return response()->json([
            'status' => $updated->status,
            'trx_id' => $updated->trx_id,
        ]);
    }
}

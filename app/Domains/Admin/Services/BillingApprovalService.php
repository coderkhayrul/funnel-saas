<?php

namespace App\Domains\Admin\Services;

use App\Domains\Wallet\Services\WalletService;
use App\Models\Tenant;
use App\Models\WalletTopupRequest;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class BillingApprovalService
{
    public function __construct(
        protected WalletService $walletService
    ) {}

    public function paginateTopupRequests(?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return WalletTopupRequest::withoutGlobalScope('tenant')
            ->with('tenant.user')
            ->when($status && $status !== 'all', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    public function paginateGlobalLedger(int $perPage = 15): LengthAwarePaginator
    {
        return WalletTransaction::withoutGlobalScope('tenant')
            ->with('tenant')
            ->latest()
            ->paginate($perPage, ['*'], 'ledger_page')
            ->withQueryString();
    }

    /**
     * Atomically approve a pending top-up request and credit the merchant wallet.
     */
    public function approve(WalletTopupRequest $topupRequest, ?string $note = null): WalletTopupRequest
    {
        return DB::transaction(function () use ($topupRequest, $note): WalletTopupRequest {
            $locked = WalletTopupRequest::withoutGlobalScope('tenant')
                ->whereKey($topupRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status === WalletTopupRequest::STATUS_APPROVED) {
                throw new RuntimeException('Top-up request is already approved.');
            }

            $tenant = Tenant::query()->findOrFail($locked->tenant_id);

            $locked->update([
                'status' => WalletTopupRequest::STATUS_APPROVED,
                'admin_note' => $note ?: 'Verified & approved by Super Admin.',
            ]);

            $this->walletService->creditBalance(
                $tenant,
                (float) $locked->amount,
                sprintf('Wallet top-up approved (%s: %s)', strtoupper($locked->gateway), $locked->trx_id ?: 'N/A'),
                WalletTransaction::TYPE_TOPUP
            );

            return $locked->fresh();
        });
    }

    /**
     * Reject a pending top-up request with an audit note.
     */
    public function reject(WalletTopupRequest $topupRequest, ?string $note = null): WalletTopupRequest
    {
        return DB::transaction(function () use ($topupRequest, $note): WalletTopupRequest {
            $locked = WalletTopupRequest::withoutGlobalScope('tenant')
                ->whereKey($topupRequest->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== WalletTopupRequest::STATUS_PENDING) {
                throw new RuntimeException('Only pending top-up requests can be rejected.');
            }

            $locked->update([
                'status' => WalletTopupRequest::STATUS_REJECTED,
                'admin_note' => $note ?: 'Rejected by Super Admin.',
            ]);

            return $locked->fresh();
        });
    }
}

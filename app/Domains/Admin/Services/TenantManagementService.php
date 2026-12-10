<?php

namespace App\Domains\Admin\Services;

use App\Domains\Tenant\Middleware\IdentifyTenant;
use App\Domains\Tenant\Services\StoreOnboardingService;
use App\Domains\Wallet\Services\WalletService;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TenantManagementService
{
    public function __construct(
        protected WalletService $walletService,
        protected StoreOnboardingService $onboardingService
    ) {}

    /**
     * Search and paginate all merchant stores on the platform.
     */
    public function paginateTenants(?string $search = null, ?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        return Tenant::query()
            ->with('user')
            ->withCount(['orders', 'products', 'funnelPages'])
            ->when($search, function ($query, string $term): void {
                $query->where(function ($sub) use ($term): void {
                    $sub->where('store_name', 'like', "%{$term}%")
                        ->orWhere('subdomain', 'like', "%{$term}%")
                        ->orWhere('custom_domain', 'like', "%{$term}%")
                        ->orWhereHas('user', fn ($u) => $u->where('email', 'like', "%{$term}%")->orWhere('phone', 'like', "%{$term}%"));
                });
            })
            ->when($status === 'active', fn ($q) => $q->where('is_active', true))
            ->when($status === 'suspended', fn ($q) => $q->where('is_active', false))
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Toggle a store's active status and purge Redis host cache.
     */
    public function toggleStatus(Tenant $tenant): Tenant
    {
        DB::transaction(function () use ($tenant): void {
            $tenant->update(['is_active' => ! $tenant->is_active]);
        });

        IdentifyTenant::forgetHostCache($tenant);

        return $tenant->fresh();
    }

    /**
     * Customize the per-order fee for a merchant store.
     */
    public function updateOrderFee(Tenant $tenant, float $fee): Tenant
    {
        DB::transaction(function () use ($tenant, $fee): void {
            $tenant->update(['per_order_fee' => number_format(max(0, $fee), 2, '.', '')]);
        });

        IdentifyTenant::forgetHostCache($tenant);

        return $tenant->fresh();
    }

    /**
     * Manually credit or debit a tenant's wallet balance via WalletService.
     */
    public function adjustWallet(Tenant $tenant, string $direction, float $amount, string $description): WalletTransaction
    {
        Log::warning('Admin manual wallet adjustment executed', [
            'admin_id' => Auth::id(),
            'tenant_id' => $tenant->id,
            'direction' => $direction,
            'amount' => $amount,
            'description' => $description,
            'ip' => request()->ip(),
            'timestamp' => now()->toIso8601String(),
        ]);

        if ($direction === 'debit') {
            return $this->walletService->debit(
                $tenant,
                $amount,
                'Admin adjustment: ' . $description,
                WalletTransaction::TYPE_ADJUSTMENT
            );
        }

        return $this->walletService->creditBalance(
            $tenant,
            $amount,
            'Admin adjustment: ' . $description,
            WalletTransaction::TYPE_ADJUSTMENT
        );
    }

    /**
     * Safely impersonate a merchant store owner and return the target dashboard URL.
     */
    public function loginAsTenant(Tenant $tenant, User $superAdmin, Request $request): string
    {
        $tenant->loadMissing('owner');

        $centralDomain = strtolower((string) config('app.central_domain', 'funnel-saas.test'));
        $scheme = $request->getScheme();
        $port = $request->getPort();
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

        session()->put('impersonator_id', $superAdmin->id);
        session()->put('impersonator_return_url', "{$scheme}://{$centralDomain}{$portSuffix}/admin/tenants");

        Log::warning('Admin impersonation started', [
            'admin_id' => $superAdmin->id,
            'target_tenant_id' => $tenant->id,
            'target_subdomain' => $tenant->subdomain,
            'ip' => $request->ip(),
            'timestamp' => now()->toIso8601String(),
        ]);

        if ($tenant->owner) {
            Auth::login($tenant->owner);
        } else {
            Auth::loginUsingId($tenant->user_id);
        }

        session()->save();

        return "{$scheme}://{$tenant->subdomain}.{$centralDomain}{$portSuffix}/dashboard";
    }

    /**
     * Restore the Super Admin session after impersonation and return the central admin URL.
     */
    public function leaveImpersonation(Request $request): string
    {
        $impersonatorId = session()->pull('impersonator_id');
        $returnUrl = session()->pull('impersonator_return_url');

        if ($impersonatorId) {
            Log::warning('Admin impersonation ended', [
                'admin_id' => $impersonatorId,
                'ip' => $request->ip(),
                'timestamp' => now()->toIso8601String(),
            ]);

            $superAdmin = User::query()
                ->where('id', $impersonatorId)
                ->where('is_super_admin', true)
                ->first();

            if ($superAdmin) {
                Auth::login($superAdmin);
            }
        }

        session()->save();

        if (is_string($returnUrl) && $returnUrl !== '') {
            return $returnUrl;
        }

        $centralDomain = strtolower((string) config('app.central_domain', 'funnel-saas.test'));
        $scheme = $request->getScheme();
        $port = $request->getPort();
        $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

        return "{$scheme}://{$centralDomain}{$portSuffix}/admin/tenants";
    }
}

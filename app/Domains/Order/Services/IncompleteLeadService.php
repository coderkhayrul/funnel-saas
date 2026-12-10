<?php

namespace App\Domains\Order\Services;

use App\Models\IncompleteLead;
use App\Models\Tenant;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class IncompleteLeadService
{
    /**
     * Capture or update an abandoned lead for the active tenant session or phone number.
     *
     * @param  array<string, mixed>  $data
     */
    public function captureOrUpdate(Tenant $tenant, array $data, string $sessionId): IncompleteLead
    {
        $phone = $this->normalizePhone((string) $data['phone']);

        return DB::transaction(function () use ($tenant, $data, $sessionId, $phone): IncompleteLead {
            $existing = IncompleteLead::query()
                ->where('tenant_id', $tenant->id)
                ->where('status', '!=', IncompleteLead::STATUS_CONVERTED)
                ->where(function ($query) use ($sessionId, $phone): void {
                    $query->where('session_id', $sessionId)
                        ->orWhere('customer_phone', $phone);
                })
                ->latest()
                ->first();

            $payload = [
                'tenant_id' => $tenant->id,
                'funnel_page_id' => ! empty($data['funnel_page_id']) ? (int) $data['funnel_page_id'] : ($existing?->funnel_page_id),
                'session_id' => $sessionId,
                'customer_name' => isset($data['name']) ? trim((string) $data['name']) : ($existing?->customer_name),
                'customer_phone' => $phone,
                'customer_address' => isset($data['address']) ? trim((string) $data['address']) : ($existing?->customer_address),
                'cart_snapshot' => $data['cart'] ?? $existing?->cart_snapshot,
            ];

            if ($existing) {
                $existing->forceFill($payload)->save();

                return $existing->fresh();
            }

            return IncompleteLead::forceCreate(array_merge($payload, [
                'status' => IncompleteLead::STATUS_ABANDONED,
            ]));
        });
    }

    /**
     * Paginate leads for the merchant dashboard filtered by tab status.
     */
    public function paginateForTenant(
        Tenant $tenant,
        string $statusTab = 'abandoned',
        ?string $search = null,
        int $perPage = 15
    ): LengthAwarePaginator {
        $statuses = match ($statusTab) {
            'called' => [IncompleteLead::STATUS_CALLED, IncompleteLead::STATUS_CONTACTED],
            'converted' => [IncompleteLead::STATUS_CONVERTED],
            default => [IncompleteLead::STATUS_ABANDONED, IncompleteLead::STATUS_INCOMPLETE],
        };

        return IncompleteLead::query()
            ->with('funnelPage.product')
            ->where('tenant_id', $tenant->id)
            ->whereIn('status', $statuses)
            ->when($search, function ($query, string $term): void {
                $query->where(function ($sub) use ($term): void {
                    $sub->where('customer_name', 'like', "%{$term}%")
                        ->orWhere('customer_phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get lead counts grouped by dashboard tabs.
     *
     * @return array<string, int>
     */
    public function statusCounts(Tenant $tenant): array
    {
        return [
            'abandoned' => IncompleteLead::query()
                ->where('tenant_id', $tenant->id)
                ->whereIn('status', [IncompleteLead::STATUS_ABANDONED, IncompleteLead::STATUS_INCOMPLETE])
                ->count(),
            'called' => IncompleteLead::query()
                ->where('tenant_id', $tenant->id)
                ->whereIn('status', [IncompleteLead::STATUS_CALLED, IncompleteLead::STATUS_CONTACTED])
                ->count(),
            'converted' => IncompleteLead::query()
                ->where('tenant_id', $tenant->id)
                ->where('status', IncompleteLead::STATUS_CONVERTED)
                ->count(),
        ];
    }

    /**
     * Mark a lead as called by the merchant's team.
     */
    public function markAsCalled(IncompleteLead $lead): IncompleteLead
    {
        $lead->update(['status' => IncompleteLead::STATUS_CALLED]);

        return $lead->fresh();
    }

    /**
     * Mark any open leads matching the session or phone number as converted.
     */
    public function markConvertedBySessionOrPhone(Tenant $tenant, string $sessionId, string $phone): void
    {
        $normalized = $this->normalizePhone($phone);

        IncompleteLead::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', '!=', IncompleteLead::STATUS_CONVERTED)
            ->where(function ($query) use ($sessionId, $normalized): void {
                $query->where('session_id', $sessionId)
                    ->orWhere('customer_phone', $normalized);
            })
            ->update(['status' => IncompleteLead::STATUS_CONVERTED]);
    }

    /**
     * Normalize Bangladeshi phone numbers to 11-digit 01XXXXXXXXX format.
     */
    public function normalizePhone(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone) ?? '';

        if (str_starts_with($digits, '8801') && strlen($digits) === 13) {
            return substr($digits, 2);
        }

        return $digits ?: trim($phone);
    }
}

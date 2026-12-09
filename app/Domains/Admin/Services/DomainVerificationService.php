<?php

namespace App\Domains\Admin\Services;

use App\Domains\Tenant\Middleware\IdentifyTenant;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DomainVerificationService
{
    /**
     * List all stores that have configured a custom domain.
     *
     * @return Collection<int, Tenant>
     */
    public function listCustomDomainRequests(): Collection
    {
        return Tenant::query()
            ->with('user')
            ->whereNotNull('custom_domain')
            ->where('custom_domain', '!=', '')
            ->orderByRaw("CASE WHEN custom_domain_status = 'pending' THEN 0 ELSE 1 END")
            ->latest('updated_at')
            ->get();
    }

    /**
     * Save or clear a merchant's custom domain request and purge host caches.
     */
    public function submitMerchantDomain(Tenant $tenant, ?string $rawDomain): Tenant
    {
        $normalized = $this->normalizeDomain((string) $rawDomain);

        DB::transaction(function () use ($tenant, $normalized): void {
            $tenant->update([
                'custom_domain' => $normalized ?: null,
                'custom_domain_status' => $normalized ? 'pending' : null,
                'custom_domain_verified_at' => null,
            ]);
        });

        IdentifyTenant::forgetHostCache($tenant);

        return $tenant->fresh();
    }

    /**
     * Check DNS A/CNAME records for a merchant's custom domain and optionally activate it.
     *
     * @return array{dns_valid: bool, records: array<int, string>, activated: bool, message: string}
     */
    public function verifyDnsAndActivate(Tenant $tenant, bool $forceActivate = false): array
    {
        $domain = $this->normalizeDomain((string) $tenant->custom_domain);
        if ($domain === '') {
            return [
                'dns_valid' => false,
                'records' => [],
                'activated' => false,
                'message' => 'No custom domain is set for this store.',
            ];
        }

        $records = $this->lookupDnsTargets($domain);
        $dnsValid = $records !== [];

        if ($dnsValid || $forceActivate) {
            DB::transaction(function () use ($tenant): void {
                $tenant->update([
                    'custom_domain_status' => 'active',
                    'custom_domain_verified_at' => now(),
                ]);
            });

            IdentifyTenant::forgetHostCache($tenant);

            return [
                'dns_valid' => $dnsValid,
                'records' => $records,
                'activated' => true,
                'message' => $dnsValid
                    ? sprintf('DNS verified (%s) and custom domain %s activated!', implode(', ', $records), $domain)
                    : sprintf('Custom domain %s activated (force override for local/proxied DNS).', $domain),
            ];
        }

        return [
            'dns_valid' => false,
            'records' => [],
            'activated' => false,
            'message' => sprintf('No A or CNAME DNS records detected yet for %s. Ask the merchant to point DNS or use Force Activate.', $domain),
        ];
    }

    public function deactivateDomain(Tenant $tenant): Tenant
    {
        DB::transaction(function () use ($tenant): void {
            $tenant->update([
                'custom_domain_status' => 'pending',
                'custom_domain_verified_at' => null,
            ]);
        });

        IdentifyTenant::forgetHostCache($tenant);

        return $tenant->fresh();
    }

    /**
     * @return array<int, string>
     */
    protected function lookupDnsTargets(string $domain): array
    {
        $targets = [];

        $aRecords = @dns_get_record($domain, DNS_A);
        if (is_array($aRecords)) {
            foreach ($aRecords as $record) {
                if (! empty($record['ip'])) {
                    $targets[] = 'A:' . $record['ip'];
                }
            }
        }

        $cnameRecords = @dns_get_record($domain, DNS_CNAME);
        if (is_array($cnameRecords)) {
            foreach ($cnameRecords as $record) {
                if (! empty($record['target'])) {
                    $targets[] = 'CNAME:' . $record['target'];
                }
            }
        }

        return $targets;
    }

    public function normalizeDomain(string $domain): string
    {
        $clean = strtolower(trim($domain));
        $clean = preg_replace('#^https?://#', '', $clean) ?? '';
        $clean = explode('/', $clean)[0];
        $clean = explode(':', $clean)[0];

        return Str::startsWith($clean, 'www.') ? Str::after($clean, 'www.') : $clean;
    }
}

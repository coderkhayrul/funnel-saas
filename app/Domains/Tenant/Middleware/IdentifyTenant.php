<?php

namespace App\Domains\Tenant\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    /**
     * Resolve the active tenant from the request host and bind it to the container.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $rawHeaderHost = strtolower(trim((string) $request->headers->get('host', '')));
        $headerHostWithoutPort = (string) preg_replace('/:\d+$/', '', $rawHeaderHost);

        if ($headerHostWithoutPort !== '' && (strlen($headerHostWithoutPort) > 255 || ! preg_match('/^[a-z0-9.-]+$/', $headerHostWithoutPort))) {
            abort(400, 'Invalid host header.');
        }

        $host = strtolower(trim($request->getHost()));

        if ($host === '' || strlen($host) > 255 || ! preg_match('/^[a-z0-9.-]+$/', $host)) {
            abort(400, 'Invalid host header.');
        }

        $centralDomains = static::centralDomains();

        $this->configureSessionDomain($host, $centralDomains);

        if ($this->isCentralDomain($host, $centralDomains)) {
            app()->forgetInstance('current_tenant');
            view()->share('currentTenant', null);

            return $next($request);
        }

        $tenant = $this->resolveAndCacheTenant($host, $centralDomains);

        if (! $tenant instanceof Tenant) {
            abort(404, 'Store not found.');
        }

        app()->instance('current_tenant', $tenant);
        view()->share('currentTenant', $tenant);

        return $next($request);
    }

    /**
     * Resolve the tenant from Redis cache (stored as raw attributes array for
     * Laravel 13 serializable_classes=false safety) or fall back to database.
     * Never caches null or inactive tenant lookups.
     *
     * @param  array<int, string>  $centralDomains
     */
    protected function resolveAndCacheTenant(string $host, array $centralDomains): ?Tenant
    {
        $cacheKey = "tenant_host_{$host}";
        $cached = Cache::get($cacheKey);

        if (is_array($cached) && ! empty($cached['id'])) {
            $tenant = (new Tenant())->newFromBuilder($cached);

            if ($tenant->is_active) {
                return $tenant;
            }
        }

        if ($cached !== null) {
            Cache::forget($cacheKey);
        }

        $tenant = $this->resolveTenantByHost($host, $centralDomains);

        if ($tenant instanceof Tenant && $tenant->is_active) {
            Cache::put($cacheKey, $tenant->getAttributes(), now()->addHour());
        }

        return $tenant;
    }

    /**
     * Get all recognized central SaaS domains.
     *
     * @return array<int, string>
     */
    public static function centralDomains(): array
    {
        return array_values(array_unique(array_filter([
            strtolower((string) config('app.central_domain', 'funnel-saas.test')),
            'funnel-saas.test',
            'funnel-saas.localhost',
        ])));
    }

    /**
     * Determine the active central domain for the given request host.
     */
    public static function matchCentralDomainForHost(string $host): ?string
    {
        $host = strtolower($host);

        foreach (static::centralDomains() as $domain) {
            if ($host === $domain || $host === "www.{$domain}" || Str::endsWith($host, ".{$domain}")) {
                return $domain;
            }
        }

        return null;
    }

    /**
     * Share the session cookie across the active central domain and its subdomains,
     * while keeping custom domains isolated to their own host.
     *
     * @param  array<int, string>  $centralDomains
     */
    protected function configureSessionDomain(string $host, array $centralDomains): void
    {
        foreach ($centralDomains as $centralDomain) {
            if (
                str_contains($centralDomain, '.')
                && ($host === $centralDomain || Str::endsWith($host, ".{$centralDomain}"))
            ) {
                config(['session.domain' => ".{$centralDomain}"]);

                return;
            }
        }

        config(['session.domain' => null]);
    }

    /**
     * Determine whether the request targets a central SaaS domain.
     *
     * @param  array<int, string>  $centralDomains
     */
    protected function isCentralDomain(string $host, array $centralDomains): bool
    {
        foreach ($centralDomains as $centralDomain) {
            if ($host === $centralDomain || $host === "www.{$centralDomain}") {
                return true;
            }
        }

        if ($host === '127.0.0.1') {
            return true;
        }

        return $host === 'localhost' && ! in_array('localhost', $centralDomains, true);
    }

    /**
     * Look up a tenant by central subdomain or custom domain.
     *
     * @param  array<int, string>  $centralDomains
     */
    protected function resolveTenantByHost(string $host, array $centralDomains): ?Tenant
    {
        foreach ($centralDomains as $centralDomain) {
            $subdomainSuffix = ".{$centralDomain}";

            if (Str::endsWith($host, $subdomainSuffix)) {
                $subdomain = Str::beforeLast($host, $subdomainSuffix);

                if ($subdomain === '' || $subdomain === 'www' || str_contains($subdomain, '.')) {
                    return null;
                }

                return Tenant::query()->where('subdomain', $subdomain)->first();
            }
        }

        $bareHost = Str::startsWith($host, 'www.') ? Str::after($host, 'www.') : $host;

        return Tenant::query()
            ->where(function ($query) use ($host, $bareHost): void {
                $query->where('custom_domain', $host)
                    ->orWhere('custom_domain', $bareHost);
            })
            ->where(function ($query): void {
                $query->whereNull('custom_domain_status')
                    ->orWhere('custom_domain_status', 'active');
            })
            ->first();
    }

    /**
     * Clear cached host mappings for a given tenant.
     */
    public static function forgetHostCache(Tenant $tenant): void
    {
        if ($tenant->subdomain) {
            $subdomain = strtolower($tenant->subdomain);

            foreach (static::centralDomains() as $centralDomain) {
                Cache::forget("tenant_host_{$subdomain}.{$centralDomain}");
            }
        }

        if ($tenant->custom_domain) {
            $customDomain = strtolower($tenant->custom_domain);
            Cache::forget("tenant_host_{$customDomain}");
            Cache::forget("tenant_host_www.{$customDomain}");
        }
    }
}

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
        $host = strtolower($request->getHost());
        $centralDomain = strtolower((string) config('app.central_domain', 'funnel-saas.localhost'));

        $this->configureSessionDomain($host, $centralDomain);

        if ($this->isCentralDomain($host, $centralDomain)) {
            return $next($request);
        }

        $tenant = Cache::remember(
            "tenant_host_{$host}",
            now()->addHour(),
            fn (): ?Tenant => $this->resolveTenantByHost($host, $centralDomain)
        );

        if (! $tenant instanceof Tenant) {
            abort(404, 'Store not found.');
        }

        app()->instance('current_tenant', $tenant);
        view()->share('currentTenant', $tenant);

        return $next($request);
    }

    /**
     * Share the session cookie across the central domain and its subdomains,
     * while keeping custom domains isolated to their own host.
     */
    protected function configureSessionDomain(string $host, string $centralDomain): void
    {
        if (
            str_contains($centralDomain, '.')
            && ($host === $centralDomain || Str::endsWith($host, ".{$centralDomain}"))
        ) {
            config(['session.domain' => ".{$centralDomain}"]);

            return;
        }

        config(['session.domain' => null]);
    }

    /**
     * Determine whether the request targets the central SaaS domain.
     */
    protected function isCentralDomain(string $host, string $centralDomain): bool
    {
        if ($host === $centralDomain || $host === "www.{$centralDomain}") {
            return true;
        }

        if ($host === '127.0.0.1') {
            return true;
        }

        return $host === 'localhost' && $centralDomain !== 'localhost';
    }

    /**
     * Look up a tenant by central subdomain or custom domain.
     */
    protected function resolveTenantByHost(string $host, string $centralDomain): ?Tenant
    {
        $subdomainSuffix = ".{$centralDomain}";

        if (Str::endsWith($host, $subdomainSuffix)) {
            $subdomain = Str::beforeLast($host, $subdomainSuffix);

            if ($subdomain === '' || $subdomain === 'www' || str_contains($subdomain, '.')) {
                return null;
            }

            return Tenant::query()->where('subdomain', $subdomain)->first();
        }

        $bareHost = Str::startsWith($host, 'www.') ? Str::after($host, 'www.') : $host;

        return Tenant::query()
            ->where('custom_domain', $host)
            ->orWhere('custom_domain', $bareHost)
            ->first();
    }

    /**
     * Clear cached host mappings for a given tenant.
     */
    public static function forgetHostCache(Tenant $tenant): void
    {
        $centralDomain = strtolower((string) config('app.central_domain', 'funnel-saas.localhost'));

        if ($tenant->subdomain) {
            Cache::forget('tenant_host_' . strtolower($tenant->subdomain) . '.' . $centralDomain);
        }

        if ($tenant->custom_domain) {
            $customDomain = strtolower($tenant->custom_domain);
            Cache::forget("tenant_host_{$customDomain}");
            Cache::forget("tenant_host_www.{$customDomain}");
        }
    }
}

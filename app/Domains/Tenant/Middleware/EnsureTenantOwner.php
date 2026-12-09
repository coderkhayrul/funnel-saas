<?php

namespace App\Domains\Tenant\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantOwner
{
    /**
     * Ensure /dashboard/* routes only load on a valid tenant subdomain for its authenticated owner.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! app()->bound('current_tenant')) {
            abort(404);
        }

        $tenant = app('current_tenant');

        if (! $tenant instanceof Tenant) {
            abort(404);
        }

        $host = strtolower($request->getHost());
        $subdomain = strtolower($tenant->subdomain);
        $matchedCentralDomain = null;

        foreach (IdentifyTenant::centralDomains() as $centralDomain) {
            if ($host === "{$subdomain}.{$centralDomain}") {
                $matchedCentralDomain = $centralDomain;
                break;
            }
        }

        if ($matchedCentralDomain === null) {
            abort(404);
        }

        if (! Auth::check()) {
            $scheme = $request->getScheme();
            $port = $request->getPort();
            $portSuffix = ($port && ! in_array($port, [80, 443], true)) ? ":{$port}" : '';

            return redirect()->guest("{$scheme}://{$matchedCentralDomain}{$portSuffix}/login");
        }

        if ((int) $tenant->user_id !== (int) $request->user()->id) {
            abort(403, 'You do not have permission to access this store dashboard.');
        }

        return $next($request);
    }
}

<?php

namespace App\Domains\Tenant\Middleware;

use App\Models\Tenant;
use App\Models\TenantStaff;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantOwner
{
    /**
     * Ensure /dashboard/* routes only load on a valid tenant subdomain for its owner or assigned staff.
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

        $user = $request->user();
        $isOwner = (int) $tenant->user_id === (int) $user->id;

        if ($isOwner) {
            view()->share('tenantPermissions', array_keys(TenantStaff::AVAILABLE_PERMISSIONS));

            return $next($request);
        }

        $staff = TenantStaff::withoutGlobalScope('tenant')
            ->where('tenant_id', $tenant->id)
            ->where('user_id', $user->id)
            ->first();

        if (! $staff) {
            abort(403, 'You do not have permission to access this store dashboard.');
        }

        view()->share('tenantPermissions', $staff->permissions ?? []);

        return $next($request);
    }
}

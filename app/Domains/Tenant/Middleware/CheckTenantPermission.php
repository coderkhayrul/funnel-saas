<?php

namespace App\Domains\Tenant\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTenantPermission
{
    /**
     * Enforce granular RBAC permission for the authenticated store owner or staff member.
     */
    public function handle(Request $request, Closure $next, string $permission): Response
    {
        $tenant = app()->bound('current_tenant') ? app('current_tenant') : null;
        $user = $request->user();

        if (! $tenant instanceof Tenant || ! $user) {
            abort(403, 'Unauthorized.');
        }

        if ($permission === 'owner_only') {
            if ((int) $tenant->user_id !== (int) $user->id) {
                abort(403, 'Only the store owner can access this section.');
            }

            return $next($request);
        }

        if (! $user->hasTenantPermission($tenant, $permission)) {
            abort(403, 'You do not have permission to access this section.');
        }

        return $next($request);
    }
}

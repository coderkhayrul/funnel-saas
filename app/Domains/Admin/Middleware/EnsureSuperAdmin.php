<?php

namespace App\Domains\Admin\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Strictly isolate /admin/* routes to the central SaaS domain and Super Admin users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->bound('current_tenant')) {
            abort(404);
        }

        if (! Auth::check()) {
            return redirect()->guest(route('login'));
        }

        if (! $request->user()?->is_super_admin) {
            abort(403, 'Super Admin privileges required.');
        }

        return $next($request);
    }
}

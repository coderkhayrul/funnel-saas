<?php

namespace App\Domains\Admin\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSuperAdmin
{
    /**
     * Strictly isolate /admin/* routes to the central SaaS domain and Super Admin users.
     * Automatically restores an impersonating Super Admin when returning to the central admin panel.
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
            if (session()->has('impersonator_id')) {
                $impersonatorId = session()->pull('impersonator_id');
                session()->forget('impersonator_return_url');

                $superAdmin = User::query()
                    ->where('id', $impersonatorId)
                    ->where('is_super_admin', true)
                    ->first();

                if ($superAdmin) {
                    Auth::login($superAdmin);
                    $request->setUserResolver(fn (): User => $superAdmin);
                    session()->save();

                    return $next($request);
                }
            }

            abort(403, 'Super Admin privileges required.');
        }

        return $next($request);
    }
}

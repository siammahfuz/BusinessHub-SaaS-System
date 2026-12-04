<?php

namespace App\Http\Middleware;

use App\Support\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSubscriptionActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $tenant = app(TenantManager::class)->tenant();

        if (! $tenant) {
            return redirect()->route('login');
        }

        $hasAccess = $tenant->isActive();

        if (! $hasAccess) {
            if ($request->routeIs('billing.*') || $request->routeIs('support.*') || $request->routeIs('notifications.*') || $request->routeIs('profile.*')) {
                return $next($request);
            }

            return redirect()->route('tenant.billing.plans')
                ->with('warning', 'Your subscription has expired. Renew your plan to regain full access to your workspace.');
        }

        return $next($request);
    }
}

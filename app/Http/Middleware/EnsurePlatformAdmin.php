<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlatformAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user || ! $user->isPlatformUser()) {
            abort(403, 'Platform access only.');
        }

        if (! $user->isSuperAdmin() && ! $user->hasAnyPermission([
            'platform.tenants.view', 'platform.users.view', 'platform.plans.manage',
            'platform.billing.view', 'platform.support.manage', 'platform.cms.manage',
            'platform.reports.view', 'platform.settings.manage', 'platform.subscriptions.view',
        ])) {
            abort(403, 'You do not have platform administration permissions.');
        }

        return $next($request);
    }
}

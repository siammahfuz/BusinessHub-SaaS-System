<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(protected TenantManager $tenants) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $tenant = null;

        if ($user->isSuperAdmin() && $request->session()->has('admin_tenant_id')) {
            $tenant = Tenant::find($request->session()->get('admin_tenant_id'));
        } elseif ($user->tenant_id) {
            $tenant = $user->tenant;
        }

        if (! $tenant) {
            if ($user->isPlatformUser()) {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'No workspace is associated with your account.');
        }

        if (! $user->canAccessTenant($tenant)) {
            abort(403, 'You do not have access to this workspace.');
        }

        if ($user->status !== 'active') {
            abort(403, 'Your account has been deactivated. Contact your business administrator.');
        }

        if ($tenant->isSuspended()) {
            return response()->view('errors.tenant-suspended', ['tenant' => $tenant], 403);
        }

        $this->tenants->setTenant($tenant);
        view()->share('tenant', $tenant);
        view()->share('currentTenant', $tenant);

        config([
            'app.timezone' => $tenant->timezone ?: config('app.timezone'),
            'businesshub.tenant_currency' => $tenant->currency,
        ]);
        date_default_timezone_set($tenant->timezone ?: config('app.timezone'));

        return $next($request);
    }
}

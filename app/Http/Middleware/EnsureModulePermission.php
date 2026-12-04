<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureModulePermission
{
    /**
     * Derive the required permission from the current route action, with a
     * fallback to the module's "manage" permission. Permissions are always
     * enforced server-side regardless of what the UI renders.
     */
    public function handle(Request $request, Closure $next, string $module): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $segment = str($request->route()?->getName() ?? '')->afterLast('.')->toString();

        $action = match ($segment) {
            'index', 'show', 'export', 'print', 'invoice' => 'view',
            'create', 'store', 'import', 'return' => 'create',
            'edit', 'update' => 'update',
            'destroy' => 'delete',
            'payment' => 'payment',
            'reply', 'close' => 'create',
            default => 'view',
        };

        $permission = "{$module}.{$action}";

        if (! $user->hasPermission($permission) && ! $user->hasPermission("{$module}.manage")) {
            abort(403, 'You do not have permission to perform this action.');
        }

        return $next($request);
    }
}

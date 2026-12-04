<?php

use App\Exceptions\PlanLimitReachedException;
use App\Http\Middleware\EnsureModulePermission;
use App\Http\Middleware\EnsurePermission;
use App\Http\Middleware\EnsurePlatformAdmin;
use App\Http\Middleware\EnsureSubscriptionActive;
use App\Http\Middleware\ResolveTenant;
use App\Http\Middleware\SecurityHeaders;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(SecurityHeaders::class);

        $middleware->alias([
            'tenant' => ResolveTenant::class,
            'subscription' => EnsureSubscriptionActive::class,
            'platform' => EnsurePlatformAdmin::class,
            'permission' => EnsurePermission::class,
            'module' => EnsureModulePermission::class,
        ]);

        $middleware->validateCsrfTokens(except: ['webhooks/*']);

        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('dashboard'));

        // Run tenant resolution before route-model binding so global tenant
        // scopes apply to implicit bindings (prevents cross-tenant IDOR).
        $middleware->prependToPriorityList(
            SubstituteBindings::class,
            ResolveTenant::class
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        $exceptions->render(function (PlanLimitReachedException $e, Request $request) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage(), 'metric' => $e->metric], 422);
            }

            return back()->withInput()->with('upgrade_required', $e->getMessage());
        });
    })->create();

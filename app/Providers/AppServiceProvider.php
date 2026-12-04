<?php

namespace App\Providers;

use App\Models\Payment;
use App\Models\SupportTicket;
use App\Models\SystemSetting;
use App\Models\User;
use App\Support\AccessControl;
use App\Support\Tenancy\TenantManager;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(TenantManager::class, fn () => new TenantManager);
    }

    public function boot(): void
    {
        Schema::defaultStringLength(191);
        Paginator::useBootstrapFive();

        Gate::before(function (User $user) {
            return $user->isSuperAdmin() ? true : null;
        });

        foreach (AccessControl::allPermissions() as $permission) {
            Gate::define($permission, fn (User $user) => $user->hasPermission($permission));
        }

        Blade::if('permission', fn (string $permission) => auth()->check() && auth()->user()->hasPermission($permission));
        Blade::if('role', fn (string $role) => auth()->check() && auth()->user()->hasRole($role));

        View::composer(['layouts.tenant', 'layouts.admin', 'layouts.auth', 'layouts.public'], function ($view) {
            $platformName = SystemSetting::get('platform_name', config('businesshub.name'));
            $platformLogo = SystemSetting::get('platform_logo');

            $view->with([
                'platformName' => $platformName,
                'platformLogo' => $platformLogo,
                'supportEmail' => SystemSetting::get('support_email', config('businesshub.support_email')),
            ]);
        });

        View::composer(['layouts.admin'], function ($view) {
            $user = auth()->user();

            if ($user && $user->isPlatformUser()) {
                $view->with([
                    'pendingPaymentsCount' => Payment::where('status', 'pending')->count(),
                    'openTicketsCount' => SupportTicket::whereIn('status', ['open', 'in_progress'])->count(),
                ]);
            }
        });

        View::composer(['layouts.tenant'], function ($view) {
            $user = auth()->user();

            if ($user) {
                $view->with([
                    'unreadNotificationsCount' => $user->unreadNotifications()->count(),
                    'openTenantTicketsCount' => SupportTicket::where('user_id', $user->id)->whereIn('status', ['open', 'in_progress'])->count(),
                ]);
            }
        });

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}

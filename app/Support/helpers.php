<?php

use App\Models\SystemSetting;
use App\Models\Tenant;
use App\Support\Tenancy\TenantManager;
use Illuminate\Support\Carbon;

if (! function_exists('current_tenant')) {
    function current_tenant(): ?Tenant
    {
        return app(TenantManager::class)->tenant();
    }
}

if (! function_exists('platform_name')) {
    function platform_name(): string
    {
        return (string) SystemSetting::get('platform_name', config('businesshub.name'));
    }
}

if (! function_exists('format_money')) {
    function format_money(float|int|string|null $amount, ?string $symbol = null): string
    {
        $tenant = current_tenant();
        $symbol ??= $tenant?->currency_symbol ?? SystemSetting::get('currency_symbol', config('businesshub.default_currency_symbol', '$'));

        return $symbol.number_format((float) $amount, 2);
    }
}

if (! function_exists('format_date')) {
    function format_date($date, bool $withTime = false): string
    {
        if (! $date) {
            return '—';
        }

        $format = current_tenant()?->setting('date_format', 'M d, Y') ?? 'M d, Y';

        return Carbon::parse($date)->format($format.($withTime ? ' H:i' : ''));
    }
}

if (! function_exists('plan_limit_label')) {
    function plan_limit_label(?int $limit): string
    {
        return $limit === null ? 'Unlimited' : (string) $limit;
    }
}

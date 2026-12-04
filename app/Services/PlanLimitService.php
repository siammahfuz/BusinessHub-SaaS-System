<?php

namespace App\Services;

use App\Exceptions\PlanLimitReachedException;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\Warehouse;

class PlanLimitService
{
    public function plan(Tenant $tenant): ?Plan
    {
        return $tenant->activeSubscription?->plan
            ?? Plan::where('slug', config('businesshub.default_plan', 'free'))->first();
    }

    public function limit(Tenant $tenant, string $metric): ?int
    {
        return $this->plan($tenant)?->limit($metric);
    }

    public function used(Tenant $tenant, string $metric): int
    {
        return match ($metric) {
            'employees' => Employee::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
            'products' => Product::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
            'customers' => Customer::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
            'warehouses' => Warehouse::withoutGlobalScope('tenant')->where('tenant_id', $tenant->id)->count(),
            'storage' => $this->storageUsedMb($tenant),
            default => 0,
        };
    }

    public function canAdd(Tenant $tenant, string $metric): bool
    {
        $limit = $this->limit($tenant, $metric);

        if ($limit === null) {
            return true;
        }

        return $this->used($tenant, $metric) < $limit;
    }

    public function ensureCanAdd(Tenant $tenant, string $metric): void
    {
        if (! $this->canAdd($tenant, $metric)) {
            throw new PlanLimitReachedException($metric, $this->limit($tenant, $metric));
        }
    }

    public function usage(Tenant $tenant): array
    {
        $metrics = ['employees', 'products', 'customers', 'warehouses', 'storage'];
        $result = [];

        foreach ($metrics as $metric) {
            $used = $this->used($tenant, $metric);
            $limit = $this->limit($tenant, $metric);
            $result[$metric] = [
                'used' => $used,
                'limit' => $limit,
                'percent' => $limit ? min(100, (int) round(($used / max(1, $limit)) * 100)) : 0,
                'label' => ucfirst($metric),
            ];
        }

        return $result;
    }

    public function storageUsedMb(Tenant $tenant): int
    {
        $path = storage_path('app/tenants/'.$tenant->id);

        if (! is_dir($path)) {
            return 0;
        }

        $bytes = 0;

        foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($path, \FilesystemIterator::SKIP_DOTS)) as $file) {
            $bytes += $file->getSize();
        }

        return (int) ceil($bytes / 1048576);
    }
}

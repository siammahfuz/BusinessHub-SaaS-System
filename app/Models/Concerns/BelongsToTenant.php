<?php

namespace App\Models\Concerns;

use App\Models\Tenant;
use App\Support\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            $manager = app(TenantManager::class);

            if ($manager->hasTenant() && ! $manager->isBypassed()) {
                $builder->where($builder->getModel()->getTable().'.tenant_id', $manager->tenantId());
            }
        });

        static::creating(function ($model) {
            $manager = app(TenantManager::class);

            if ($manager->hasTenant() && ! $model->tenant_id) {
                $model->tenant_id = $manager->tenantId();
            }

            if (! $model->tenant_id) {
                throw new \RuntimeException('Tenant context is required to create '.class_basename($model).' records.');
            }
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function scopeForTenant(Builder $query, int|Tenant $tenant): Builder
    {
        return $query->where($this->getTable().'.tenant_id', $tenant instanceof Tenant ? $tenant->id : $tenant);
    }
}

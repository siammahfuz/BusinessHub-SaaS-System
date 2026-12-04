<?php

namespace App\Support\Tenancy;

use App\Models\Tenant;

class TenantManager
{
    protected ?Tenant $tenant = null;

    protected int $bypassDepth = 0;

    public function setTenant(?Tenant $tenant): void
    {
        $this->tenant = $tenant;
    }

    public function tenant(): ?Tenant
    {
        return $this->tenant;
    }

    public function tenantId(): ?int
    {
        return $this->tenant?->id;
    }

    public function hasTenant(): bool
    {
        return $this->tenant !== null;
    }

    public function isBypassed(): bool
    {
        return $this->bypassDepth > 0;
    }

    public function forget(): void
    {
        $this->tenant = null;
    }

    public function withoutTenant(callable $callback): mixed
    {
        $this->bypassDepth++;

        try {
            return $callback();
        } finally {
            $this->bypassDepth--;
        }
    }

    public function runFor(Tenant $tenant, callable $callback): mixed
    {
        $previous = $this->tenant;
        $this->setTenant($tenant);

        try {
            return $callback();
        } finally {
            $this->setTenant($previous);
        }
    }
}

<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Support\Tenancy\TenantManager;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class ActivityLogger
{
    public function log(string $action, ?string $description = null, ?Model $subject = null, array $properties = []): void
    {
        try {
            $user = Auth::user();
            $tenant = app(TenantManager::class)->tenant() ?? $user?->tenant;

            AuditLog::create([
                'tenant_id' => $subject?->tenant_id ?? $tenant?->id,
                'user_id' => $user?->id,
                'action' => $action,
                'description' => $description,
                'subject_type' => $subject ? $subject::class : null,
                'subject_id' => $subject?->getKey(),
                'properties' => $properties ?: null,
                'ip_address' => request()->ip(),
                'user_agent' => substr((string) request()->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}

<?php

namespace App\Models;

use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerifyEmailNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'uuid', 'tenant_id', 'name', 'email', 'phone', 'password', 'avatar', 'designation',
        'status', 'is_platform_admin', 'last_login_at', 'created_by',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_platform_admin' => 'boolean',
        'last_login_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (User $user) {
            $user->uuid ??= (string) Str::uuid();
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function isPlatformUser(): bool
    {
        return $this->tenant_id === null;
    }

    public function isSuperAdmin(): bool
    {
        if ($this->tenant_id !== null) {
            return false;
        }

        return $this->is_platform_admin
            || $this->roles()->whereNull('tenant_id')->where('slug', 'super_admin')->exists()
            || $this->hasRole('super_admin');
    }

    public function hasRole(string $slug): bool
    {
        return $this->roles->contains(fn (Role $role) => $role->slug === $slug);
    }

    public function hasAnyRole(array $slugs): bool
    {
        return $this->roles->contains(fn (Role $role) => in_array($role->slug, $slugs, true));
    }

    public function hasPermission(string $slug): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return $this->roles->contains(function (Role $role) use ($slug) {
            return $role->permissions->contains('slug', $slug);
        });
    }

    public function hasAnyPermission(array $slugs): bool
    {
        foreach ($slugs as $slug) {
            if ($this->hasPermission($slug)) {
                return true;
            }
        }

        return false;
    }

    public function isOwnerOf(Tenant $tenant): bool
    {
        return (int) $this->tenant_id === (int) $tenant->id
            && (int) $tenant->owner_id === (int) $this->id;
    }

    public function getInitialsAttribute(): string
    {
        return Str::of($this->name)->explode(' ')->take(2)->map(fn ($part) => Str::upper(Str::substr($part, 0, 1)))->implode('');
    }

    public function getFirstNameAttribute(): string
    {
        return Str::before($this->name, ' ');
    }

    public function canAccessTenant(Tenant $tenant): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        return (int) $this->tenant_id === (int) $tenant->id;
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifyEmailNotification);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }
}

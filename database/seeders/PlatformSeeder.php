<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Support\AccessControl;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PlatformSeeder extends Seeder
{
    public function run(): void
    {
        $permissionIds = Permission::pluck('id', 'slug');

        foreach (AccessControl::platformRoles() as $slug => $definition) {
            $role = Role::firstOrCreate(
                ['tenant_id' => null, 'slug' => $slug],
                ['name' => $definition['name'], 'description' => $definition['name'].' on the platform.', 'is_system' => true]
            );

            $role->permissions()->sync(
                collect($definition['permissions'])->map(fn ($permission) => $permissionIds[$permission] ?? null)->filter()->values()
            );
        }

        $admin = User::updateOrCreate(
            ['email' => 'admin@businesshub.test'],
            [
                'name' => 'Platform Administrator',
                'password' => Hash::make('password'),
                'status' => 'active',
                'is_platform_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $superAdmin = Role::whereNull('tenant_id')->where('slug', 'super_admin')->first();
        if ($superAdmin && ! $admin->roles()->whereKey($superAdmin->id)->exists()) {
            $admin->roles()->attach($superAdmin);
        }

        $support = User::updateOrCreate(
            ['email' => 'support@businesshub.test'],
            [
                'name' => 'Support Specialist',
                'password' => Hash::make('password'),
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $supportRole = Role::whereNull('tenant_id')->where('slug', 'support_staff')->first();
        if ($supportRole && ! $support->roles()->whereKey($supportRole->id)->exists()) {
            $support->roles()->attach($supportRole);
        }
    }
}

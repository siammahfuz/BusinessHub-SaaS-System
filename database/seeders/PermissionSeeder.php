<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Support\AccessControl;
use Illuminate\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Tenant and platform permission groups share some names (support,
        // settings, reports...). Merge them individually so a platform group
        // never overwrites a tenant group with the same key.
        $groupSets = [
            AccessControl::TENANT_PERMISSIONS,
            AccessControl::PLATFORM_PERMISSIONS,
        ];

        foreach ($groupSets as $groups) {
            foreach ($groups as $group => $permissions) {
                foreach ($permissions as $permission) {
                    $action = str($permission)->afterLast('.')->headline()->toString();
                    $label = str($permission)->before('.')->replace(['_', '.'], ' ')->headline().' — '.$action;

                    Permission::updateOrCreate(
                        ['slug' => $permission],
                        [
                            'name' => $label,
                            'group' => $group,
                            'description' => 'Allows a user to '.strtolower($action).' '.str_replace('_', ' ', $group).'.',
                        ]
                    );
                }
            }
        }
    }
}

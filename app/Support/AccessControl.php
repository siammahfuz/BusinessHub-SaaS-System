<?php

namespace App\Support;

class AccessControl
{
    public const TENANT_PERMISSIONS = [
        'dashboard' => ['dashboard.view'],
        'products' => ['products.view', 'products.create', 'products.update', 'products.delete'],
        'catalog' => ['catalog.manage'],
        'customers' => ['customers.view', 'customers.create', 'customers.update', 'customers.delete'],
        'suppliers' => ['suppliers.view', 'suppliers.create', 'suppliers.update', 'suppliers.delete'],
        'sales' => ['sales.view', 'sales.create', 'sales.delete', 'sales.payment'],
        'purchases' => ['purchases.view', 'purchases.create', 'purchases.delete', 'purchases.payment'],
        'inventory' => ['inventory.view', 'inventory.manage'],
        'expenses' => ['expenses.view', 'expenses.create', 'expenses.update', 'expenses.delete'],
        'finance' => ['finance.view', 'finance.manage'],
        'employees' => ['employees.view', 'employees.manage'],
        'reports' => ['reports.view'],
        'settings' => ['settings.manage'],
        'users' => ['users.manage'],
        'support' => ['support.view', 'support.create'],
        'subscription' => ['subscription.manage'],
        'audit' => ['audit.view'],
    ];

    public const PLATFORM_PERMISSIONS = [
        'tenants' => ['platform.tenants.view', 'platform.tenants.manage'],
        'users' => ['platform.users.view', 'platform.users.manage'],
        'plans' => ['platform.plans.manage'],
        'subscriptions' => ['platform.subscriptions.view', 'platform.subscriptions.manage'],
        'billing' => ['platform.billing.view', 'platform.billing.manage'],
        'coupons' => ['platform.coupons.manage'],
        'support' => ['platform.support.manage'],
        'cms' => ['platform.cms.manage'],
        'announcements' => ['platform.announcements.manage'],
        'settings' => ['platform.settings.manage'],
        'reports' => ['platform.reports.view'],
        'audit' => ['platform.audit.view'],
    ];

    public static function tenantPermissions(): array
    {
        return array_merge(...array_values(self::TENANT_PERMISSIONS));
    }

    public static function platformPermissions(): array
    {
        return array_merge(...array_values(self::PLATFORM_PERMISSIONS));
    }

    public static function allPermissions(): array
    {
        return array_merge(self::tenantPermissions(), self::platformPermissions());
    }

    public static function permissionLabels(): array
    {
        $labels = [];

        foreach (array_merge(self::TENANT_PERMISSIONS, self::PLATFORM_PERMISSIONS) as $group => $permissions) {
            foreach ($permissions as $permission) {
                $action = match (true) {
                    str_ends_with($permission, '.view') => 'View',
                    str_ends_with($permission, '.create') => 'Create',
                    str_ends_with($permission, '.update') => 'Update',
                    str_ends_with($permission, '.delete') => 'Delete',
                    str_ends_with($permission, '.manage') => 'Manage',
                    str_ends_with($permission, '.payment') => 'Record payments',
                    default => 'Access',
                };
                $labels[$permission] = $action.' '.str($group)->replace('_', ' ')->lower();
            }
        }

        return $labels;
    }

    public static function tenantRoles(): array
    {
        $all = self::tenantPermissions();

        return [
            'business_owner' => ['name' => 'Business Owner', 'permissions' => $all],
            'business_admin' => ['name' => 'Business Administrator', 'permissions' => array_values(array_diff($all, ['subscription.manage']))],
            'manager' => ['name' => 'Manager', 'permissions' => [
                'dashboard.view', 'products.view', 'catalog.manage', 'customers.view', 'customers.create', 'customers.update',
                'suppliers.view', 'sales.view', 'sales.create', 'sales.payment', 'purchases.view', 'inventory.view',
                'inventory.manage', 'reports.view', 'employees.view', 'support.view', 'support.create',
            ]],
            'accountant' => ['name' => 'Accountant', 'permissions' => [
                'dashboard.view', 'sales.view', 'purchases.view', 'expenses.view', 'expenses.create', 'expenses.update',
                'finance.view', 'finance.manage', 'reports.view', 'customers.view', 'suppliers.view', 'support.view', 'support.create',
            ]],
            'sales_manager' => ['name' => 'Sales Manager', 'permissions' => [
                'dashboard.view', 'products.view', 'customers.view', 'customers.create', 'customers.update', 'customers.delete',
                'sales.view', 'sales.create', 'sales.delete', 'sales.payment', 'reports.view', 'support.view', 'support.create',
            ]],
            'sales_staff' => ['name' => 'Sales Staff', 'permissions' => [
                'dashboard.view', 'products.view', 'customers.view', 'customers.create', 'sales.view', 'sales.create',
                'sales.payment', 'support.view', 'support.create',
            ]],
            'inventory_manager' => ['name' => 'Inventory Manager', 'permissions' => [
                'dashboard.view', 'products.view', 'products.create', 'products.update', 'products.delete', 'catalog.manage',
                'purchases.view', 'purchases.create', 'purchases.payment', 'inventory.view', 'inventory.manage',
                'suppliers.view', 'suppliers.create', 'suppliers.update', 'reports.view', 'support.view', 'support.create',
            ]],
            'employee' => ['name' => 'Employee', 'permissions' => [
                'dashboard.view', 'products.view', 'customers.view', 'sales.view', 'support.view', 'support.create',
            ]],
        ];
    }

    public static function platformRoles(): array
    {
        $all = self::platformPermissions();

        return [
            'super_admin' => ['name' => 'Super Administrator', 'permissions' => array_merge(self::allPermissions(), ['dashboard.view'])],
            'platform_admin' => ['name' => 'Platform Administrator', 'permissions' => array_values(array_diff($all, ['platform.settings.manage']))],
            'support_staff' => ['name' => 'Support Staff', 'permissions' => [
                'platform.tenants.view', 'platform.users.view', 'platform.support.manage', 'platform.announcements.manage', 'platform.cms.manage',
            ]],
            'billing_admin' => ['name' => 'Billing Administrator', 'permissions' => [
                'platform.tenants.view', 'platform.subscriptions.view', 'platform.subscriptions.manage', 'platform.billing.view',
                'platform.billing.manage', 'platform.coupons.manage', 'platform.plans.manage', 'platform.reports.view',
            ]],
        ];
    }
}

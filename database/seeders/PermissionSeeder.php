<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions for your POS system
        $permissions = [
            // User management
            'view_users',
            'create_users',
            'edit_users',
            'delete_users',

            // Product management
            'view_products',
            'create_products',
            'edit_products',
            'delete_products',

            // Category management
            'view_categories',
            'create_categories',
            'edit_categories',
            'delete_categories',

            // Brand management
            'view_brands',
            'create_brands',
            'edit_brands',
            'delete_brands',

            // Unit management
            'view_units',
            'create_units',
            'edit_units',
            'delete_units',

            // Supplier management
            'view_suppliers',
            'create_suppliers',
            'edit_suppliers',
            'delete_suppliers',

            // Customer management
            'view_customers',
            'create_customers',
            'edit_customers',
            'delete_customers',

            // Purchase management
            'view_purchases',
            'create_purchases',
            'edit_purchases',
            'delete_purchases',

            // Sales management
            'view_sales',
            'create_sales',
            'edit_sales',
            'delete_sales',
            'process_refunds',

            // Reports
            'view_reports',
            'export_reports',

            // Settings
            'manage_settings',
            'view_dashboard',

            //activity logs
            'view_activity_logs',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create Admin role with all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->syncPermissions(Permission::all());

        // Create Cashier role with limited permissions
        $cashierRole = Role::firstOrCreate(['name' => 'cashier']);
        $cashierRole->givePermissionTo([
            'view_products',
            'view_customers',
            'create_customers',
        ]);

        // Create Manager role
        $managerRole = Role::firstOrCreate(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view_products',
            'create_products',
            'edit_products',
            'view_categories',
            'create_categories',
            'edit_categories',
            'view_brands',
            'create_brands',
            'edit_brands',
            'view_suppliers',
            'create_suppliers',
            'edit_suppliers',
            'view_customers',
            'create_customers',
            'edit_customers',
            'view_purchases',
            'create_purchases',
            'edit_purchases',
            'view_sales',
            'create_sales',
            'edit_sales',
            'view_reports',
            'view_dashboard',
        ]);
    }
}

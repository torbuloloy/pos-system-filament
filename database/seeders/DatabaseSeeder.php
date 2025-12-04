<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Unit;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // -------------------------
        // Users
        // -------------------------
        User::create([
            'name' => 'Admin User',
            'email' => 'programmer@a.com',
            'password' => Hash::make('programmer'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Cashier User',
            'email' => 'cashier@example.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // -------------------------
        // Categories
        // -------------------------
        $categories = ['Cement', 'Paint', 'Nails', 'Plumbing', 'Tools', 'Electrical'];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }

        // -------------------------
        // Brand
        // -------------------------
        $brands = ['Bosch', 'Makita', 'Stanley', 'Boysen', 'Pioneer'];
        foreach ($brands as $brand) {
            Brand::create(['name' => $brand]);
        }

        // -------------------------
        // Unit
        // -------------------------
        $units = ['pcs', 'box', 'bag', 'liter', 'gallon', 'kilo'];
        foreach ($units as $unit) {
            Unit::create(['name' => $unit]);
        }

        // -------------------------
        // Suppliers
        // -------------------------
        $suppliers = [
            ['name' => 'ABC Hardware Supplies', 'contact_person' => 'John Doe', 'phone' => '09171234567', 'email' => 'abc@supplier.com', 'address' => '123 Main St'],
            ['name' => 'XYZ Builders', 'contact_person' => 'Jane Smith', 'phone' => '09179876543', 'email' => 'xyz@supplier.com', 'address' => '456 Market Ave'],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // -------------------------
        // Customers
        // -------------------------
        $customers = [
            ['name' => 'Hardware Store One', 'phone' => '09170000001', 'address' => '789 Oak St'],
            ['name' => 'Hardware Store Two', 'phone' => '09170000002', 'address' => '321 Pine Rd'],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // -------------------------
        // Products
        // -------------------------
        $products = [
            [
                'name' => 'Cement Bag 50kg',
                'sku' => 'CEM-001',
                'category_id' => 1, // Cement
                'brand_id' => 4, // Boysen
                'unit_id' => 1, // pcs
                'cost_price' => 250.00,
                'selling_price' => 300.00,
                'stock' => 50,
                'reorder_level' => 10
            ],
            [
                'name' => 'Electric Drill',
                'sku' => 'DRL-001',
                'category_id' => 6, // Tools
                'brand_id' => 2, // Makita
                'unit_id' => 1, // pcs
                'cost_price' => 1500.00,
                'selling_price' => 1800.00,
                'stock' => 20,
                'reorder_level' => 5
            ],
            [
                'name' => 'Paint 5L White',
                'sku' => 'PNT-001',
                'category_id' => 2, // Paint
                'brand_id' => 4, // Boysen
                'unit_id' => 4, // liter
                'cost_price' => 400.00,
                'selling_price' => 500.00,
                'stock' => 100,
                'reorder_level' => 20
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        Role::create(['name' => 'admin']);
        Role::create(['name' => 'editor']);

        Permission::create(['name' => 'create posts']);
        Permission::create(['name' => 'edit posts']);
        Permission::create(['name' => 'delete posts']);

        $admin = \App\Models\User::find(1);
        $admin->assignRole('admin');

        $this->command->info('Database seeded successfully!');
    }
}

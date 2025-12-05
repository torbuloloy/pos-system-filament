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
        // ---------------------------------------
        // Users
        // ---------------------------------------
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

        // ---------------------------------------
        // Categories
        // ---------------------------------------
        $categories = ['Cement', 'Paint', 'Nails', 'Plumbing', 'Tools', 'Electrical'];
        foreach ($categories as $category) {
            Category::create(['name' => $category]);
        }

        // ---------------------------------------
        // Brands
        // ---------------------------------------
        $brands = ['Bosch', 'Makita', 'Stanley', 'Boysen', 'Pioneer'];
        foreach ($brands as $brand) {
            Brand::create(['name' => $brand]);
        }

        // ---------------------------------------
        // Units
        // ---------------------------------------
        $units = ['pcs', 'box', 'bag', 'liter', 'gallon', 'kilo'];
        foreach ($units as $unit) {
            Unit::create(['name' => $unit]);
        }

        // ---------------------------------------
        // Suppliers
        // ---------------------------------------
        $suppliers = [
            [
                'name' => 'ABC Hardware Supplies',
                'contact_person' => 'John Doe',
                'phone' => '09171234567',
                'email' => 'abc@supplier.com',
                'address' => '123 Main St'
            ],
            [
                'name' => 'XYZ Builders',
                'contact_person' => 'Jane Smith',
                'phone' => '09179876543',
                'email' => 'xyz@supplier.com',
                'address' => '456 Market Ave'
            ],
        ];
        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }

        // ---------------------------------------
        // Customers
        // ---------------------------------------
        $customers = [
            ['name' => 'Hardware Store One', 'phone' => '09170000001', 'address' => '789 Oak St'],
            ['name' => 'Hardware Store Two', 'phone' => '09170000002', 'address' => '321 Pine Rd'],
        ];
        foreach ($customers as $customer) {
            Customer::create($customer);
        }

        // ---------------------------------------
        // Generate 2,000 Hardware Products
        // ---------------------------------------
        $baseNames = [
            'Cement Bag', 'Paint White', 'Paint Thinner', 'Nail Assorted',
            'Hammer', 'Screwdriver', 'Drill Machine', 'GI Pipe', 'PVC Elbow',
            'Switch 2-Gang', 'Extension Cord', 'Bulb LED', 'Angle Grinder',
            'Measuring Tape', 'Chisel', 'Safety Gloves', 'Hard Hat', 'Steel Bar',
            'Marine Plywood', 'Roofing Sheet', 'Concrete Nails',
            'Sandpaper', 'Paint Brush', 'Roller Brush', 'Tile Adhesive'
        ];

        $productsToInsert = [];
        $usedSkus = [];

        for ($i = 0; $i < 2000; $i++) {

            $name = $baseNames[array_rand($baseNames)] . ' ' . rand(100, 999);

            // Generate unique SKU safely
            do {
                $sku = strtoupper(substr($name, 0, 3)) . '-' . mt_rand(10000, 99999);
            } while (in_array($sku, $usedSkus));

            $usedSkus[] = $sku;

            $productsToInsert[] = [
                'name' => $name,
                'sku' => $sku,
                'category_id' => rand(1, count($categories)),
                'brand_id' => rand(1, count($brands)),
                'unit_id' => rand(1, count($units)),
                'cost_price' => rand(20, 2000),
                'selling_price' => rand(30, 3000),
                'stock' => rand(5, 200),
                'reorder_level' => rand(5, 20),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }


        Product::insert($productsToInsert);

        // ---------------------------------------
        // Roles & Permissions
        // ---------------------------------------
        Role::create(['name' => 'admin']);
        Role::create(['name' => 'editor']);

        Permission::create(['name' => 'create posts']);
        Permission::create(['name' => 'edit posts']);
        Permission::create(['name' => 'delete posts']);

        $admin = User::find(1);
        $admin->assignRole('admin');

        $this->command->info('Database seeded successfully with 2,000 hardware products!');
    }
}

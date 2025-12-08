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
use Illuminate\Support\Facades\DB;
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
        // Units (with proper structure)
        // ---------------------------------------
        $units = [
            ['name' => 'Piece', 'abbreviation' => 'pcs', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Box', 'abbreviation' => 'box', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Bag', 'abbreviation' => 'bag', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Liter', 'abbreviation' => 'L', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Gallon', 'abbreviation' => 'gal', 'multiplier' => 3.7854, 'type' => 'both'],
            ['name' => 'Kilogram', 'abbreviation' => 'kg', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Gram', 'abbreviation' => 'g', 'multiplier' => 0.001, 'type' => 'both'],
            ['name' => 'Dozen', 'abbreviation' => 'doz', 'multiplier' => 12, 'type' => 'both'],
            ['name' => 'Pack', 'abbreviation' => 'pack', 'multiplier' => 1, 'type' => 'both'],
            ['name' => 'Roll', 'abbreviation' => 'roll', 'multiplier' => 1, 'type' => 'both'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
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

        $unitCount = count($units);
        $usedSkus = [];
        $usedBarcodes = [];

        $this->command->info('Seeding 2,000 products...');

        for ($i = 0; $i < 50; $i++) {
            $name = $baseNames[array_rand($baseNames)] . ' ' . rand(100, 999);

            // Generate unique SKU
            do {
                $sku = strtoupper(substr(str_replace(' ', '', $name), 0, 3)) . '-' . mt_rand(10000, 99999);
            } while (in_array($sku, $usedSkus));
            $usedSkus[] = $sku;

            // Generate unique barcode
            do {
                $barcode = '8' . str_pad(mt_rand(0, 999999999999), 12, '0', STR_PAD_LEFT);
            } while (in_array($barcode, $usedBarcodes));
            $usedBarcodes[] = $barcode;

            // Randomly select units
            $baseUnitId = rand(1, $unitCount);
            $purchaseUnitId = rand(1, $unitCount);
            $sellingUnitId = rand(1, $unitCount);

            $costPrice = rand(20, 2000);
            $sellingPrice = $costPrice + rand(10, 1000); // Ensure selling > cost

            $product = Product::create([
                'name' => $name,
                'sku' => $sku,
                'barcode' => $barcode,
                'category_id' => rand(1, count($categories)),
                'brand_id' => rand(1, count($brands)),
                'base_unit_id' => $baseUnitId,
                'purchase_unit_id' => $purchaseUnitId,
                'selling_unit_id' => $sellingUnitId,
                'cost_price' => $costPrice,
                'selling_price' => $sellingPrice,
                'stock' => rand(5, 200),
                'reorder_level' => rand(5, 20),
                'description' => 'High-quality hardware product for construction and maintenance.',
            ]);

            // Create pivot table entries for additional sale/purchase units
            // Add 1-3 additional units per product
            $additionalUnits = rand(1, 3);
            $usedUnitsForProduct = [$baseUnitId, $purchaseUnitId, $sellingUnitId];

            for ($j = 0; $j < $additionalUnits; $j++) {
                $unitId = rand(1, $unitCount);

                // Skip if already used for this product
                if (in_array($unitId, $usedUnitsForProduct)) {
                    continue;
                }

                $usedUnitsForProduct[] = $unitId;
                $type = rand(0, 1) ? 'sell' : 'purchase';

                DB::table('product_units')->insert([
                    'product_id' => $product->id,
                    'unit_id' => $unitId,
                    'type' => $type,
                    'multiplier' => rand(1, 100), // e.g., 1 box = 12 pieces
                    'price' => $type === 'sell' ? rand($costPrice, $sellingPrice * 2) : rand($costPrice / 2, $costPrice),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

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

        $this->command->info('✅ Database seeded successfully with 2,000 hardware products!');
        $this->command->info('✅ Product-Unit relationships created!');
    }
}

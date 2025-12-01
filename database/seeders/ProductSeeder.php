<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        Product::insert([
            [
                'name' => 'Sample Hair Oil',
                'slug' => 'sample-hair-oil',
                'sku' => 'SKU001',
                'description' => 'Nourishing hair oil for strong hair',
                'price' => 250,
                'stock' => 50,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Aloe Vera Gel',
                'slug' => 'aloe-vera-gel',
                'sku' => 'SKU002',
                'description' => 'Refreshing aloe vera gel for glowing skin',
                'price' => 150,
                'stock' => 100,
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Add more products similarly
        ]);
    }
}

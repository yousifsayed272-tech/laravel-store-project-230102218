<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Product::create([
            'name' => 'Sample Product 1',
            'price' => 29.99,
            'description' => 'This is a sample product description.',
        ]);
        
        Product::create([
            'name' => 'Sample Product 2',
            'price' => 49.99,
            'description' => 'This is another sample product description.',
        ]);
        
        Product::create([
            'name' => 'Sample Product 3',
            'price' => 19.99,
            'description' => 'Yet another sample product description.',
        ]);
    }
}

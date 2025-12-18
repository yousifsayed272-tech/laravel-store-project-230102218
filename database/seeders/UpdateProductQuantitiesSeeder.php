<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class UpdateProductQuantitiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Update all existing products to have a default quantity of 10 if they don't have one
        Product::whereNull('quantity')->orWhere('quantity', 0)->update(['quantity' => 10]);
        
        // Also ensure any products with null quantity get set to 10
        Product::where('quantity', '<=', 0)->update(['quantity' => 10]);
    }
}
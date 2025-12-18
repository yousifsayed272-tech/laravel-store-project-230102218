<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CheckProductQuantities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:check-quantities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check all product quantities';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Get all products and their quantities
        $products = DB::table('products')->select('id', 'name', 'quantity')->get();
        
        $this->info('Product Quantities:');
        $this->info('==================');
        
        foreach ($products as $product) {
            $this->line("Product ID: {$product->id}, Name: {$product->name}, Quantity: {$product->quantity}");
        }
        
        return 0;
    }
}
<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class UpdateProductQuantities extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'products:update-quantities';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update all product quantities to 10';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        // Update all products to have a quantity of 10
        DB::table('products')->update(['quantity' => 10]);
        
        $this->info('All product quantities have been updated to 10.');
        
        return 0;
    }
}
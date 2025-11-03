<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Product;

class ActiveProductsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:inactive';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Set all products as inactive';

    /**
     * Execute the console command.
     */
    public function handle()
    {

        $count = Product::where('active', true)->update(['active' => false]);


        if ($count > 0) {
            $this->info(" Successfully deactivated {$count} active products.");
        } else {
            $this->info('No active products found to deactivate.');
        }

        return 0;
    }
}

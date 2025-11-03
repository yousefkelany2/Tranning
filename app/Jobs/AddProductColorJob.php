<?php

namespace App\Jobs;

use App\Models\Color;
use App\Models\ColorProduct;
use Illuminate\Bus\Batchable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;


class AddProductColorJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels ,Batchable;

    public $productId;
    public $colorIds;

    public function __construct($productId, array $colorIds)
    {
        $this->productId = $productId;
        $this->colorIds = $colorIds;
    }

    public function handle(): void
    {
        foreach ($this->colorIds as $id) {


            ColorProduct::create([
                'product_id' => $this->productId,
                'color_id' => $id,
            ]);
        }
    }
}

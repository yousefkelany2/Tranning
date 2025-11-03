<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Productseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::insert([
            [
                'title_en' => 'Manager',
                'title_ar' => 'مدير',

                'active' => true,
                'isdefault' => false,
            ],
            [
                'title_en' => 'Assistant',
                'title_ar' => 'مساعد',

                'active' => true,
                'isdefault' => false,
            ],
        ]);

    }
}

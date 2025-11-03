<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Color::insert([
            [
                'title' => "blue",
                "code" => "#0000FF"
            ],
            [
                'title' => "yellow",
                "code" => "#FFFF00"
            ],
            [
                'title' => "purple",
                "code" => "#800080"
            ],
            [
                'title' => "orange",
                "code" => "#FFA500"
            ],
            [
                'title' => "pink",
                "code" => "#FFC0CB"
            ],
            [
                'title' => "brown",
                "code" => "#A52A2A"
            ],
            [
                'title' => "gray",
                "code" => "#808080"
            ],
            [
                'title' => "white",
                "code" => "#FFFFFF"
            ],
            [
                'title' => "cyan",
                "code" => "#00FFFF"
            ],
            [
                'title' => "magenta",
                "code" => "#FF00FF"
            ],
        ]);
    }
}

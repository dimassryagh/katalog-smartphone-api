<?php

namespace Database\Seeders;

use App\Models\Smartphone;
use Illuminate\Database\Seeder;

class SmartphoneSeeder extends Seeder
{
    public function run(): void
    {
        $smartphones = [
            ['brand' => 'Samsung', 'model' => 'Galaxy S24 Ultra', 'storage' => 512],
            ['brand' => 'Apple', 'model' => 'iPhone 15 Pro', 'storage' => 256],
            ['brand' => 'Xiaomi', 'model' => 'Xiaomi 14', 'storage' => 256],
            ['brand' => 'Google', 'model' => 'Pixel 8 Pro', 'storage' => 128],
            ['brand' => 'ASUS', 'model' => 'ROG Phone 8', 'storage' => 512],
        ];

        foreach ($smartphones as $item) {
            Smartphone::create($item);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
Use App\Models\Item;

class ItemSeeder extends Seeder
{
     public function run(): void
    {
        for ($i =0; $i < 10; $i++) {
            Item::updateOrCreate(
            [
            'name'=>'Items' . $i,
            'category_id' => ($i %3 == 0) ? 1 : 2,
        ],
        [
            'description' => 'item ' . $i . 'desc',
            'qty' => rand(1, 100),
            'price' => rand(100, 1000),
            'status' => ($i % 2 == 0) ? 1 : 0,
        ]);
            

        }
        
    }
}

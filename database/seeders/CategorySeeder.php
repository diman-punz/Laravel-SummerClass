<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
Use App\Models\Category;


class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i =0; $i < 10; $i++) {
            category::updateOrCreate(
            [
            'name'=>'category' . $i],
            ['description'=> 'category desc' .$i . 'desc',
            'status' =>($i % 2 == 0) ? 1 : 0,]);
        }
    }
}

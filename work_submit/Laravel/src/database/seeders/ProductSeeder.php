<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('products')->insert([
            'name' => 'テスト',
            'price' => '1000',
            'image_path' => 'img/category/fashion.jpg',
            'category_id' => '1',
        ]);
    }
}

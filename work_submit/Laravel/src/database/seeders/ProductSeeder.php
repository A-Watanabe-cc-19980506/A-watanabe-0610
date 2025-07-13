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
            [
                'name' => 'テストファッション商品',
                'price' => 10000,
                'image_path' => 'storage/product_images/1751884208_fashion.jpg',
                'category_id' => 1,
                'display_flg' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'テストホビー商品',
                'price' => 20000,
                'image_path' => 'storage/product_images/1751884208_fashion.jpg',
                'category_id' => 2,
                'display_flg' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'テスト書籍商品',
                'price' => 30000,
                'image_path' => 'storage/product_images/1751884208_fashion.jpg',
                'category_id' => 3,
                'display_flg' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

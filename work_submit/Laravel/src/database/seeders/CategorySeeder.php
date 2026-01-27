<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('categories')->insert([
            [
                'category' => 'ファッション',
                'category_img_path' => 'img/category/fashion.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'ホビー',
                'category_img_path' => 'img/category/toys.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => '書籍',
                'category_img_path' => 'img/category/books.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

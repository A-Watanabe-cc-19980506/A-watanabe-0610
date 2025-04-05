<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $categories = [
            [
                'category' => 'ファッション',
                'category_img_path' => '/img/category/fashion.jpg',
            ],
            [
                'category' => 'ホビー',
                'category_img_path' => '/img/category/toys.jpg',
            ],
            [
                'category' => '書籍',
                'category_img_path' => '/img/category/books.jpg',
            ]
        ];

        DB::table('categories')->insert($categories);
    }
}

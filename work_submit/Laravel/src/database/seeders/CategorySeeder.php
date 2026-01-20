<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Category::create([
            'category' => 'ファッション',
            'category_img_path' => 'img/fashion.png',
        ]);

        Category::create([
            'category' => 'ホビー',
            'category_img_path' => 'img/hobby.png',
        ]);

        Category::create([
            'category' => '書籍',
            'category_img_path' => 'img/book.png',
        ]);
    }
}

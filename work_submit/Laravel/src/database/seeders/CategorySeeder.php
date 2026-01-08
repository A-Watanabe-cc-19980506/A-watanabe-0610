<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create([
            'id' => 1,
            'category' => 'ファッション',
            'category_img_path' => 'images/categories/fashion.jpg',
        ]);

        Category::create([
            'id' => 2,
            'category' => 'ホビー',
            'category_img_path' => 'images/categories/hobby.jpg',
        ]);

        Category::create([
            'id' => 3,
            'category' => '書籍',
            'category_img_path' => 'images/categories/book.jpg',
        ]);
    }
}


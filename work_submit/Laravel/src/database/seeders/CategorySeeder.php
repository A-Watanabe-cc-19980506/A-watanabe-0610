<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            [
                'category' => 'ファッション',
                'category_img_path' => 'fashion.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => 'ホビー',
                'category_img_path' => 'toys.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'category' => '書籍',
                'category_img_path' => 'books.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

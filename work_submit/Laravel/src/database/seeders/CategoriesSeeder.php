<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */

    public function run(): void
    {
        Category::create(['category' => 'ファッション', 'category_img_path' => 'fashion.png']);
        Category::create(['category' => 'ホビー', 'category_img_path' => 'hobby.png']);
        Category::create(['category' => '書籍', 'category_img_path' => 'book.png']);
    }
}
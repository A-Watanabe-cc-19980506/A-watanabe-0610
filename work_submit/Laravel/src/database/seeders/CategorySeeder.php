<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::create([
            'category' => 'ファッション',
            'category_img_path' => 'categories/fashion.png',
        ]);

        Category::create([
            'category' => 'ホビー',
            'category_img_path' => 'categories/hobby.png',
        ]);

        Category::create([
            'category' => '書籍',
            'category_img_path' => 'categories/book.png',
        ]);
    }
}



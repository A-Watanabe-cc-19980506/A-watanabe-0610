<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name'  => 'ファッション',
                'category_img_path'  => 'img/category/fashion.jpg',
            ],
            [
                'name'  => 'ホビー',
                'category_img_path'  => 'img/category/toys.jpg',
            ],
            [
                'name'  => '書籍',
                'category_img_path'  => 'img/category/books.jpg',
            ],
        ];    
        
        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['name' => $category['name']], 
                ['category_img_path' => $category['category_img_path']]
            );
        }
    }
}

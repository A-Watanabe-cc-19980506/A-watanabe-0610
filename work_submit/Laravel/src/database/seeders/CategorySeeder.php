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
        $categories = [
            'ファッション' => 'img/category/fashion.jpg',
            'ホビー' => 'img/category/toys.jpg',
            '書籍' => 'img/category/books.jpg',
        ];

        foreach ($categories as $category => $category_img_path) {
            Category::create([
                'category' => $category,
                'category_img_path' => $category_img_path,
            ]);
        }
    }
}

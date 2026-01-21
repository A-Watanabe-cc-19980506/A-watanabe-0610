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
            'ファッション' => 'img/fashion.png',
            'ホビー' => 'img/hobby.png',
            '書籍' => 'img/book.png',
        ];

        foreach ($categories as $category => $category_img_path) {
            Category::create([
                'category' => $category,
                'category_img_path' => $category_img_path,
            ]);
        }
    }
}

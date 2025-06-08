<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Category::insert([
    [
        'category' => 'ファッション',
        'category_img_path' => 'img/category/fashion.jpg'
    ],
    [
        'category' => 'ホビー',
        'category_img_path' => 'img/category/toys.jpg'
    ],
    [
        'category' => '書籍',
        'category_img_path' => 'img/category/books.jpg'
    ],
]);
}};
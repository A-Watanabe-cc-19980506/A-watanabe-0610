<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run()
    {
        DB::table('categories')->insert([
            ['category' => 'ファッション' ,'category_img_path' => 'img/fashion.jpg'],
            ['category' => 'ホビー' , 'category_img_path' => 'img/toys.jpg'],
            ['category' => '書籍' , 'category_img_path' => 'img/books.jpg'],
        ]);
    }
}

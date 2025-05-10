<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('categories')->insert([
            'category' => 'ファッション',
            'category_img_path' => 'storage/img/category/fashion.jpg',
          ]);
        DB::table('categories')->insert([
            'category' => 'ホビー',
            'category_img_path' => 'storage/img/category/toys.jpg',
            ]);
        DB::table('categories')->insert([
            'category' => '書籍',
            'category_img_path' => 'storage/img/category/books.jpg',
        ]);
    }
}

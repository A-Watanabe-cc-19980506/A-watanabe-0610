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
        DB::table('categories')->updateOrInsert(
            ['name' => 'ファッション'],
            ['category_img_path' => 'img/category/fashion.jpg']
        );

        DB::table('categories')->updateOrInsert(
            ['name' => 'ホビー'],
            ['category_img_path' => 'img/category/toys.jpg']
        );

        DB::table('categories')->updateOrInsert(
            ['name' => '書籍'],
            ['category_img_path' => 'img/category/books.jpg']
        );
    }
}
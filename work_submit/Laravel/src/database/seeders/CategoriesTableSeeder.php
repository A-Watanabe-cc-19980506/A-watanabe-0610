<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class CategoriesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
      DB::table('categories')->insert([
         [
                'id' => 1,
                'category' => 'ファッション',
                'category_img_path' => 'img/category/fashion.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 2,
                'category' => 'ホビー',
                'category_img_path' => 'img/category/toys.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'id' => 3,
                'category' => '書籍',
                'category_img_path' => 'img/category/books.jpg',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
      ]);
    }
}

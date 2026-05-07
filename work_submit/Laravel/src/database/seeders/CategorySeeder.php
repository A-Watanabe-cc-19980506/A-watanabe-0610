<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CategorySeeder extends Seeder
{
  /**
   * Run the database seeds.
   *
   * @return void
   */
  public function run()
  {
    DB::table('categories')->insert([
      [
        'id' => '1',
        'category' => 'ファッション',
        'category_img_path' => 'storage/category/fashion.jpg'
      ],
      [
        'id' => '2',
        'category' => '書籍',
        'category_img_path' => 'storage/category/books.jpg'
      ],
      [
        'id' => '3',
        'category' => 'ホビー',
        'category_img_path' => 'storage/category/toys.jpg'
      ]
    ]);
  }
}

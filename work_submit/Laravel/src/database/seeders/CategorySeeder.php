<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Models\Category;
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
    Category::create([
      'name' => 'ファッション',
      'category_img_path' => 'img/category/fashion.jpg',
    ]);
    Category::create([
      'name' => 'ホビー',
      'category_img_path' => 'img/category/toys.jpg',
    ]);
    Category::create([
      'name' => '書籍',
      'category_img_path' => 'img/category/books.jpg',
    ]);
  }
}

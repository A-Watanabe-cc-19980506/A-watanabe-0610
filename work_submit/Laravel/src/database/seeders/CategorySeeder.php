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
      'category' => 'ファッション',
      'category_img_path' => '"C:\Users\owner\karikyuramu\code-strategy-work\work_submit\Laravel\src\public\img\category\fashion.jpg"',
    ]);
    DB::table('categories')->insert([
      'category' => 'ホビー',
      'category_img_path' => '"C:\Users\owner\karikyuramu\code-strategy-work\work_submit\Laravel\src\public\img\category\toys.jpg"',
    ]);
    DB::table('categories')->insert([
      'category' => '書籍',
      'category_img_path' => '"C:\Users\owner\karikyuramu\code-strategy-work\work_submit\Laravel\src\public\img\category\books.jpg"',
    ]);
  }
}
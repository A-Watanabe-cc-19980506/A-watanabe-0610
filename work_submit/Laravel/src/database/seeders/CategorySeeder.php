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
        //カテゴリー
        Category::create(['name' => 'ファッション']);
        Category::create(['name' => 'ホビー']);
        Category::create(['name' => '書籍']);
    }
}

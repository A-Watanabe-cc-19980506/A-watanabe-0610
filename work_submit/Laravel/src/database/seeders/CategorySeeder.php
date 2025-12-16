<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
      Category::updateOrCreate(
            ['id' => 1],
            ['category' => 'ファッション']
        );

        Category::updateOrCreate(
            ['id' => 2],
            ['category' => 'ホビー']
        );

        Category::updateOrCreate(
            ['id' => 3],
            ['category' => '書籍']
        );
    }
}
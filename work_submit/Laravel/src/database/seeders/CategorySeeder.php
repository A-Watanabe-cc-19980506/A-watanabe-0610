<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['id' => 1, 'name' => 'ファッション'],
            ['id' => 2, 'name' => 'ホビー'],
            ['id' => 3, 'name' => '書籍'],
        ]);
    }
}

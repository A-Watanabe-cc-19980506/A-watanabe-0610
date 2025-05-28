<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['category' => 'ファッション'],
            ['category' => 'ホビー'],
            ['category' => '書籍'],
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        Category::insert([
            ['category' => 'ファッション', 'created_at' => now(), 'updated_at' => now()],
            ['category' => 'ホビー', 'created_at' => now(), 'updated_at' => now()],
            ['category' => '書籍', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}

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
        Category::create(['category' => '本']);
        Category::create(['category' => 'ファッション']);
        Category::create(['category' => 'おもちゃ']);
    }
}

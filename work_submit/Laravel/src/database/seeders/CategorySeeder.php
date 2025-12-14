<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
       Category::find(1)->update(['category' => 'ファッション']);
       Category::find(2)->update(['category' => 'ホビー']);
       Category::find(3)->update(['category' => '書籍']);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $now = Carbon::now();

        DB::table('categories')->insert([
    [
        'category' => 'ファッション',
        'category_img_path' => 'categories/fashion.png',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'category' => 'ホビー',
        'category_img_path' => 'categories/hobby.png',
        'created_at' => $now,
        'updated_at' => $now,
    ],
    [
        'category' => '書籍',
        'category_img_path' => 'categories/book.png',
        'created_at' => $now,
        'updated_at' => $now,
    ],
]);
    }
}



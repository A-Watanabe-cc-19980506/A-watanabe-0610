<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriesSeeder extends Seeder
{
    public function run()
    {
        DB::table('categories')->insert([
            [
                'name' => 'ファッション',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ホビー',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => '書籍',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
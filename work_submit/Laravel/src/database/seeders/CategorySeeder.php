<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        Schema::disableForeignKeyConstraints();
        DB::table('categories')->truncate();
        Schema::enableForeignKeyConstraints();

        DB::table('categories')->insert([
            ['category' => 'ファッション', 'created_at' => $now, 'updated_at' => $now], // id=1
            ['category' => 'ホビー',       'created_at' => $now, 'updated_at' => $now], // id=2
            ['category' => '書籍',         'created_at' => $now, 'updated_at' => $now], // id=3
        ]);
    }
}

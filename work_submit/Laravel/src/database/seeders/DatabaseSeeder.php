<?php

namespace Database\Seeders;
use Database\Seeders\UserSeeder;
use Database\Seeders\CategorySeeder; // ✅ 追加
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // UserSeederを実行する
        $this->call([
            UserSeeder::class,
            CategorySeeder::class, // ✅ 追加
        ]);

        
    }
}


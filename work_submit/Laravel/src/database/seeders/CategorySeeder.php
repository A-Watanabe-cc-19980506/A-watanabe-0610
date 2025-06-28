<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 現在の日時を取得
        $now = Carbon::now();

        DB::table('categories')->insert([
            [
                'id' => 1,
                'category' => 'ファッション',
                'category_img_path' => 'public/img/category/fashion.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 2,
                'category' => 'ホビー',
                'category_img_path' => 'public/img/category/toys.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'id' => 3,
                'category' => '書籍',
                'category_img_path' => 'public/img/category/books.jpg',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);

    }
}
